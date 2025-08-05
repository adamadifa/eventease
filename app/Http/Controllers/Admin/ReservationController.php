<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Event;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['event', 'guest', 'room'])
            ->where('is_checked_in', false)
            ->latest()
            ->paginate(12);

        $events = Event::where('is_active', true)->get();
        $rooms = Room::where('is_available', true)->get();
        $guests = Guest::all();

        return view('admin.reservations', compact('reservations', 'events', 'rooms', 'guests'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'guest_name' => 'required|string|max:255',
                'event_id' => 'required|exists:events,id',
                'rooms' => 'required|array|min:1',
                'rooms.*' => 'exists:rooms,id',
                'reservation_date' => 'required|date',
                'arrival_date' => 'required|date',
                'arrival_time' => 'required',
                'departure_date' => 'required|date',
                'departure_time' => 'required',
                'total_attendance' => 'required|integer|min:1',
                'price_per_pax' => 'required|numeric|min:0',
                'total' => 'required|numeric|min:0',
                'company' => 'nullable|string|max:255',
                'guest_phone' => 'nullable|string|max:255',
            ]);

            $guest = \App\Models\Guest::firstOrCreate([
                'name' => $request->guest_name
            ]);
            $guest->guest_phone = $request->guest_phone;
            $guest->save();

            $reservation = new \App\Models\Reservation();
            $reservation->guest_id = $guest->id;
            $reservation->event_id = $request->event_id;
            $reservation->room_id = $request->rooms[0];
            $reservation->reservation_date = $request->reservation_date;
            $reservation->arrival_date = Carbon::parse($request->arrival_date . ' ' . $request->arrival_time);
            $reservation->departure_date = Carbon::parse($request->departure_date . ' ' . $request->departure_time);
            $reservation->total_attendance = $request->total_attendance;
            $reservation->price_per_pax = $request->price_per_pax;
            $reservation->total_amount = $request->price_per_pax * $request->total_attendance;
            $reservation->company = $request->company;
            $reservation->status = $request->status ?? 'confirmed';
            $reservation->paid_amount = 0;
            $reservation->is_checked_in = false;
            $reservation->notes = $request->remark;
            $reservation->created_by_id = Auth::check() ? Auth::id() : null;
            $reservation->save();
            $reservation->rooms()->sync($request->rooms);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'reservation' => $this->formatReservation($reservation)
                ]);
            }

            return redirect()->route('admin.reservations')->with('success', 'Reservation created successfully!');
        } catch (ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }
    }

    public function show($id, Request $request)
    {
        $reservation = Reservation::with(['event', 'guest', 'room', 'payments', 'created_by'])->findOrFail($id);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($this->formatReservation($reservation));
        }

        return view('admin.reservations.show', compact('reservation'));
    }

    public function edit($id)
    {
        $reservation = Reservation::with(['event', 'guest', 'room'])
            ->findOrFail($id);

        // Return JSON for AJAX modal edit
        return response()->json([
            'reservation_date' => $reservation->reservation_date,
            'guest_id' => $reservation->guest_id,
            'guest_name' => $reservation->guest->name ?? '',
            'guest_phone' => $reservation->guest->guest_phone ?? '',
            'event_id' => $reservation->event_id,
            'room_id' => $reservation->room_id,
            'rooms' => $reservation->rooms->map(fn($r) => ['id' => $r->id, 'name' => $r->name]),
            'arrival_date' => $reservation->arrival_date,
            'departure_date' => $reservation->departure_date,
            'total_attendance' => $reservation->total_attendance,
            'price_per_pax' => $reservation->price_per_pax,
            'total' => $reservation->total_amount,
            'company' => $reservation->company,
            'status' => $reservation->status,
            'remark' => $reservation->notes,
        ]);
    }

    public function update(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);

        $validated = $request->validate([
            'guest_name' => 'required|string|max:255',
            'event_id' => 'required|exists:events,id',
            'rooms' => 'required|array|min:1',
            'rooms.*' => 'exists:rooms,id',
            'reservation_date' => 'required|date',
            'arrival_date' => 'required|date',
            'arrival_time' => 'required',
            'departure_date' => 'required|date',
            'departure_time' => 'required',
            'total_attendance' => 'required|integer|min:1',
            'price_per_pax' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'company' => 'nullable|string|max:255',
            'status' => 'required|in:confirmed,tentative,cancelled,completed',
            'remark' => 'nullable|string',
            'guest_phone' => 'nullable|string|max:255',
        ]);

        // Cari guest berdasarkan id, bukan hanya nama
        $guest = Guest::find($reservation->guest_id);
        if (!$guest) {
            // fallback: cari berdasarkan nama
            $guest = Guest::firstOrCreate(['name' => $request->guest_name]);
        }
        $guest->guest_phone = $request->guest_phone;
        $guest->save();
        $reservation->guest_id = $guest->id;
        $reservation->event_id = $request->event_id;
        $reservation->room_id = $request->rooms[0];
        $reservation->reservation_date = $request->reservation_date;
        $reservation->arrival_date = Carbon::parse($request->arrival_date . ' ' . $request->arrival_time);
        $reservation->departure_date = Carbon::parse($request->departure_date . ' ' . $request->departure_time);
        $reservation->total_attendance = $request->total_attendance;
        $reservation->price_per_pax = $request->price_per_pax;
        $reservation->total_amount = $request->price_per_pax * $request->total_attendance;
        $reservation->company = $request->company;
        $reservation->status = $request->status;
        $reservation->notes = $request->remark;
        $reservation->save();
        $reservation->rooms()->sync($request->rooms);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'reservation' => $this->formatReservation($reservation)
            ]);
        }

        return redirect()->route('admin.reservations')->with('success', 'Reservation updated successfully!');
    }

    public function cancel($id, Request $request)
    {
        try {
            $reservation = Reservation::with(['event', 'guest', 'room', 'created_by', 'payments'])->findOrFail($id);

            // Validasi password jika dikirim
            if ($request->has('password')) {
                if (!Auth::check() || !Hash::check($request->password, Auth::user()->password)) {
                    if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                        return response()->json(['success' => false, 'message' => 'Password salah!'], 403);
                    }
                    return back()->withErrors(['password' => 'Password salah!']);
                }
            }

            $reservation->status = 'cancelled';
            $reservation->save();

            if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'reservation' => $this->formatReservation($reservation)
                ]);
            }

            return redirect()->route('admin.reservations')->with('success', 'Reservation cancelled successfully!');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            throw $e;
        }
    }

    public function payment($id)
    {
        // Sementara redirect ke halaman utama reservation, karena view payment tidak ada
        return redirect()->route('admin.reservations')->with('info', 'Payment page is not available. Please use the modal for payment input.');
    }

    public function storePayment(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);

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
            Payment::create($validated);

            // Update reservation paid amount
            $reservation->paid_amount += $validated['amount'];

            // If fully paid, update status
            if ($reservation->paid_amount >= $reservation->total_amount) {
                $reservation->status = 'completed';
            }

            $reservation->save();

            DB::commit();
            if ($request->ajax() || $request->wantsJson()) {
                $reservation->refresh();
                return response()->json([
                    'success' => true,
                    'reservation' => $this->formatReservation($reservation)
                ]);
            }
            // Untuk non-AJAX, redirect ke halaman utama reservation saja
            return redirect()->route('admin.reservations')->with('success', 'Payment recorded successfully!');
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

    public function checkIn($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->is_checked_in = true;
        $reservation->status = 'inhouse';
        $reservation->save();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'reservation' => $this->formatReservation($reservation)]);
        }
        return redirect()->route('admin.reservations')->with('success', 'Guest checked in successfully!');
    }

    public function checkOut($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->is_checked_in = false;
        $reservation->status = 'completed';
        $reservation->save();

        return redirect()->route('admin.reservations')->with('success', 'Guest checked out successfully!');
    }

    public function deleteAll()
    {
        \App\Models\Reservation::truncate();
        return redirect()->route('admin.reservations')->with('success', 'All reservations deleted!');
    }

    public function exportPdf($id)
    {
        $reservation = Reservation::with(['event', 'guest', 'room', 'payments', 'created_by'])->findOrFail($id);
        $pdf = Pdf::loadView('admin.reservations.pdf-confirmation', compact('reservation'));
        $filename = 'confirmation_letter_' . $reservation->id . '.pdf';
        return $pdf->download($filename);
    }

    // Tambahkan helper formatReservation
    private function formatReservation($reservation)
    {
        $reservation->load(['event', 'guest', 'room', 'created_by', 'payments']);
        return [
            'id' => $reservation->id,
            'guest_name' => $reservation->guest->name ?? '-',
            'guest_phone' => $reservation->guest->guest_phone ?? '-',
            'event_name' => optional($reservation->event)->name,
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
