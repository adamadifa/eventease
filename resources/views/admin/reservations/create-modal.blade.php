@extends('layouts.admin')

@section('content')
<div id="createReservationModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
    <div class="bg-gray-800 rounded-lg p-6 w-full max-w-lg">
        <h2 class="text-xl font-bold mb-4">Create New Reservation</h2>
        <form action="{{ route('admin.reservations.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm mb-1">Reservation Date</label>
                <input type="datetime-local" name="reservation_date" value="{{ now()->format('Y-m-d\TH:i') }}" readonly class="w-full bg-gray-700 text-white rounded p-2">
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Guest Name</label>
                <input type="text" name="guest_name" class="w-full bg-gray-700 text-white rounded p-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Event Name</label>
                <select name="event_id" class="w-full bg-gray-700 text-white rounded p-2" required>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}">{{ $event->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Arrival Date & Start Time</label>
                <div class="flex gap-2">
                    <input type="date" name="arrival_date" class="w-1/2 bg-gray-700 text-white rounded p-2" required>
                    <select name="arrival_time" class="w-1/2 bg-gray-700 text-white rounded p-2" required>
                        @for ($h = 0; $h <= 24; $h++)
                            <option value="{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}:00">{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}.00</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Departure Date & End Time</label>
                <div class="flex gap-2">
                    <input type="date" name="departure_date" class="w-1/2 bg-gray-700 text-white rounded p-2" required>
                    <select name="departure_time" class="w-1/2 bg-gray-700 text-white rounded p-2" required>
                        @for ($h = 0; $h <= 24; $h++)
                            <option value="{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}:00">{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}.00</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Room(s)</label>
                <select name="rooms[]" class="w-full bg-gray-700 text-white rounded p-2" multiple required>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->name }}</option>
                    @endforeach
                </select>
                <span class="text-xs text-gray-400">(Hold Ctrl/Cmd untuk pilih lebih dari satu)</span>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Total Attendance</label>
                <input type="number" name="total_attendance" id="total_attendance" class="w-full bg-gray-700 text-white rounded p-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Price per Pax</label>
                <input type="number" name="price_per_pax" id="price_per_pax" class="w-full bg-gray-700 text-white rounded p-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Total</label>
                <input type="number" name="total" id="total" class="w-full bg-gray-700 text-white rounded p-2" readonly>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Company</label>
                <input type="text" name="company" class="w-full bg-gray-700 text-white rounded p-2">
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeCreateModal()" class="px-4 py-2 bg-gray-600 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('total_attendance').addEventListener('input', updateTotal);
    document.getElementById('price_per_pax').addEventListener('input', updateTotal);

    function updateTotal() {
        const qty = parseInt(document.getElementById('total_attendance').value) || 0;
        const price = parseInt(document.getElementById('price_per_pax').value) || 0;
        document.getElementById('total').value = qty * price;
    }
</script>
@endsection
