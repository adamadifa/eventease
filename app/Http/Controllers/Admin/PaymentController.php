<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Payment::with(['reservation.guest', 'reservation.event']);

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }
        // Filter by guest name
        if ($request->filled('guest')) {
            $query->whereHas('reservation.guest', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->input('guest') . '%');
            });
        }
        // Filter by company
        if ($request->filled('company')) {
            $query->whereHas('reservation', function ($q) use ($request) {
                $q->where('company', 'like', '%' . $request->input('company') . '%');
            });
        }
        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->input('payment_method'));
        }
        // Filter by notes
        if ($request->filled('notes')) {
            $query->where('notes', 'like', '%' . $request->input('notes') . '%');
        }
        // Filter by transaction date
        if ($request->filled('transaction_date')) {
            $query->whereDate('created_at', $request->input('transaction_date'));
        }
        // General search (guest, company, notes)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('reservation.guest', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%$search%");
                })
                    ->orWhereHas('reservation', function ($q2) use ($search) {
                        $q2->where('company', 'like', "%$search%");
                    })
                    ->orWhere('notes', 'like', "%$search%");
            });
        }

        // Sorting
        $sort = $request->input('sort', 'created_at');
        $dir = $request->input('dir', 'desc');
        if (in_array($sort, ['id', 'created_at', 'payment_method', 'amount'])) {
            $query->orderBy($sort, $dir);
        } elseif ($sort === 'guest') {
            $query->join('reservations', 'payments.reservation_id', '=', 'reservations.id')
                ->join('guests', 'reservations.guest_id', '=', 'guests.id')
                ->orderBy('guests.name', $dir)
                ->select('payments.*');
        } elseif ($sort === 'company') {
            $query->join('reservations', 'payments.reservation_id', '=', 'reservations.id')
                ->orderBy('reservations.company', $dir)
                ->select('payments.*');
        } elseif ($sort === 'event') {
            $query->join('reservations', 'payments.reservation_id', '=', 'reservations.id')
                ->join('events', 'reservations.event_id', '=', 'events.id')
                ->orderBy('events.name', $dir)
                ->select('payments.*');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $payments = $query->latest()->paginate(20)->appends($request->all());
        $paymentMethods = ['cash', 'credit_card', 'bank_transfer', 'check'];
        $reservations = \App\Models\Reservation::with(['guest', 'event'])->orderBy('id', 'desc')->get();
        return view('admin.payments.index', compact('payments', 'paymentMethods', 'reservations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'nullable|exists:reservations,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|in:cash,credit_card,bank_transfer,check',
            'payment_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);
        DB::beginTransaction();
        try {
            if ($validated['reservation_id']) {
                $validated['status'] = 'completed';
            }
            $payment = Payment::create($validated);
            // Jika ada reservasi, update paid_amount dan status
            if ($payment->reservation_id) {
                $reservation = $payment->reservation;
                $reservation->paid_amount += $payment->amount;
                if ($reservation->paid_amount >= $reservation->total_amount) {
                    $reservation->status = 'completed';
                }
                $reservation->save();
            }
            // Jika tidak ada reservasi, payment tetap dibuat dan status kosong
            DB::commit();
            return redirect()->route('admin.payments.index')->with('success', 'Payment added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        return response()->json($payment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        $validated = $request->validate([
            'reservation_id' => 'nullable|exists:reservations,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|in:cash,credit_card,bank_transfer,check',
            'notes' => 'nullable|string',
        ]);
        DB::beginTransaction();
        try {
            // Jika payment sebelumnya punya reservasi, kurangi paid_amount lama
            if ($payment->reservation_id) {
                $oldReservation = $payment->reservation;
                $oldReservation->paid_amount -= $payment->amount;
                if ($oldReservation->paid_amount < $oldReservation->total_amount && $oldReservation->status === 'completed') {
                    $oldReservation->status = 'confirmed';
                }
                $oldReservation->save();
            }
            // Update payment
            $payment->update($validated);
            // Jika payment sekarang punya reservasi, tambahkan paid_amount baru dan update status
            if ($payment->reservation_id) {
                $newReservation = $payment->reservation;
                $newReservation->paid_amount += $payment->amount;
                if ($newReservation->paid_amount >= $newReservation->total_amount) {
                    $newReservation->status = 'completed';
                }
                $newReservation->save();
                $payment->status = 'completed';
                $payment->save();
            } else {
                $payment->status = '';
                $payment->save();
            }
            DB::commit();
            return redirect()->route('admin.payments.index')->with('success', 'Payment updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Void a payment (AJAX)
     */
    public function void(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        if ($payment->status === 'void') {
            return response()->json(['success' => false, 'message' => 'Payment already voided.']);
        }
        DB::beginTransaction();
        try {
            $reservation = $payment->reservation;
            // Update status payment
            $payment->status = 'void';
            $payment->save();
            // Kurangi paid_amount di reservation
            if ($reservation) {
                $reservation->paid_amount = max(0, $reservation->paid_amount - $payment->amount);
                // Jika status completed dan paid_amount < total_amount, ubah status ke confirmed
                if ($reservation->status === 'completed' && $reservation->paid_amount < $reservation->total_amount) {
                    $reservation->status = 'confirmed';
                }
                $reservation->save();
            }
            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
