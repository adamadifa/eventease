@extends('layouts.admin')

@section('content')
<div class="min-h-screen w-full bg-gradient-to-br from-[#0a192f] to-[#1a2a4f] text-white pl-64 pt-8">
    <div class="w-full">
        <!-- Header & Filter -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-8 bg-white/10 backdrop-blur-md rounded-xl p-8 shadow-2xl mx-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Reservation List</h1>
                <p class="text-gray-300 mt-1">Manage all your reservations in one place</p>
            </div>
            <div class="flex flex-wrap gap-3 items-center">
                <div class="relative">
                    <input type="text" id="searchBar" placeholder="Search event, guest, company..." class="bg-gray-700/80 text-white p-3 pl-12 rounded-full w-64 focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-md" oninput="filterTable()">
                    <svg class="w-5 h-5 text-gray-400 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <select id="filterEvent" class="bg-gray-700/80 text-white p-3 rounded-full focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-md" onchange="filterTable()">
                    <option value="">All Events</option>
                    @foreach($events as $event)
                        <option value="{{ $event->name }}">{{ $event->name }}</option>
                    @endforeach
                </select>
                <div class="flex items-center gap-2">
                    <label for="filterArrivalDate" class="text-xs text-cyan-200 whitespace-nowrap">Arrival Date</label>
                    <input type="text" id="filterArrivalDate" class="bg-gray-700/80 text-white p-3 rounded-full focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-md" onchange="filterTable()">
                </div>
                <div class="flex items-center gap-2">
                    <label for="filterReservationDate" class="text-xs text-cyan-200 whitespace-nowrap">Reservation Date</label>
                    <input type="text" id="filterReservationDate" class="bg-gray-700/80 text-white p-3 rounded-full focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-md" onchange="filterTable()">
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="showCancelled" class="form-checkbox accent-red-500">
                    <label for="showCancelled" class="text-xs text-cyan-200 whitespace-nowrap">All Reservation</label>
                </div>
                <button onclick="openCreateModal()" class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-full text-white font-semibold shadow-lg flex items-center gap-2 text-lg transition-all duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Create Reservation
                </button>
            </div>
        </div>
        <!-- Table -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl shadow-2xl mx-4">
            <div class="w-full">
                <table id="reservationTable" class="w-full divide-y divide-cyan-800 text-xs">
                    <thead class="bg-gradient-to-r from-cyan-900/90 to-blue-900/80 text-cyan-100 text-xs font-semibold sticky top-0 z-10 border-b border-cyan-700/60">
                        <tr>
                            <th class="px-2 py-2 text-left uppercase tracking-wide whitespace-nowrap cursor-pointer sortable" data-sort="id">ID <span class="sort-icon">⇅</span></th>
                            <th class="px-2 py-2 text-left uppercase tracking-wide max-w-[120px] whitespace-nowrap cursor-pointer sortable" data-sort="reservation_date">Res. Date <span class="sort-icon">⇅</span></th>
                            <th class="px-2 py-2 text-left uppercase tracking-wide max-w-[100px] whitespace-nowrap cursor-pointer sortable" data-sort="guest_name">Guest <span class="sort-icon">⇅</span></th>
                            <th class="px-2 py-2 text-left uppercase tracking-wide max-w-[100px] whitespace-nowrap cursor-pointer sortable" data-sort="event_name">Event <span class="sort-icon">⇅</span></th>
                            <th class="px-2 py-2 text-left uppercase tracking-wide max-w-[120px] whitespace-nowrap">Room</th>
                            <th class="px-2 py-2 text-left uppercase tracking-wide max-w-[90px] whitespace-nowrap cursor-pointer sortable" data-sort="arrival">Arrival <span class="sort-icon">⇅</span></th>
                            <th class="px-2 py-2 text-left uppercase tracking-wide max-w-[90px] whitespace-nowrap cursor-pointer sortable" data-sort="departure">Departure <span class="sort-icon">⇅</span></th>
                            <th class="px-2 py-2 text-left uppercase tracking-wide">Pcs</th>
                            <th class="px-2 py-2 text-left uppercase tracking-wide max-w-[80px] whitespace-nowrap">Price/Pax</th>
                            <th class="px-2 py-2 text-left uppercase tracking-wide max-w-[90px] whitespace-nowrap cursor-pointer sortable" data-sort="total">Total <span class="sort-icon">⇅</span></th>
                            <th class="px-2 py-2 text-left uppercase tracking-wide max-w-[80px] whitespace-nowrap">Created By</th>
                            <th class="px-2 py-2 text-left uppercase tracking-wide max-w-[80px] whitespace-nowrap">Company</th>
                            <th class="px-2 py-2 text-left uppercase tracking-wide max-w-[70px] whitespace-nowrap cursor-pointer sortable" data-sort="status">Status <span class="sort-icon">⇅</span></th>
                            <th class="px-2 py-2 text-left uppercase tracking-wide max-w-[90px] whitespace-nowrap">Payment</th>
                            <th class="px-2 py-2 text-left uppercase tracking-wide max-w-[80px] whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-cyan-800 text-cyan-100 text-xs">
                        @forelse ($reservations as $reservation)
                            <tr class="hover:bg-cyan-800/40 transition-colors duration-200">
                                <td data-label="id" class="px-2 py-2 whitespace-nowrap">{{ $reservation->id }}</td>
                                <td data-label="reservation_date" class="px-2 py-2 whitespace-nowrap max-w-[120px] truncate">{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y H:i:s') }}</td>
                                <td data-label="guest_name" class="px-2 py-2 max-w-[100px] truncate">{{ $reservation->guest->name ?? '-' }}</td>
                                <td data-label="event_name" class="px-2 py-2 max-w-[100px] truncate">{{ optional($reservation->event)->name }}</td>
                                <td data-label="room" class="px-2 py-2 max-w-[120px] truncate">
                                    @if($reservation->rooms && $reservation->rooms->count())
                                        {{ $reservation->rooms->pluck('name')->join(', ') }}
                                    @else
                                        {{ optional($reservation->room)->name ?? '-' }}
                                    @endif
                                </td>
                                <td data-label="arrival" class="px-2 py-2 whitespace-nowrap max-w-[90px] truncate">
                                    {{ \Carbon\Carbon::parse($reservation->arrival_date)->format('d M Y') }}
                                    <br>
                                    <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($reservation->arrival_date)->format('H:i') }}</span>
                                </td>
                                <td data-label="departure" class="px-2 py-2 whitespace-nowrap max-w-[90px] truncate">
                                    @if($reservation->departure_date)
                                        {{ \Carbon\Carbon::parse($reservation->departure_date)->format('d M Y') }}
                                        <br>
                                        <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($reservation->departure_date)->format('H:i') }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td data-label="total_attendance" class="px-2 py-2 whitespace-nowrap">{{ $reservation->total_attendance }}</td>
                                <td data-label="price_per_pax" class="px-2 py-2 whitespace-nowrap max-w-[80px] truncate">Rp {{ number_format($reservation->price_per_pax, 0, ',', '.') }}</td>
                                <td data-label="total" class="px-2 py-2 whitespace-nowrap max-w-[90px] truncate">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</td>
                                <td data-label="created_by" class="px-2 py-2 max-w-[80px] truncate">{{ $reservation->created_by->name ?? '-' }}</td>
                                <td data-label="company" class="px-2 py-2 max-w-[80px] truncate">{{ $reservation->company }}</td>
                                <td data-label="status" class="px-2 py-2 whitespace-nowrap max-w-[70px] truncate">
                                    <span class="px-4 py-1 rounded-full text-xs font-semibold flex items-center gap-1
                                        @if($reservation->status === 'confirmed') bg-green-500/20 text-green-400
                                        @elseif($reservation->status === 'tentative') bg-yellow-500/20 text-yellow-400
                                        @else bg-red-500/20 text-red-400 @endif">
                                        @if($reservation->status === 'confirmed')
                                            <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        @elseif($reservation->status === 'tentative')
                                            <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3"/></svg>
                                        @else
                                            <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        @endif
                                        {{ ucfirst($reservation->status) }}
                                    </span>
                                </td>
                                <td data-label="payment_proof" class="px-2 py-2 whitespace-nowrap max-w-[90px] truncate">
                                    @if($reservation->payments && $reservation->payments->count())
                                        @foreach($reservation->payments as $payment)
                                            @if($payment->payment_proof)
                                                <a href="{{ asset('storage/' . $payment->payment_proof) }}" target="_blank" class="text-blue-400 underline">View Proof</a><br>
                                            @endif
                                        @endforeach
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td data-label="actions" class="px-2 py-2 whitespace-nowrap max-w-[80px]">
                                    <div class="flex items-center gap-2">
                                        @php $isCancelled = $reservation->status === 'cancelled'; @endphp
                                        <button onclick="editReservation({{ $reservation->id }})" class="bg-yellow-500 hover:bg-yellow-600 p-2 rounded-full text-xs flex items-center shadow transition-all duration-200 {{ $isCancelled ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}" title="Edit" {{ $isCancelled ? 'disabled' : '' }}>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <button onclick="cancelReservation({{ $reservation->id }})" class="bg-red-500 hover:bg-red-600 p-2 rounded-full text-xs flex items-center shadow transition-all duration-200 {{ $isCancelled ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}" title="Cancel" {{ $isCancelled ? 'disabled' : '' }}>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                        <button onclick="openPaymentModal({{ $reservation->id }})" class="bg-green-500 hover:bg-green-600 p-2 rounded-full text-xs flex items-center shadow transition-all duration-200 {{ $isCancelled ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}" title="Payment" {{ $isCancelled ? 'disabled' : '' }}>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </button>
                                        <button onclick="openDetailModal({{ $reservation->id }})" class="bg-gray-500 hover:bg-gray-600 p-2 rounded-full text-xs flex items-center shadow transition-all duration-200 {{ $isCancelled ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}" title="Detail" {{ $isCancelled ? 'disabled' : '' }}>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </button>
                                        <button onclick="checkInReservation({{ $reservation->id }})" class="bg-blue-500 hover:bg-blue-600 p-2 rounded-full text-xs flex items-center shadow transition-all duration-200 {{ $isCancelled ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}" title="Check In" {{ $isCancelled ? 'disabled' : '' }}>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                    </div>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="14" class="text-center py-8 text-gray-400">Tidak ada data reservasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
                <div class="px-6 py-4 bg-cyan-800/30 rounded-b-2xl">
                    {{ $reservations->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-gray-800 rounded-lg p-6 flex flex-col items-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500 mb-4"></div>
            <p class="text-white">Loading...</p>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-4 right-4 bg-gray-800 text-white px-6 py-3 rounded-lg shadow-lg transform translate-y-full opacity-0 transition-all duration-300 z-50">
        <div class="flex items-center gap-2">
            <svg id="toastIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"></svg>
            <p id="toastMessage"></p>
        </div>
    </div>

    <!-- Modal Create Reservation -->
    <div id="createReservationModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
        <div class="bg-gray-800 rounded-lg p-6 w-full max-w-2xl">
            <h2 class="text-xl font-bold mb-4">Create New Reservation</h2>
            <form action="{{ route('admin.reservations.store') }}" method="POST" id="createReservationForm">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="col-span-1 flex flex-col gap-4">
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Reservation Date</label>
                    <input type="datetime-local" name="reservation_date" id="reservation_date" readonly class="w-full bg-gray-700 text-white rounded p-2">
                </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Guest Name</label>
                    <input type="text" name="guest_name" class="w-full bg-gray-700 text-white rounded p-2" required>
                </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">No Handphone</label>
                            <input type="text" name="guest_phone" class="w-full bg-gray-700 text-white rounded p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Company</label>
                            <input type="text" name="company" class="w-full bg-gray-700 text-white rounded p-2">
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Event Name</label>
                    <select name="event_id" id="eventSelect" class="w-full bg-gray-700 text-white rounded p-2" required>
                        <option value="">Select Event</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" data-price="{{ $event->price }}">{{ $event->name }}</option>
                        @endforeach
                    </select>
                </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Room(s)</label>
                            <select name="rooms[]" id="rooms" class="w-full bg-gray-700 text-white rounded p-2" multiple required>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}">{{ $room->name }}</option>
                                @endforeach
                            </select>
                            <span class="text-xs text-gray-400">(Hold Ctrl/Cmd untuk pilih lebih dari satu)</span>
                        </div>
                    </div>
                    <div class="col-span-1 flex flex-col gap-4">
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Arrival Date & Start Time</label>
                            <div class="flex gap-2">
                                <input type="date" name="arrival_date" id="arrival_date" class="w-1/2 bg-gray-700 text-white rounded p-2" required min="{{ date('Y-m-d') }}">
                                <input type="time" name="arrival_time" id="arrival_time" class="w-1/2 bg-gray-700 text-white rounded p-2" required min="00:00" max="24:00" step="3600">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Departure Date & End Time</label>
                            <div class="flex gap-2">
                                <input type="date" name="departure_date" id="departure_date" class="w-1/2 bg-gray-700 text-white rounded p-2" required min="{{ date('Y-m-d') }}">
                                <input type="time" name="departure_time" id="departure_time" class="w-1/2 bg-gray-700 text-white rounded p-2" required min="00:00" max="24:00" step="3600">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Total Attendance</label>
                            <input type="number" name="total_attendance" id="total_attendance" class="w-full bg-gray-700 text-white rounded p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Price per Pax</label>
                            <input type="number" name="price_per_pax" id="price_per_pax" class="w-full bg-gray-700 text-white rounded p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Total</label>
                            <input type="text" name="total" id="total" class="w-full bg-gray-700 text-white rounded p-2" readonly>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Status</label>
                            <select name="status" class="w-full bg-gray-700 text-white rounded p-2">
                                <option value="confirmed">Confirmed</option>
                                <option value="tentative">Tentative</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm mb-1 font-semibold text-cyan-200">Remark</label>
                    <textarea name="remark" class="w-full bg-gray-700 text-white rounded p-2" rows="2"></textarea>
                </div>
                <div class="flex justify-end space-x-2 mt-6">
                    <button type="button" onclick="closeCreateModal()" class="px-4 py-2 bg-gray-600 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 rounded">Save</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal Edit Reservation -->
    <div id="editReservationModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
        <div class="bg-gray-800 rounded-lg p-6 w-full max-w-2xl">
            <h2 class="text-xl font-bold mb-4">Edit Reservation</h2>
            <form id="editReservationForm" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="col-span-1 flex flex-col gap-4">
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Reservation Date</label>
                            <input type="datetime-local" name="reservation_date" id="edit_reservation_date" readonly class="w-full bg-gray-700 text-white rounded p-2">
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Guest Name</label>
                            <input type="text" name="guest_name" id="edit_guest_name" class="w-full bg-gray-700 text-white rounded p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">No Handphone</label>
                            <input type="text" name="guest_phone" id="edit_guest_phone" class="w-full bg-gray-700 text-white rounded p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Company</label>
                            <input type="text" name="company" id="edit_company" class="w-full bg-gray-700 text-white rounded p-2">
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Event Name</label>
                            <select name="event_id" id="edit_event_id" class="w-full bg-gray-700 text-white rounded p-2" required>
                                <option value="">Select Event</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" data-price="{{ $event->price }}">{{ $event->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Room(s)</label>
                            <select name="rooms[]" id="edit_rooms" class="w-full bg-gray-700 text-white rounded p-2" multiple required>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}">{{ $room->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-span-1 flex flex-col gap-4">
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Arrival Date & Start Time</label>
                            <div class="flex gap-2">
                                <input type="date" name="arrival_date" id="edit_arrival_date" class="w-1/2 bg-gray-700 text-white rounded p-2" required>
                                <input type="time" name="arrival_time" id="edit_arrival_time" class="w-1/2 bg-gray-700 text-white rounded p-2" required min="00:00" max="24:00" step="3600">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Departure Date & End Time</label>
                            <div class="flex gap-2">
                                <input type="date" name="departure_date" id="edit_departure_date" class="w-1/2 bg-gray-700 text-white rounded p-2" required>
                                <input type="time" name="departure_time" id="edit_departure_time" class="w-1/2 bg-gray-700 text-white rounded p-2" required min="00:00" max="24:00" step="3600">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Total Attendance</label>
                            <input type="number" name="total_attendance" id="edit_total_attendance" class="w-full bg-gray-700 text-white rounded p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Price per Pax</label>
                            <input type="number" name="price_per_pax" id="edit_price_per_pax" class="w-full bg-gray-700 text-white rounded p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Total</label>
                            <input type="text" name="total_amount" id="edit_total" class="w-full bg-gray-700 text-white rounded p-2" readonly>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Status</label>
                            <select name="status" id="edit_status" class="w-full bg-gray-700 text-white rounded p-2">
                                <option value="confirmed">Confirmed</option>
                                <option value="tentative">Tentative</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm mb-1 font-semibold text-cyan-200">Remark</label>
                    <textarea name="remark" id="edit_remark" class="w-full bg-gray-700 text-white rounded p-2" rows="2"></textarea>
                </div>
                <div class="flex justify-end space-x-2 mt-6">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-600 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 rounded">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal Cancel Reservation -->
    <div id="cancelReservationModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
        <div class="bg-gray-800 rounded-lg p-6 w-full max-w-md">
            <h2 class="text-xl font-bold mb-4">Cancel Reservation</h2>
            <form id="cancelReservationForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm mb-1">Password Confirmation</label>
                    <input type="password" name="password" class="w-full bg-gray-700 text-white rounded p-2" required>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeCancelModal()" class="px-4 py-2 bg-gray-600 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 rounded">Confirm Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Input Payment -->
    <div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
        <div class="bg-gray-800 rounded-lg p-6 w-full max-w-md">
            <h2 class="text-xl font-bold mb-4">Input Payment</h2>
            <form id="paymentForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm mb-1">Payment Date & Time</label>
                    <input type="datetime-local" name="payment_date" id="payment_date" readonly class="w-full bg-gray-700 text-white rounded p-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm mb-1">Payment Method</label>
                    <select name="payment_method" class="w-full bg-gray-700 text-white rounded p-2" required>
                        <option value="">Select Payment Method</option>
                        <option value="cash">Cash</option>
                        <option value="credit_card">Credit Card</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="qris">QRIS</option>
                        <option value="point">Point</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm mb-1">Amount</label>
                    <input type="number" name="amount" class="w-full bg-gray-700 text-white rounded p-2" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm mb-1">Notes</label>
                    <textarea name="notes" class="w-full bg-gray-700 text-white rounded p-2" rows="2"></textarea>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closePaymentModal()" class="px-4 py-2 bg-gray-600 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 rounded">Save Payment</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal View Detail -->
    <div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
        <div class="bg-gray-800 rounded-lg p-6 w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold">Reservation Detail</h2>
                <button onclick="closeDetailModal()" class="text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div id="detailContent" class="space-y-4">
                <!-- Content will be loaded dynamically -->
            </div>
            <div class="mt-4 flex justify-end">
                <button onclick="exportToPDF()" class="px-4 py-2 bg-blue-600 rounded flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export PDF
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Check In Confirmation -->
    <div id="checkInModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
        <div class="bg-gray-800 rounded-lg p-6 w-full max-w-md">
            <h2 class="text-xl font-bold mb-4 text-blue-300 flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Confirm Check-In
            </h2>
            <p class="mb-6 text-cyan-100">Are you sure you want to <span class="text-blue-400 font-semibold">check in</span> this reservation?</p>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeCheckInModal()" class="px-4 py-2 bg-gray-600 rounded">Cancel</button>
                <button type="button" id="confirmCheckInBtn" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded text-white font-semibold">Yes, Check In</button>
            </div>
        </div>
    </div>
</div>
<script>
    function openCreateModal() {
        // Set reservation_date to current date and time
        const now = new Date();
        const pad = n => n.toString().padStart(2, '0');
        const formatted = now.getFullYear() + '-' + pad(now.getMonth()+1) + '-' + pad(now.getDate()) + 'T' + pad(now.getHours()) + ':' + pad(now.getMinutes());
        document.getElementById('reservation_date').value = formatted;
        document.getElementById('createReservationModal').classList.remove('hidden');
    }
    function closeCreateModal() {
        document.getElementById('createReservationModal').classList.add('hidden');
    }
    function editReservation(id) {
        showLoading();
        fetch(`/admin/reservations/${id}/edit`)
            .then(response => response.json())
            .then(data => {
                // Populate form fields
                document.getElementById('edit_reservation_date').value = data.reservation_date;
                document.getElementById('edit_guest_name').value = data.guest_name;
                document.getElementById('edit_guest_phone').value = data.guest_phone || (data.guest && data.guest.guest_phone ? data.guest.guest_phone : '');
                document.getElementById('edit_event_id').value = data.event_id;
                // Multi-select rooms
                const editRooms = document.getElementById('edit_rooms');
                Array.from(editRooms.options).forEach(opt => {
                    opt.selected = data.rooms.some(room => room.id == opt.value);
                });
                // Arrival/Departure date & time
                if (data.arrival_date) {
                    document.getElementById('edit_arrival_date').value = data.arrival_date.substr(0, 10);
                    document.getElementById('edit_arrival_time').value = data.arrival_date.substr(11, 5);
                } else {
                    document.getElementById('edit_arrival_date').value = '';
                    document.getElementById('edit_arrival_time').value = '';
                }
                if (data.departure_date) {
                    document.getElementById('edit_departure_date').value = data.departure_date.substr(0, 10);
                    document.getElementById('edit_departure_time').value = data.departure_date.substr(11, 5);
                } else {
                    document.getElementById('edit_departure_date').value = '';
                    document.getElementById('edit_departure_time').value = '';
                }
                document.getElementById('edit_total_attendance').value = data.total_attendance;
                document.getElementById('edit_price_per_pax').value = data.price_per_pax;
                document.getElementById('edit_total').value = data.total.toLocaleString('id-ID');
                document.getElementById('edit_company').value = data.company;
                document.getElementById('edit_status').value = data.status;
                document.getElementById('edit_remark').value = data.remark;

                // Set form action
                document.getElementById('editReservationForm').action = `/admin/reservations/${id}`;

                // Show modal
                document.getElementById('editReservationModal').classList.remove('hidden');

                // Initialize flatpickr for date fields
                flatpickr("#edit_arrival_date", {
                    dateFormat: "Y-m-d",
                    minDate: "today",
                    disableMobile: "true"
                });
                flatpickr("#edit_departure_date", {
                    dateFormat: "Y-m-d",
                    minDate: "today",
                    disableMobile: "true"
                });

                hideLoading();
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Error loading reservation data', 'error');
                hideLoading();
            });
    }
    function closeEditModal() {
        document.getElementById('editReservationModal').classList.add('hidden');
    }
    function cancelReservation(id) {
        document.getElementById('cancelReservationForm').action = `/admin/reservations/${id}/cancel`;
        document.getElementById('cancelReservationModal').classList.remove('hidden');
        }
    function closeCancelModal() {
        document.getElementById('cancelReservationModal').classList.add('hidden');
    }
    function openPaymentModal(id) {
        const now = new Date();
        const pad = n => n.toString().padStart(2, '0');
        const formatted = now.getFullYear() + '-' + pad(now.getMonth()+1) + '-' + pad(now.getDate()) + 'T' + pad(now.getHours()) + ':' + pad(now.getMinutes());
        document.getElementById('payment_date').value = formatted;
        document.getElementById('paymentForm').action = `/admin/reservations/${id}/payment`;
        document.getElementById('paymentModal').classList.remove('hidden');
    }
    function closePaymentModal() {
        document.getElementById('paymentModal').classList.add('hidden');
    }
    function openDetailModal(id) {
        showLoading();
        fetch(`/admin/reservations/${id}`, {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            const detailContent = document.getElementById('detailContent');
            detailContent.dataset.reservationId = id;
            detailContent.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-700/50 p-4 rounded-lg">
                        <h3 class="font-semibold mb-2">Reservation Information</h3>
                        <table class="min-w-full text-sm">
                            <tbody>
                                <tr><td class="py-1 pr-4 text-gray-400">ID</td><td class="py-1 font-semibold text-white">${data.id}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Guest</td><td class="py-1 font-semibold text-white">${data.guest_name}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Event</td><td class="py-1 font-semibold text-white">${data.event_name}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Arrival</td><td class="py-1 font-semibold text-white">${data.arrival_date_formatted}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Departure</td><td class="py-1 font-semibold text-white">${data.departure_date_formatted || '-'}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Status</td><td class="py-1 font-semibold">
                                    <span class="px-2 py-1 rounded-full text-xs ${data.status === 'confirmed' ? 'bg-green-500/20 text-green-400' :
                                        (data.status === 'tentative' ? 'bg-yellow-500/20 text-yellow-400' : 'bg-red-500/20 text-red-400')}">
                                        ${data.status.charAt(0).toUpperCase() + data.status.slice(1)}
                                    </span>
                                </td></tr>
                                <tr><td class='py-1 pr-4 text-gray-400'>No Handphone</td><td class='py-1 font-semibold text-white'>${data.guest_phone}</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-gray-700/50 p-4 rounded-lg">
                        <h3 class="font-semibold mb-2">Payment Information</h3>
                        <table class="min-w-full text-sm">
                            <tbody>
                                <tr><td class="py-1 pr-4 text-gray-400">Total Amount</td><td class="py-1 font-semibold text-white">Rp ${data.total_amount_formatted}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Total Paid</td><td class="py-1 font-semibold text-green-400">Rp ${data.total_paid_formatted}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Balance</td><td class="py-1 font-semibold text-yellow-400">Rp ${data.balance_formatted}</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="bg-gray-700/50 p-4 rounded-lg mt-4">
                    <h3 class="font-semibold mb-2">Payment History</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left">
                                    <th class="p-2">Date</th>
                                    <th class="p-2">Method</th>
                                    <th class="p-2">Amount</th>
                                    <th class="p-2">Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.payments.map(payment => `
                                    <tr class="border-t border-gray-600">
                                        <td class="p-2">${payment.payment_date_formatted}</td>
                                        <td class="p-2">${payment.payment_method || payment.method || '-'}</td>
                                        <td class="p-2">Rp ${payment.amount_formatted}</td>
                                        <td class="p-2">${payment.notes || '-'}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
            document.getElementById('detailModal').classList.remove('hidden');
            hideLoading();
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error loading reservation details', 'error');
            hideLoading();
        });
    }
    function closeDetailModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }
    function exportToPDF() {
        const reservationId = document.getElementById('detailContent').dataset.reservationId;
        window.open(`/admin/reservations/${reservationId}/export-pdf`, '_blank');
    }
    // Auto-calc total
    document.getElementById('total_attendance').addEventListener('input', updateTotal);
    document.getElementById('price_per_pax').addEventListener('input', updateTotal);
    function updateTotal() {
        const qty = parseInt(document.getElementById('total_attendance').value) || 0;
        const price = parseInt(document.getElementById('price_per_pax').value) || 0;
        const total = qty * price;
        document.getElementById('total').value = total.toLocaleString('id-ID');
    }
    // Validasi tanggal
    document.getElementById('arrival_date').addEventListener('change', function() {
        const departureDate = document.getElementById('departure_date');
        departureDate.min = this.value;
        if (departureDate.value && departureDate.value < this.value) {
            departureDate.value = this.value;
        }
    });
    // Set price per pax from event dropdown
    document.getElementById('eventSelect').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const price = selected.getAttribute('data-price');
        if (price) {
            document.getElementById('price_per_pax').value = price;
            updateTotal();
        }
    });
    // Format angka saat input
    document.getElementById('price_per_pax').addEventListener('input', function() {
        const value = this.value.replace(/[^\d]/g, '');
        this.value = value;
        updateTotal();
    });
    // Inisialisasi datepickers dengan flatpickr
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#arrival_date", {
            dateFormat: "Y-m-d",
            minDate: "today",
            disableMobile: "true"
        });

        flatpickr("#departure_date", {
            dateFormat: "Y-m-d",
            minDate: "today",
            disableMobile: "true"
        });
    });
    // Pasang event handler yang tepat untuk semua filter
    ['searchBar', 'filterEvent', 'filterArrivalDate', 'filterReservationDate'].forEach(id => {
        document.getElementById(id).addEventListener('change', filterTable);
        document.getElementById(id).addEventListener('input', filterTable);
    });
    document.getElementById('showCancelled').addEventListener('change', filterTable);

    function filterTable() {
        const search = document.getElementById('searchBar').value.toLowerCase();
        const eventFilter = document.getElementById('filterEvent').value;
        const arrivalDateFilter = document.getElementById('filterArrivalDate').value;
        const reservationDateFilter = document.getElementById('filterReservationDate').value;
        const showCancelled = document.getElementById('showCancelled').checked;
        const rows = document.querySelectorAll('#reservationTable tbody tr');
        rows.forEach(row => {
            const eventNameCell = row.querySelector('td[data-label="event_name"]');
            const reservationDateCell = row.querySelector('td[data-label="reservation_date"]');
            const arrivalDateCell = row.querySelector('td[data-label="arrival"]');
            const statusCell = row.querySelector('td[data-label="status"]');
            if (!eventNameCell || !reservationDateCell || !arrivalDateCell || !statusCell) {
                // This will hide the "empty" row if it exists
                if (!row.querySelector('td[colspan="14"]')) {
                    row.style.display = 'none';
                }
                return;
            }
            const eventName = eventNameCell.textContent.trim();
            const reservationDate = reservationDateCell.textContent.trim();
            const arrivalDate = arrivalDateCell.textContent.trim();
            const status = statusCell.textContent.trim().toLowerCase();
            let match = true;
            if (search && !row.textContent.toLowerCase().includes(search)) match = false;
            if (eventFilter && eventName !== eventFilter) match = false;
            if (arrivalDateFilter && !arrivalDate.includes(formatDateFilter(arrivalDateFilter))) match = false;
            if (reservationDateFilter && !reservationDate.startsWith(formatDateFilter(reservationDateFilter))) match = false;
            if (!showCancelled && status.includes('cancelled')) match = false;
            row.style.display = match ? '' : 'none';
        });
    }
    function formatDateFilter(dateStr) {
        // dateStr: '2025-05-28' => '28 May 2025'
        const d = new Date(dateStr);
        return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    }
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date();
        const pad = n => n.toString().padStart(2, '0');
        const formatted = today.getFullYear() + '-' + pad(today.getMonth()+1) + '-' + pad(today.getDate());
        document.getElementById('filterArrivalDate').value = formatted;
        filterTable();
    });
    // Update total calculation for edit form
    document.getElementById('edit_total_attendance').addEventListener('input', updateEditTotal);
    document.getElementById('edit_price_per_pax').addEventListener('input', updateEditTotal);

    function updateEditTotal() {
        const qty = parseInt(document.getElementById('edit_total_attendance').value) || 0;
        const price = parseInt(document.getElementById('edit_price_per_pax').value) || 0;
        const total = qty * price;
        document.getElementById('edit_total').value = total.toLocaleString('id-ID');
    }

    // Format angka saat input di form edit
    document.getElementById('edit_price_per_pax').addEventListener('input', function() {
        const value = this.value.replace(/[^\d]/g, '');
        this.value = value;
        updateEditTotal();
    });

    // Validasi tanggal di form edit
    document.getElementById('edit_arrival_date').addEventListener('change', function() {
        const departureDate = document.getElementById('edit_departure_date');
        departureDate.min = this.value;
        if (departureDate.value && departureDate.value < this.value) {
            departureDate.value = this.value;
        }
    });

    // Helper: update reservation row in table
    function updateReservationRow(reservation) {
        const rows = document.querySelectorAll('#reservationTable tbody tr');
        let row = null;
        rows.forEach(r => {
            const idCell = r.querySelector('td[data-label="id"]');
            if (idCell && idCell.textContent.trim() == reservation.id) {
                row = r;
            }
        });
        if (!row) return;
        row.querySelector('td[data-label="guest_name"]').textContent = reservation.guest_name;
        row.querySelector('td[data-label="event_name"]').textContent = reservation.event_name;
        row.querySelector('td[data-label="arrival"]').innerHTML = `${reservation.arrival_date_formatted}<br><span class="text-xs text-gray-400">${reservation.arrival_time_formatted}</span>`;
        row.querySelector('td[data-label="departure"]').innerHTML = reservation.departure_date_formatted ? `${reservation.departure_date_formatted}<br><span class="text-xs text-gray-400">${reservation.departure_time_formatted}</span>` : '-';
        row.querySelector('td[data-label="total_attendance"]').textContent = reservation.total_attendance;
        row.querySelector('td[data-label="price_per_pax"]').textContent = 'Rp ' + reservation.price_per_pax_formatted;
        row.querySelector('td[data-label="total"]').textContent = 'Rp ' + reservation.total_amount_formatted;
        row.querySelector('td[data-label="created_by"]').textContent = reservation.created_by_name;
        row.querySelector('td[data-label="company"]').textContent = reservation.company ?? '-';
        // Update status badge
        const statusTd = row.querySelector('td[data-label="status"]');
        statusTd.innerHTML = `
            <span class="px-4 py-1 rounded-full text-xs font-semibold flex items-center gap-1
                ${reservation.status === 'confirmed' ? 'bg-green-500/20 text-green-400'
                : (reservation.status === 'tentative' ? 'bg-yellow-500/20 text-yellow-400'
                : 'bg-red-500/20 text-red-400')}">
                ${reservation.status === 'confirmed'
                    ? '<svg class=\'w-4 h-4 inline\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M5 13l4 4L19 7\'/></svg>'
                    : (reservation.status === 'tentative'
                        ? '<svg class=\'w-4 h-4 inline\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><circle cx=\'12\' cy=\'12\' r=\'10\' stroke=\'currentColor\' stroke-width=\'2\' fill=\'none\'/><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M12 8v4l3 3\'/></svg>'
                        : '<svg class=\'w-4 h-4 inline\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M6 18L18 6M6 6l12 12\'/></svg>')}
                    ${reservation.status.charAt(0).toUpperCase() + reservation.status.slice(1)}
                </span>
        `;
    }

    // Edit Reservation AJAX submit
    document.addEventListener('DOMContentLoaded', function() {
        // ... kode lain ...
        // Hindari duplikasi event listener pada form edit
        const editForm = document.getElementById('editReservationForm');
        if (editForm && !editForm.dataset.listenerAttached) {
            editForm.addEventListener('submit', function(e) {
                e.preventDefault();
                showLoading();
                // Pastikan total_amount hanya angka
                const totalInput = document.getElementById('edit_total');
                totalInput.value = totalInput.value.replace(/\./g, '').replace(/,/g, '');
                const formData = new FormData(this);
                fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (response.headers.get('content-type')?.includes('application/json')) {
                        return response.json();
                    } else {
                        return response.text().then(text => { throw new Error('Server returned non-JSON response: ' + text); });
                    }
                })
                .then(data => {
                    if (data.success) {
                        closeEditModal();
                        showToast('Reservation updated successfully');
                        if (data.reservation) {
                            updateReservationRow(data.reservation);
                            filterTable();
                        }
                    } else {
                        showToast(data.message || 'Error updating reservation', 'error');
                    }
                    hideLoading();
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Error updating reservation: ' + error.message, 'error');
                    hideLoading();
                });
            });
            editForm.dataset.listenerAttached = 'true';
        }
    });

    // Cancel Reservation AJAX submit
    document.getElementById('cancelReservationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        showLoading();

        fetch(this.action, {
            method: 'POST',
            body: new FormData(this),
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (response.headers.get('content-type')?.includes('application/json')) {
                return response.json();
            } else {
                return response.text().then(text => { throw new Error('Server returned non-JSON response: ' + text); });
            }
        })
        .then(data => {
            if (data.success) {
                closeCancelModal();
                showToast('Reservation cancelled successfully');
                if (data.reservation) {
                    updateReservationRow(data.reservation);
                    filterTable();
                }
            } else {
                showToast(data.message || 'Error cancelling reservation', 'error');
            }
            hideLoading();
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error cancelling reservation: ' + error.message, 'error');
            hideLoading();
        });
    });

    // Payment AJAX submit
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        showLoading();

        fetch(this.action, {
            method: 'POST',
            body: new FormData(this),
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (response.headers.get('content-type')?.includes('application/json')) {
                return response.json().then(data => ({status: response.status, body: data}));
            } else {
                return response.text().then(text => { throw new Error('Server returned non-JSON response: ' + text); });
            }
        })
        .then(({status, body}) => {
            if (body.success) {
                closePaymentModal();
                showToast('Payment saved successfully');
                if (body.reservation) {
                    updateReservationRow(body.reservation);
                    filterTable();
                }
            } else {
                let msg = body.message || 'Error saving payment';
                if (body.errors) {
                    msg = Object.values(body.errors).flat().join(', ');
                }
                showToast(msg, 'error');
            }
            hideLoading();
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error saving payment: ' + error.message, 'error');
            hideLoading();
        });
    });

    // Show loading overlay
    function showLoading() {
        document.getElementById('loadingOverlay').classList.remove('hidden');
    }

    // Hide loading overlay
    function hideLoading() {
        document.getElementById('loadingOverlay').classList.add('hidden');
    }

    // Show toast notification
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const toastIcon = document.getElementById('toastIcon');
        const toastMessage = document.getElementById('toastMessage');

        // Set icon based on type
        if (type === 'success') {
            toastIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>';
            toast.classList.add('bg-green-500');
        } else {
            toastIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>';
            toast.classList.add('bg-red-500');
        }

        toastMessage.textContent = message;
        toast.classList.remove('translate-y-full', 'opacity-0');

        setTimeout(() => {
            toast.classList.add('translate-y-full', 'opacity-0');
        }, 3000);
    }

    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#filterArrivalDate", {
            dateFormat: "Y-m-d",
            disableMobile: "true"
        });
        flatpickr("#filterReservationDate", {
            dateFormat: "Y-m-d",
            disableMobile: "true"
        });
    });

    document.getElementById('createReservationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        // Pastikan total hanya angka sebelum submit
        const totalInput = document.getElementById('total');
        totalInput.value = totalInput.value.replace(/\./g, '').replace(/,/g, '');
        const formData = new FormData(this);
        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json().then(data => ({status: res.status, body: data})))
        .then(({status, body}) => {
            if (body.success) {
                closeCreateModal();
                addReservationRowToTable(body.reservation);
                document.getElementById('filterArrivalDate').value = '';
                filterTable();
                showToast('Reservation created successfully');
            } else {
                let msg = 'Failed to create reservation';
                if (body.errors) {
                    msg += ': ' + Object.values(body.errors).flat().join(', ');
                }
                showToast(msg, 'error');
            }
        });
    });

    function addReservationRowToTable(reservation) {
        const tbody = document.querySelector('#reservationTable tbody');
        const tr = document.createElement('tr');
        tr.className = 'hover:bg-cyan-800/40 transition-colors duration-200';
        const isCancelled = reservation.status === 'cancelled';
        tr.innerHTML = `
            <td data-label="id" class="px-2 py-2 whitespace-nowrap">${reservation.id}</td>
            <td data-label="reservation_date" class="px-2 py-2 whitespace-nowrap max-w-[120px] truncate">${reservation.reservation_date_formatted}</td>
            <td data-label="guest_name" class="px-2 py-2 max-w-[100px] truncate">${reservation.guest_name}</td>
            <td data-label="event_name" class="px-2 py-2 max-w-[100px] truncate">${reservation.event_name}</td>
            <td data-label="room" class="px-2 py-2 max-w-[120px] truncate">${reservation.room_names ? reservation.room_names.join(', ') : (reservation.room_name ?? '-')}</td>
            <td data-label="arrival" class="px-2 py-2 whitespace-nowrap max-w-[90px] truncate">
                ${reservation.arrival_date_formatted}
                <br>
                <span class="text-xs text-gray-400">${reservation.arrival_time_formatted}</span>
            </td>
            <td data-label="departure" class="px-2 py-2 whitespace-nowrap max-w-[90px] truncate">
                ${reservation.departure_date_formatted ?
                    `${reservation.departure_date_formatted}<br><span class="text-xs text-gray-400">${reservation.departure_time_formatted}</span>`
                    : '-'}
            </td>
            <td data-label="total_attendance" class="px-2 py-2 whitespace-nowrap">${reservation.total_attendance}</td>
            <td data-label="price_per_pax" class="px-2 py-2 whitespace-nowrap max-w-[80px] truncate">Rp ${reservation.price_per_pax_formatted}</td>
            <td data-label="total" class="px-2 py-2 whitespace-nowrap max-w-[90px] truncate">Rp ${reservation.total_amount_formatted}</td>
            <td data-label="created_by" class="px-2 py-2 max-w-[80px] truncate">${reservation.created_by_name}</td>
            <td data-label="company" class="px-2 py-2 max-w-[80px] truncate">${reservation.company ?? '-'}</td>
            <td data-label="status" class="px-2 py-2 whitespace-nowrap max-w-[70px] truncate">
                <span class="px-4 py-1 rounded-full text-xs font-semibold flex items-center gap-1 ${reservation.status === 'confirmed' ? 'bg-green-500/20 text-green-400' : (reservation.status === 'tentative' ? 'bg-yellow-500/20 text-yellow-400' : 'bg-red-500/20 text-red-400')}">
                    ${reservation.status === 'confirmed' ? '<svg class=\'w-4 h-4 inline\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M5 13l4 4L19 7\'/></svg>' : (reservation.status === 'tentative' ? '<svg class=\'w-4 h-4 inline\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><circle cx=\'12\' cy=\'12\' r=\'10\' stroke=\'currentColor\' stroke-width=\'2\' fill=\'none\'/><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M12 8v4l3 3\'/></svg>' : '<svg class=\'w-4 h-4 inline\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M6 18L18 6M6 6l12 12\'/></svg>')}
                    ${reservation.status.charAt(0).toUpperCase() + reservation.status.slice(1)}
                </span>
            </td>
            <td data-label="payment_proof" class="px-2 py-2 whitespace-nowrap max-w-[90px] truncate">
                <span class="text-gray-400">-</span>
            </td>
            <td data-label="actions" class="px-2 py-2 whitespace-nowrap max-w-[80px]">
                <div class="flex items-center gap-2">
                    <button onclick="editReservation(${reservation.id})" class="bg-yellow-500 hover:bg-yellow-600 p-2 rounded-full text-xs flex items-center shadow transition-all duration-200 ${isCancelled ? 'opacity-50 cursor-not-allowed pointer-events-none' : ''}" title="Edit" ${isCancelled ? 'disabled' : ''}>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </button>
                    <button onclick="cancelReservation(${reservation.id})" class="bg-red-500 hover:bg-red-600 p-2 rounded-full text-xs flex items-center shadow transition-all duration-200 ${isCancelled ? 'opacity-50 cursor-not-allowed pointer-events-none' : ''}" title="Cancel" ${isCancelled ? 'disabled' : ''}>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    <button onclick="openPaymentModal(${reservation.id})" class="bg-green-500 hover:bg-green-600 p-2 rounded-full text-xs flex items-center shadow transition-all duration-200 ${isCancelled ? 'opacity-50 cursor-not-allowed pointer-events-none' : ''}" title="Payment" ${isCancelled ? 'disabled' : ''}>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </button>
                    <button onclick="openDetailModal(${reservation.id})" class="bg-gray-500 hover:bg-gray-600 p-2 rounded-full text-xs flex items-center shadow transition-all duration-200 ${isCancelled ? 'opacity-50 cursor-not-allowed pointer-events-none' : ''}" title="Detail" ${isCancelled ? 'disabled' : ''}>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                    <button onclick="checkInReservation(${reservation.id})" class="bg-blue-500 hover:bg-blue-600 p-2 rounded-full text-xs flex items-center shadow transition-all duration-200 ${isCancelled ? 'opacity-50 cursor-not-allowed pointer-events-none' : ''}" title="Check In" ${isCancelled ? 'disabled' : ''}>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </button>
                </div>
            </td>
        `;
        tbody.prepend(tr);
    }

    let checkInReservationId = null;
    function checkInReservation(id) {
        checkInReservationId = id;
        document.getElementById('checkInModal').classList.remove('hidden');
    }
    function closeCheckInModal() {
        document.getElementById('checkInModal').classList.add('hidden');
        checkInReservationId = null;
    }
    document.getElementById('confirmCheckInBtn').onclick = function() {
        if (!checkInReservationId) return;
        showLoading();
        fetch(`/admin/reservations/${checkInReservationId}/check-in`, { headers: { 'Accept': 'application/json' } })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('Check-in successful');
                    // Remove the row from the table
                    const rows = document.querySelectorAll('#reservationTable tbody tr');
                    rows.forEach(row => {
                        const idCell = row.querySelector('td[data-label="id"]');
                        if (idCell && idCell.textContent.trim() == checkInReservationId) {
                            row.remove();
                        }
                    });
                } else {
                    showToast('Failed to check in', 'error');
                }
                hideLoading();
                closeCheckInModal();
            })
            .catch(() => {
                showToast('Failed to check in', 'error');
                hideLoading();
                closeCheckInModal();
            });
    };

    // === SORTING TABLE ===
    (function() {
        const table = document.getElementById('reservationTable');
        const headers = table.querySelectorAll('th.sortable');
        let sortCol = null;
        let sortDir = 1; // 1 = asc, -1 = desc

        headers.forEach(header => {
            header.addEventListener('click', function() {
                const col = this.getAttribute('data-sort');
                if (sortCol === col) {
                    sortDir *= -1;
                } else {
                    sortCol = col;
                    sortDir = 1;
                }
                sortTable(col, sortDir);
                updateSortIcons();
            });
        });

        function sortTable(col, dir) {
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            rows.sort((a, b) => {
                let aVal = getCellValue(a, col);
                let bVal = getCellValue(b, col);
                // Numeric sort for ID and Total
                if (["id", "total"].includes(col)) {
                    aVal = parseFloat(aVal.replace(/[^\d.\-]/g, '')) || 0;
                    bVal = parseFloat(bVal.replace(/[^\d.\-]/g, '')) || 0;
                }
                // Date sort for reservation_date, arrival, departure
                if (["reservation_date", "arrival", "departure"].includes(col)) {
                    aVal = Date.parse(aVal) || 0;
                    bVal = Date.parse(bVal) || 0;
                }
                // Status sort: confirmed < tentative < cancelled
                if (col === "status") {
                    const order = {confirmed: 1, tentative: 2, cancelled: 3};
                    aVal = order[aVal.toLowerCase()] || 99;
                    bVal = order[bVal.toLowerCase()] || 99;
                }
                return aVal > bVal ? dir : aVal < bVal ? -dir : 0;
            });
            rows.forEach(row => tbody.appendChild(row));
        }
        function getCellValue(row, col) {
            const cell = row.querySelector(`td[data-label="${col}"]`);
            if (!cell) return '';
            if (["arrival", "departure"].includes(col)) {
                // Gabungkan tanggal dan jam
                return cell.innerText.replace(/\n/g, ' ');
            }
            return cell.innerText.trim();
        }
        function updateSortIcons() {
            headers.forEach(header => {
                const icon = header.querySelector('.sort-icon');
                if (header.getAttribute('data-sort') === sortCol) {
                    icon.textContent = sortDir === 1 ? '↑' : '↓';
                } else {
                    icon.textContent = '⇅';
                }
            });
        }
    })();
</script>
<!-- Tambahkan CSS untuk flatpickr -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
@endsection
