<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Reservation;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AvailabilityController extends Controller
{
    public function index(Request $request)
    {
        // Hanya room Amaris 1,2,3,5,6
        $rooms = \App\Models\Room::whereIn('name', ['Amaris 1', 'Amaris 2', 'Amaris 3', 'Amaris 5', 'Amaris 6'])
            ->orderByRaw("FIELD(name, 'Amaris 1', 'Amaris 2', 'Amaris 3', 'Amaris 5', 'Amaris 6')")
            ->get();

        $mode = $request->query('mode', 'week');
        $startDate = $request->query('start') ? \Carbon\Carbon::parse($request->query('start')) : \Carbon\Carbon::today();
        if ($mode === 'month') {
            $startDate = $startDate->copy()->startOfMonth();
            $endDate = $startDate->copy()->endOfMonth();
        } elseif ($mode === 'year') {
            $startDate = $startDate->copy()->startOfYear();
            $endDate = $startDate->copy()->endOfYear();
        } elseif ($mode === 'custom') {
            $days = (int) $request->query('days', 7);
            $endDate = $startDate->copy()->addDays($days - 1);
        } else { // week
            $endDate = $startDate->copy()->addDays(6);
        }
        $dates = \Carbon\CarbonPeriod::create($startDate, $endDate);

        // Jam operasional: 08:00 - 18:00
        $hours = range(8, 18);

        // Ambil semua booking yang overlap dengan rentang tanggal
        $bookings = Reservation::with(['rooms', 'guest', 'event'])
            ->whereIn('status', ['confirmed', 'tentative'])
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereDate('arrival_date', '<=', $endDate)
                    ->whereDate('departure_date', '>=', $startDate);
            })
            ->get();

        return view('admin.availability', [
            'rooms' => $rooms,
            'dates' => $dates,
            'hours' => $hours,
            'bookings' => $bookings,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'mode' => $mode,
        ]);
    }

    public function check(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'start' => 'required|date',
            'end' => 'required|date|after:start',
            'exclude_reservation_id' => 'nullable|exists:reservations,id'
        ]);

        $roomId = $validated['room_id'];
        $start = $validated['start'];
        $end = $validated['end'];

        $room = Room::with(['components', 'parents'])->findOrFail($roomId);

        // 1. Kumpulkan semua ID ruangan yang terpengaruh
        $affectedRoomIds = collect([$room->id]);

        // Tambahkan semua komponen jika ini adalah ruangan gabungan
        if ($room->components->isNotEmpty()) {
            $affectedRoomIds = $affectedRoomIds->merge($room->components->pluck('id'));
        }

        // Tambahkan semua induk jika ini adalah ruangan fisik
        if ($room->parents->isNotEmpty()) {
            $affectedRoomIds = $affectedRoomIds->merge($room->parents->pluck('id'));
        }

        $affectedRoomIds = $affectedRoomIds->unique();

        // 2. Cek konflik reservasi
        $query = Reservation::whereIn('room_id', $affectedRoomIds)
            ->whereIn('status', ['confirmed', 'tentative'])
            ->where(function ($q) use ($start, $end) {
                $q->where('arrival_date', '<', $end)
                    ->where('departure_date', '>', $start);
            });

        // Abaikan reservasi saat ini (berguna untuk mode edit)
        if ($request->filled('exclude_reservation_id')) {
            $query->where('id', '!=', $validated['exclude_reservation_id']);
        }

        $isBooked = $query->exists();

        return response()->json([
            'available' => !$isBooked,
            'message' => $isBooked ? 'Room is not available in the selected time range due to a conflict.' : 'Room is available.'
        ]);
    }
}
