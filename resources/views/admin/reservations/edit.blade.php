@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-[#0a192f] to-[#1a2a4f] text-white p-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Edit Reservation</h1>
        <form action="{{ route('admin.reservations.update', $reservation->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm mb-1">Guest</label>
                <select name="guest_id" class="w-full bg-gray-700 text-white rounded p-2" required>
                    @foreach($guests as $guest)
                        <option value="{{ $guest->id }}" @if($reservation->guest_id == $guest->id) selected @endif>{{ $guest->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Event</label>
                <select name="event_id" class="w-full bg-gray-700 text-white rounded p-2" required>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" @if($reservation->event_id == $event->id) selected @endif>{{ $event->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Room(s)</label>
                <select name="rooms[]" class="w-full bg-gray-700 text-white rounded p-2" multiple required>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" @if($reservation->rooms->contains('id', $room->id)) selected @endif>{{ $room->name }}</option>
                    @endforeach
                </select>
                <span class="text-xs text-gray-400">(Hold Ctrl/Cmd untuk pilih lebih dari satu)</span>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Reservation Date</label>
                <input type="datetime-local" name="reservation_date" value="{{ date('Y-m-d\TH:i', strtotime($reservation->reservation_date)) }}" class="w-full bg-gray-700 text-white rounded p-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Arrival Date & Start Time</label>
                <div class="flex gap-2">
                    <input type="date" name="arrival_date" value="{{ date('Y-m-d', strtotime($reservation->arrival_date)) }}" class="w-1/2 bg-gray-700 text-white rounded p-2" required>
                    <select name="arrival_time" class="w-1/2 bg-gray-700 text-white rounded p-2" required>
                        @for ($h = 0; $h <= 24; $h++)
                            @php $hourVal = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00'; @endphp
                            <option value="{{ $hourVal }}" {{ date('H:i', strtotime($reservation->arrival_date)) == $hourVal ? 'selected' : '' }}>{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}.00</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Departure Date & End Time</label>
                <div class="flex gap-2">
                    <input type="date" name="departure_date" value="{{ date('Y-m-d', strtotime($reservation->departure_date)) }}" class="w-1/2 bg-gray-700 text-white rounded p-2" required>
                    <select name="departure_time" class="w-1/2 bg-gray-700 text-white rounded p-2" required>
                        @for ($h = 0; $h <= 24; $h++)
                            @php $hourVal = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00'; @endphp
                            <option value="{{ $hourVal }}" {{ date('H:i', strtotime($reservation->departure_date)) == $hourVal ? 'selected' : '' }}>{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}.00</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Total Attendance</label>
                <input type="number" name="total_attendance" value="{{ $reservation->total_attendance }}" class="w-full bg-gray-700 text-white rounded p-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Price per Pax</label>
                <input type="number" name="price_per_pax" value="{{ $reservation->price_per_pax }}" class="w-full bg-gray-700 text-white rounded p-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Total Amount</label>
                <input type="number" name="total_amount" value="{{ $reservation->total_amount }}" class="w-full bg-gray-700 text-white rounded p-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Company</label>
                <input type="text" name="company" value="{{ $reservation->company }}" class="w-full bg-gray-700 text-white rounded p-2">
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Status</label>
                <select name="status" class="w-full bg-gray-700 text-white rounded p-2">
                    <option value="confirmed" @if($reservation->status=='confirmed') selected @endif>Confirmed</option>
                    <option value="cancelled" @if($reservation->status=='cancelled') selected @endif>Cancelled</option>
                    <option value="completed" @if($reservation->status=='completed') selected @endif>Completed</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Notes</label>
                <textarea name="notes" class="w-full bg-gray-700 text-white rounded p-2" rows="2">{{ $reservation->notes }}</textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <a href="{{ route('admin.reservations') }}" class="px-4 py-2 bg-gray-600 rounded">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection
