<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function eventList()
    {
        $events = Event::where('is_active', true)->get();
        return view('booking.events', compact('events'));
    }

    public function show(Event $event)
    {
        return view('booking.show', compact('event'));
    }

    public function showForm(Request $request)
    {
        $events = Event::where('is_active', true)->get();
        $rooms = Room::where('is_available', true)->get();
        $selectedEvent = $request->input('event_id');
        return view('booking.form', compact('events', 'rooms', 'selectedEvent'));
    }

    public function submit(Request $request)
    {
        try {
            $validated = $request->validate([
                'guest_name' => 'required|string|max:255',
                'guest_phone' => 'required|string|max:20',
                'event_id' => 'required|exists:events,id',
                'room_id' => 'required|array|min:1',
                'room_id.*' => 'exists:rooms,id',
                'arrival_date' => 'required|date',
                'arrival_time' => 'required',
                'departure_date' => 'required|date|after_or_equal:arrival_date',
                'departure_time' => 'required',
                'total_attendance' => 'required|integer|min:1',
                'price_per_pax' => 'required|numeric|min:0',
                'total' => 'required|numeric|min:0',
                'company' => 'nullable|string|max:255',
                'notes' => 'nullable|string',
            ]);

            // Find or create guest
            if (Auth::check()) {
                $user = Auth::user();
                $guest = Guest::firstOrCreate(
                    [
                        'user_id' => $user->id
                    ],
                    [
                        'name' => $user->name,
                        'guest_phone' => $user->guest_phone,
                    ]
                );
                // Update guest info only if changed
                $updated = false;
                if ($guest->name !== $user->name) {
                    $guest->name = $user->name;
                    $updated = true;
                }
                if ($guest->guest_phone !== $user->guest_phone) {
                    $guest->guest_phone = $user->guest_phone;
                    $updated = true;
                }
                if ($updated) {
                    $guest->save();
                }
            } else {
                $guest = Guest::firstOrCreate(
                    [
                        'name' => $request->guest_name,
                        'guest_phone' => $request->guest_phone
                    ]
                );
            }

            // Combine date and time for arrival and departure
            $arrivalDateTime = Carbon::parse($request->arrival_date . ' ' . $request->arrival_time);
            $departureDateTime = Carbon::parse($request->departure_date . ' ' . $request->departure_time);

            // Custom validation: departure must be after arrival (date and time)
            if ($departureDateTime <= $arrivalDateTime) {
                $msg = 'Departure date and time must be after arrival date and time.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->withInput()->withErrors(['departure_date' => $msg]);
            }

            // Check for time slot conflicts (for each room, any reservation with overlapping time)
            $conflicted = Reservation::whereIn('room_id', $request->room_id)
                ->where(function ($q) use ($arrivalDateTime, $departureDateTime) {
                    $q->where(function ($q2) use ($arrivalDateTime, $departureDateTime) {
                        $q2->where('arrival_date', '<', $departureDateTime)
                            ->where('departure_date', '>', $arrivalDateTime);
                    });
                })
                ->exists();
            if ($conflicted) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'One or more selected rooms are already booked for this time slot. Please choose other rooms or time.'], 422);
                }
                return back()->withInput()->withErrors(['room_id' => 'One or more selected rooms are already booked for this time slot. Please choose other rooms or time.']);
            }
            // Cek total kapasitas
            $rooms = Room::whereIn('id', $request->room_id)->get();
            $totalCapacity = $rooms->sum('capacity');
            if ($totalCapacity < $request->total_attendance) {
                $msg = 'Total capacity of selected rooms (' . $totalCapacity . ') is less than total attendance (' . $request->total_attendance . ').';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->withInput()->withErrors(['room_id' => $msg]);
            }

            // Create reservation (room_id diisi null, rooms di-attach ke pivot)
            $reservation = Reservation::create([
                'guest_id' => $guest->id,
                'event_id' => $request->event_id,
                'room_id' => null,
                'reservation_date' => now(),
                'arrival_date' => $arrivalDateTime,
                'departure_date' => $departureDateTime,
                'total_attendance' => $request->total_attendance,
                'price_per_pax' => $request->price_per_pax,
                'total_amount' => $request->total,
                'paid_amount' => 0,
                'company' => $request->company,
                'status' => 'tentative',
                'is_checked_in' => false,
                'notes' => $request->notes,
            ]);
            $reservation->rooms()->sync($request->room_id);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'reservation_id' => $reservation->id]);
            }
            return redirect()->route('booking.form')->with('success', 'Booking berhasil! Kami akan segera menghubungi Anda.');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            throw $e;
        }
    }

    public function uploadPaymentProof(Request $request)
    {
        $request->validate([
            'booking_data' => 'required',
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = json_decode($request->booking_data, true);
        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Invalid booking data.'], 422);
        }

        // Jika ada reservation_id, gunakan langsung
        if (!empty($data['reservation_id'])) {
            $reservation = Reservation::find($data['reservation_id']);
            if (!$reservation) {
                return response()->json(['success' => false, 'message' => 'Reservation not found.'], 404);
            }
        } else {
            // Cari guest dulu, ambil satu saja
            $guest = Guest::where('name', $data['guest_name'])
                ->where('guest_phone', $data['guest_phone'])
                ->first();
            if (!$guest) {
                return response()->json(['success' => false, 'message' => 'Guest not found.'], 404);
            }
            // Find the reservation (should be tentative)
            $reservation = Reservation::where('guest_id', $guest->id)
                ->where('event_id', $data['event_id'])
                ->where('status', 'tentative')
                ->latest()
                ->first();
            if (!$reservation) {
                return response()->json(['success' => false, 'message' => 'Reservation not found.'], 404);
            }
        }

        // Store payment proof
        $file = $request->file('payment_proof');
        $path = $file->store('payment_proofs', 'public');

        // Create payment record (amount = reservation total, method = 'bank_transfer', status = 'pending')
        $payment = $reservation->payments()->create([
            'amount' => $reservation->total_amount,
            'payment_method' => 'bank_transfer',
            'payment_date' => now(),
            'status' => 'pending',
            'payment_proof' => $path,
            'notes' => 'Uploaded by guest via booking form',
        ]);

        // Jangan ubah status reservation, biarkan tetap 'tentative' sampai diverifikasi admin
        // $reservation->status = 'confirmed';
        // $reservation->save();

        return response()->json(['success' => true, 'message' => 'Payment proof uploaded. Your booking will be reviewed by admin.']);
    }

    public function venue()
    {
        $rooms = \App\Models\Room::with('images')->get();
        return view('booking.venue', compact('rooms'));
    }

    public function myBookings()
    {
        $user = Auth::user();
        // Find guest by user_id
        $guest = \App\Models\Guest::where('user_id', $user->id)->first();
        $bookings = [];
        if ($guest) {
            $bookings = \App\Models\Reservation::with(['event', 'payments'])
                ->where('guest_id', $guest->id)
                ->orderByDesc('created_at')
                ->get();
        }
        return view('booking.my-bookings', compact('bookings'));
    }

    /**
     * API: Get available rooms for given arrival and departure datetime
     */
    public function availableRooms(Request $request)
    {
        $request->validate([
            'arrival_date' => 'required|date',
            'arrival_time' => 'required',
            'departure_date' => 'required|date|after_or_equal:arrival_date',
            'departure_time' => 'required',
        ]);
        $arrival = \Carbon\Carbon::parse($request->arrival_date . ' ' . $request->arrival_time);
        $departure = \Carbon\Carbon::parse($request->departure_date . ' ' . $request->departure_time);
        // Ambil semua room yang available
        $rooms = \App\Models\Room::where('is_available', true)->get();
        // Ambil room_id yang bentrok dari pivot reservation_room
        $conflictedRoomIds = \DB::table('reservation_room')
            ->join('reservations', 'reservation_room.reservation_id', '=', 'reservations.id')
            ->where(function ($q) use ($arrival, $departure) {
                $q->where('reservations.arrival_date', '<', $departure)
                    ->where('reservations.departure_date', '>', $arrival);
            })
            ->pluck('reservation_room.room_id')
            ->unique();
        // Filter rooms yang tidak bentrok
        $availableRooms = $rooms->whereNotIn('id', $conflictedRoomIds)->values();
        // Hanya tampilkan room fisik (bukan combined)
        $availableRooms = $availableRooms->filter(function ($room) {
            return $room->components->isEmpty();
        })->values();
        // Return id, name, capacity
        $result = $availableRooms->map(function ($room) {
            return [
                'id' => $room->id,
                'name' => $room->name,
                'capacity' => $room->capacity,
            ];
        });
        return response()->json(['rooms' => $result]);
    }
}
