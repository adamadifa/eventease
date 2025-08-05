<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Event;
use App\Models\Room;

class InHouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inHouseReservations = Reservation::with(['event', 'guest', 'room', 'payments'])
            ->where('is_checked_in', true)
            ->orderBy('arrival_date')
            ->get();

        $events = \App\Models\Event::where('is_active', true)->get();
        $rooms = \App\Models\Room::where('is_available', true)->get();

        return view('admin.in-house.index', compact('inHouseReservations', 'events', 'rooms'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id, Request $request)
    {
        $reservation = Reservation::with(['event', 'guest', 'room', 'payments'])
            ->where('is_checked_in', true)
            ->findOrFail($id);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($this->formatReservation($reservation));
        }

        return view('admin.in-house.show', compact('reservation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $reservation = Reservation::with(['event', 'guest', 'room'])
            ->where('is_checked_in', true)
            ->findOrFail($id);

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'guest_name' => $reservation->guest->name ?? '-',
                'guest_phone' => $reservation->guest->guest_phone ?? '-',
                'company' => $reservation->company,
                'event_id' => $reservation->event_id,
                'room_id' => $reservation->room_id,
                'arrival_date' => $reservation->arrival_date,
                'departure_date' => $reservation->departure_date,
                'total_attendance' => $reservation->total_attendance,
                'price_per_pax' => $reservation->price_per_pax,
                'total_amount_formatted' => number_format($reservation->total_amount, 0, ',', '.'),
                'status' => $reservation->status,
                'notes' => $reservation->notes
            ]);
        }

        return view('admin.in-house.edit', compact('reservation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $reservation = Reservation::where('is_checked_in', true)->findOrFail($id);

        $validated = $request->validate([
            'departure_date' => 'nullable|date|after_or_equal:arrival_date',
            'total_attendance' => 'required|integer|min:1',
            'total_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $reservation->update($validated);

        return redirect()->route('admin.in-house.index')->with('success', 'In-house reservation updated successfully.');
    }

    /**
     * Process additional payment for in-house reservation
     */
    public function addPayment(Request $request, string $id)
    {
        $reservation = Reservation::where('is_checked_in', true)->findOrFail($id);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|in:cash,credit_card,bank_transfer,check',
            'payment_date' => 'required|date',
            'transaction_id' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $validated['reservation_id'] = $reservation->id;
        $validated['status'] = 'completed';

        DB::beginTransaction();

        try {
            // Create payment record
            \App\Models\Payment::create($validated);

            // Update reservation paid amount
            $reservation->paid_amount += $validated['amount'];
            $reservation->save();

            DB::commit();
            if ($request->ajax() || $request->wantsJson()) {
                $reservation->refresh();
                return response()->json([
                    'success' => true,
                    'reservation' => $this->formatReservation($reservation)
                ]);
            }
            return redirect()->route('admin.in-house.show', $reservation->id)
                ->with('success', 'Payment recorded successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error recording payment: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Error recording payment: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Check out a guest
     */
    public function checkOut(string $id)
    {
        $reservation = Reservation::where('is_checked_in', true)->findOrFail($id);

        // Check if there's a remaining balance
        $remainingBalance = $reservation->total_amount - $reservation->paid_amount;

        if ($remainingBalance > 0) {
            return redirect()->route('admin.in-house.show', $reservation->id)
                ->with('error', "Cannot check out. There's a remaining balance of $" . number_format($remainingBalance, 2));
        }

        $reservation->is_checked_in = false;
        $reservation->status = 'completed';
        $reservation->departure_date = Carbon::now();
        $reservation->save();

        return redirect()->route('admin.in-house.index')
            ->with('success', 'Guest checked out successfully.');
    }

    private function formatReservation($reservation)
    {
        $reservation->load(['event', 'guest', 'room', 'payments']);
        return [
            'id' => $reservation->id,
            'guest_name' => $reservation->guest->name ?? '-',
            'guest_phone' => $reservation->guest->guest_phone ?? '-',
            'event_name' => optional($reservation->event)->name,
            'room_name' => optional($reservation->room)->name,
            'arrival_date_formatted' => \Carbon\Carbon::parse($reservation->arrival_date)->format('d M Y'),
            'departure_date_formatted' => $reservation->departure_date ? \Carbon\Carbon::parse($reservation->departure_date)->format('d M Y') : '-',
            'total_attendance' => $reservation->total_attendance,
            'price_per_pax_formatted' => number_format($reservation->price_per_pax, 0, ',', '.'),
            'total_amount_formatted' => number_format($reservation->total_amount, 0, ',', '.'),
            'created_by_name' => $reservation->created_by->name ?? '-',
            'company' => $reservation->company,
            'status' => $reservation->status,
            'payments' => $reservation->payments->map(function ($p) {
                $methodLabel = [
                    'cash' => 'Cash',
                    'credit_card' => 'Credit Card',
                    'bank_transfer' => 'Transfer',
                    'check' => 'Check',
                    'debit_cc' => 'Debit/CC',
                    'qris' => 'QRIS',
                    'city_ledger' => 'City Ledger',
                    'point' => 'Point',
                ];
                $method = $p->payment_method ?? $p->method ?? '-';
                $methodDisplay = $methodLabel[$method] ?? ucfirst(str_replace('_', ' ', $method));
                $date = ($p->payment_date ?? null) ? \Carbon\Carbon::parse($p->payment_date)->format('d M Y H:i') : '-';
                return [
                    'payment_date_formatted' => $date,
                    'payment_method' => $methodDisplay,
                    'amount_formatted' => number_format($p->amount, 0, ',', '.'),
                    'notes' => $p->notes,
                ];
            }),
            'total_paid_formatted' => number_format($reservation->payments->sum('amount'), 0, ',', '.'),
            'balance_formatted' => number_format($reservation->total_amount - $reservation->payments->sum('amount'), 0, ',', '.'),
        ];
    }
}
