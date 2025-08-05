@extends('layouts.admin')

@section('content')
<div class="min-h-screen w-full bg-gradient-to-br from-[#0a192f] to-[#1a2a4f] text-white pl-64 pt-8">
    <div class="w-full">
        <!-- Header & Filter -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-8 bg-white/10 backdrop-blur-md rounded-xl p-8 shadow-2xl mx-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Inhouse Guest List</h1>
                <p class="text-gray-300 mt-1">Monitor and manage all checked-in guests</p>
            </div>
            <div class="flex flex-wrap gap-3 items-center">
                <div class="relative">
                    <input type="text" id="searchBar" placeholder="Search event, guest, company..." class="bg-gray-700/80 text-white p-3 pl-12 rounded-full w-64 focus:ring-2 focus:ring-cyan-500 focus:outline-none shadow-md" oninput="filterTable()">
                    <svg class="w-5 h-5 text-gray-400 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <select id="filterEvent" class="bg-gray-700/80 text-white p-3 rounded-full focus:ring-2 focus:ring-cyan-500 focus:outline-none shadow-md" onchange="filterTable()">
                    <option value="">All Events</option>
                    @foreach($inHouseReservations->pluck('event.name')->unique() as $eventName)
                        @if($eventName)
                        <option value="{{ $eventName }}">{{ $eventName }}</option>
                        @endif
                    @endforeach
                </select>
                <div class="flex items-center gap-2">
                    <label for="filterArrivalDate" class="text-xs text-cyan-200 whitespace-nowrap">Arrival Date</label>
                    <input type="text" id="filterArrivalDate" class="bg-gray-700/80 text-white p-3 rounded-full focus:ring-2 focus:ring-cyan-500 focus:outline-none shadow-md" onchange="filterTable()">
                </div>
                <div class="flex items-center gap-2">
                    <label for="filterDepartureDate" class="text-xs text-cyan-200 whitespace-nowrap">Departure Date</label>
                    <input type="text" id="filterDepartureDate" class="bg-gray-700/80 text-white p-3 rounded-full focus:ring-2 focus:ring-cyan-500 focus:outline-none shadow-md" onchange="filterTable()" placeholder="YYYY-MM-DD">
                </div>
                <div class="flex items-center gap-2">
                    <label for="filterInhouseDate" class="text-xs text-cyan-200 whitespace-nowrap">Inhouse Date</label>
                    <input type="text" id="filterInhouseDate" class="bg-gray-700/80 text-white p-3 rounded-full focus:ring-2 focus:ring-cyan-500 focus:outline-none shadow-md" onchange="filterTable()" placeholder="YYYY-MM-DD">
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="showAllInhouse" class="form-checkbox accent-blue-500">
                    <label for="showAllInhouse" class="text-xs text-cyan-200 whitespace-nowrap">All Reservations</label>
                </div>
            </div>
        </div>
        <!-- Table -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl shadow-2xl overflow-x-auto mx-4">
            <table id="inhouseTable" class="w-full divide-y divide-cyan-800 text-xs">
                <thead class="bg-gradient-to-r from-cyan-800/90 to-blue-900/80 text-cyan-100 text-xs font-semibold sticky top-0 z-10">
                    <tr>
                        <th class="px-2 py-2 text-left uppercase tracking-wide whitespace-nowrap cursor-pointer sortable" data-sort="id">ID <span class="sort-icon">⇅</span></th>
                        <th class="px-2 py-2 text-left uppercase tracking-wide whitespace-nowrap cursor-pointer sortable" data-sort="guest_name">Guest Name <span class="sort-icon">⇅</span></th>
                        <th class="px-2 py-2 text-left uppercase tracking-wide whitespace-nowrap cursor-pointer sortable" data-sort="event">Event <span class="sort-icon">⇅</span></th>
                        <th class="px-2 py-2 text-left uppercase tracking-wide whitespace-nowrap cursor-pointer sortable" data-sort="room">Room <span class="sort-icon">⇅</span></th>
                        <th class="px-2 py-2 text-left uppercase tracking-wide whitespace-nowrap cursor-pointer sortable" data-sort="arrival">Arrival <span class="sort-icon">⇅</span></th>
                        <th class="px-2 py-2 text-left uppercase tracking-wide whitespace-nowrap cursor-pointer sortable" data-sort="departure">Departure <span class="sort-icon">⇅</span></th>
                        <th class="px-2 py-2 text-left uppercase tracking-wide whitespace-nowrap cursor-pointer sortable" data-sort="attendance">Attendance <span class="sort-icon">⇅</span></th>
                        <th class="px-2 py-2 text-left uppercase tracking-wide whitespace-nowrap cursor-pointer sortable" data-sort="total">Total <span class="sort-icon">⇅</span></th>
                        <th class="px-2 py-2 text-left uppercase tracking-wide whitespace-nowrap cursor-pointer sortable" data-sort="paid">Paid <span class="sort-icon">⇅</span></th>
                        <th class="px-2 py-2 text-left uppercase tracking-wide whitespace-nowrap cursor-pointer sortable" data-sort="balance">Balance <span class="sort-icon">⇅</span></th>
                        <th class="px-2 py-2 text-left uppercase tracking-wide whitespace-nowrap cursor-pointer sortable" data-sort="status">Status <span class="sort-icon">⇅</span></th>
                        <th class="px-2 py-2 text-left uppercase tracking-wide whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cyan-800 text-cyan-100 text-xs">
                    @php $today = \Carbon\Carbon::today(); @endphp
                    @foreach ($inHouseReservations as $reservation)
                        @php
                            $isExpired = $reservation->departure_date && \Carbon\Carbon::parse($reservation->departure_date)->lt($today);
                        @endphp
                        <tr class="hover:bg-cyan-800/40 transition-colors duration-200 {{ $isExpired ? 'expired-row' : '' }}">
                            <td data-label="id" class="px-2 py-2 whitespace-nowrap">{{ $reservation->id }}</td>
                            <td data-label="guest_name" class="px-2 py-2 whitespace-nowrap">{{ $reservation->guest->name ?? '-' }}</td>
                            <td data-label="event" class="px-2 py-2 whitespace-nowrap">{{ optional($reservation->event)->name }}</td>
                            <td data-label="room" class="px-2 py-2 whitespace-nowrap">{{ optional($reservation->room)->name ?? '-' }}</td>
                            <td data-label="arrival" class="px-2 py-2 whitespace-nowrap">{{ \Carbon\Carbon::parse($reservation->arrival_date)->format('d M Y') }}</td>
                            <td data-label="departure" class="px-2 py-2 whitespace-nowrap">{{ $reservation->departure_date ? \Carbon\Carbon::parse($reservation->departure_date)->format('d M Y') : '-' }}</td>
                            <td data-label="attendance" class="px-2 py-2 whitespace-nowrap">{{ $reservation->total_attendance }}</td>
                            <td data-label="total" class="px-2 py-2 whitespace-nowrap">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</td>
                            <td data-label="paid" class="px-2 py-2 whitespace-nowrap text-green-400">Rp {{ number_format($reservation->paid_amount, 0, ',', '.') }}</td>
                            <td data-label="balance" class="px-2 py-2 whitespace-nowrap text-yellow-400">Rp {{ number_format($reservation->total_amount - $reservation->paid_amount, 0, ',', '.') }}</td>
                            <td data-label="status" class="px-2 py-2 whitespace-nowrap">
                                @if($isExpired)
                                    <span class="px-4 py-1 rounded-full text-xs font-semibold flex items-center gap-1 bg-gray-500/30 text-gray-300 shadow">Expired</span>
                                @else
                                    <span class="px-4 py-1 rounded-full text-xs font-semibold flex items-center gap-1 bg-gradient-to-r from-cyan-500/30 to-blue-500/30 text-cyan-200 shadow">
                                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        Inhouse
                                    </span>
                                @endif
                            </td>
                            <td class="px-2 py-2 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <button onclick="editInhouse({{ $reservation->id }})" class="bg-yellow-500 hover:bg-yellow-600 p-2 rounded-full text-xs flex items-center shadow transition-all duration-200" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <button onclick="openDetailModal({{ $reservation->id }})" class="bg-gray-500 hover:bg-gray-600 p-2 rounded-full text-xs flex items-center shadow transition-all duration-200" title="Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                    <button onclick="openPaymentModal({{ $reservation->id }})" class="bg-green-500 hover:bg-green-600 p-2 rounded-full text-xs flex items-center shadow transition-all duration-200" title="Payment">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </button>
                                    <button onclick="checkOutInhouse({{ $reservation->id }})" class="bg-blue-500 hover:bg-blue-600 p-2 rounded-full text-xs flex items-center shadow transition-all duration-200" title="Check Out">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-gray-800 rounded-lg p-6 flex flex-col items-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-cyan-500 mb-4"></div>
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

    <!-- Modal Edit Inhouse -->
    <div id="editInhouseModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
        <div class="bg-gray-800 rounded-lg p-6 w-full max-w-2xl">
            <h2 class="text-xl font-bold mb-4">Edit Inhouse</h2>
            <form id="editInhouseForm" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="col-span-1 flex flex-col gap-4">
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Guest Name</label>
                            <input type="text" name="guest_name" id="edit_guest_name" class="w-full bg-gray-700 text-white rounded p-2" readonly>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">No Handphone</label>
                            <input type="text" name="guest_phone" id="edit_guest_phone" class="w-full bg-gray-700 text-white rounded p-2" readonly>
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
                                    <option value="{{ $event->id }}">{{ $event->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Room</label>
                            <select name="room_id" id="edit_room_id" class="w-full bg-gray-700 text-white rounded p-2" required>
                                <option value="">Select Room</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}">{{ $room->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-span-1 flex flex-col gap-4">
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Arrival Date</label>
                            <input type="date" name="arrival_date" id="edit_arrival_date" class="w-full bg-gray-700 text-white rounded p-2" readonly>
                        </div>
                        <div>
                            <label class="block text-sm mb-1 font-semibold text-cyan-200">Departure Date</label>
                            <input type="date" name="departure_date" id="edit_departure_date" class="w-full bg-gray-700 text-white rounded p-2" required>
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
                            <input type="text" name="status" id="edit_status" class="w-full bg-gray-700 text-white rounded p-2" readonly>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm mb-1 font-semibold text-cyan-200">Notes</label>
                    <textarea name="notes" id="edit_notes" class="w-full bg-gray-700 text-white rounded p-2" rows="2"></textarea>
                </div>
                <div class="flex justify-end space-x-2 mt-6">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-600 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 rounded">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Payment -->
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
                <h2 class="text-xl font-bold">Inhouse Detail</h2>
                <button onclick="closeDetailModal()" class="text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div id="detailContent" class="space-y-4">
                <!-- Content will be loaded dynamically -->
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<style>
    .expired-row { background-color: rgba(55,65,81,0.4) !important; color: #a0aec0 !important; }
</style>
<script>
// === FILTERING & DATEPICKER ===
function formatDateFilter(dateStr) {
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
}
function filterTable() {
    const search = document.getElementById('searchBar').value.toLowerCase();
    const eventFilter = document.getElementById('filterEvent').value;
    const arrivalDateFilter = document.getElementById('filterArrivalDate').value;
    const departureDateFilter = document.getElementById('filterDepartureDate').value;
    const inhouseDateFilter = document.getElementById('filterInhouseDate').value;
    const showAll = document.getElementById('showAllInhouse').checked;
    const rows = document.querySelectorAll('#inhouseTable tbody tr');
    let today = new Date();
    today.setHours(0,0,0,0);
    rows.forEach(row => {
        const eventNameCell = row.children[2];
        const arrivalDateCell = row.children[4];
        const departureDateCell = row.children[5];
        if (!eventNameCell || !arrivalDateCell || !departureDateCell) {
            row.style.display = 'none';
            return;
        }
        const eventName = eventNameCell.textContent.trim();
        const arrivalDate = arrivalDateCell.textContent.trim();
        const departureDate = departureDateCell.textContent.trim();
        let match = true;
        if (search && !row.textContent.toLowerCase().includes(search)) match = false;
        if (eventFilter && eventName !== eventFilter) match = false;
        if (arrivalDateFilter && arrivalDate !== formatDateFilter(arrivalDateFilter)) match = false;
        // All Reservations: tampilkan semua data
        if (!showAll) {
            // Departure date logic: hanya data departure >= hari ini
            if (departureDate !== '-') {
                const depDate = new Date(departureDate);
                depDate.setHours(0,0,0,0);
                if (depDate < today) match = false;
            }
        }
        if (departureDateFilter && departureDate !== formatDateFilter(departureDateFilter)) match = false;
        row.style.display = match ? '' : 'none';
    });
}
document.addEventListener('DOMContentLoaded', function() {
    flatpickr('#filterArrivalDate', { dateFormat: 'Y-m-d', disableMobile: 'true' });
    flatpickr('#filterDepartureDate', { dateFormat: 'Y-m-d', disableMobile: 'true' });
    // Set default value inhouse date ke hari ini
    const today = new Date();
    const pad = n => n.toString().padStart(2, '0');
    const formatted = today.getFullYear() + '-' + pad(today.getMonth()+1) + '-' + pad(today.getDate());
    document.getElementById('filterInhouseDate').value = formatted;
    flatpickr('#filterInhouseDate', { dateFormat: 'Y-m-d', disableMobile: 'true', defaultDate: formatted });
    filterTable();
    ['searchBar', 'filterEvent', 'filterArrivalDate', 'filterDepartureDate', 'filterInhouseDate', 'showAllInhouse'].forEach(id => {
        document.getElementById(id).addEventListener('change', filterTable);
        document.getElementById(id).addEventListener('input', filterTable);
    });
});

// === MODAL HANDLERS ===
function showLoading() {
    document.getElementById('loadingOverlay').classList.remove('hidden');
}
function hideLoading() {
    document.getElementById('loadingOverlay').classList.add('hidden');
}
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    const toastIcon = document.getElementById('toastIcon');
    const toastMessage = document.getElementById('toastMessage');
    if (type === 'success') {
        toastIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>';
        toast.classList.add('bg-green-500');
        toast.classList.remove('bg-red-500');
    } else {
        toastIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>';
        toast.classList.add('bg-red-500');
        toast.classList.remove('bg-green-500');
    }
    toastMessage.textContent = message;
    toast.classList.remove('translate-y-full', 'opacity-0');
    setTimeout(() => {
        toast.classList.add('translate-y-full', 'opacity-0');
    }, 3000);
}

// === AJAX MODALS ===
function editInhouse(id) {
    showLoading();
    fetch(`/admin/in-house/${id}/edit`, { headers: { 'Accept': 'application/json' } })
        .then(res => res.json())
        .then(data => {
            document.getElementById('edit_guest_name').value = data.guest_name;
            document.getElementById('edit_guest_phone').value = data.guest_phone;
            document.getElementById('edit_company').value = data.company || '';
            document.getElementById('edit_event_id').value = data.event_id;
            document.getElementById('edit_room_id').value = data.room_id;
            document.getElementById('edit_arrival_date').value = data.arrival_date;
            document.getElementById('edit_departure_date').value = data.departure_date;
            document.getElementById('edit_total_attendance').value = data.total_attendance;
            document.getElementById('edit_price_per_pax').value = data.price_per_pax;
            document.getElementById('edit_total').value = data.total_amount_formatted;
            document.getElementById('edit_status').value = data.status;
            document.getElementById('edit_notes').value = data.notes || '';
            document.getElementById('editInhouseForm').action = `/admin/in-house/${id}`;
            document.getElementById('editInhouseModal').classList.remove('hidden');
            flatpickr('#edit_departure_date', { dateFormat: 'Y-m-d', minDate: 'today', disableMobile: 'true' });
            hideLoading();
        })
        .catch(() => { showToast('Error loading data', 'error'); hideLoading(); });
}
function closeEditModal() {
    document.getElementById('editInhouseModal').classList.add('hidden');
}
document.getElementById('editInhouseForm').addEventListener('submit', function(e) {
    e.preventDefault();
    showLoading();
    const formData = new FormData(this);
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            closeEditModal();
            showToast('Inhouse updated successfully');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast(data.message || 'Error updating inhouse', 'error');
        }
        hideLoading();
    })
    .catch(() => { showToast('Error updating inhouse', 'error'); hideLoading(); });
});

function openPaymentModal(id) {
    const now = new Date();
    const pad = n => n.toString().padStart(2, '0');
    const formatted = now.getFullYear() + '-' + pad(now.getMonth()+1) + '-' + pad(now.getDate()) + 'T' + pad(now.getHours()) + ':' + pad(now.getMinutes());
    document.getElementById('payment_date').value = formatted;
    document.getElementById('paymentForm').action = `/admin/in-house/${id}/payment`;
    document.getElementById('paymentModal').classList.remove('hidden');
}
function closePaymentModal() {
    document.getElementById('paymentModal').classList.add('hidden');
}
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    showLoading();
    fetch(this.action, {
        method: 'POST',
        body: new FormData(this),
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            closePaymentModal();
            showToast('Payment saved successfully');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            let msg = data.message || 'Error saving payment';
            if (data.errors) msg = Object.values(data.errors).flat().join(', ');
            showToast(msg, 'error');
        }
        hideLoading();
    })
    .catch(() => { showToast('Error saving payment', 'error'); hideLoading(); });
});

function openDetailModal(id) {
    showLoading();
    fetch(`/admin/in-house/${id}`, { headers: { 'Accept': 'application/json' } })
        .then(res => res.json())
        .then(data => {
            const detailContent = document.getElementById('detailContent');
            detailContent.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-700/50 p-4 rounded-lg">
                        <h3 class="font-semibold mb-2">Reservation Information</h3>
                        <table class="min-w-full text-sm">
                            <tbody>
                                <tr><td class="py-1 pr-4 text-gray-400">ID</td><td class="py-1 font-semibold text-white">${data.id}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Guest</td><td class="py-1 font-semibold text-white">${data.guest_name}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">No Handphone</td><td class="py-1 font-semibold text-white">${data.guest_phone}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Company</td><td class="py-1 font-semibold text-white">${data.company ?? '-'}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Event</td><td class="py-1 font-semibold text-white">${data.event_name}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Room</td><td class="py-1 font-semibold text-white">${data.room_name ?? '-'}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Arrival</td><td class="py-1 font-semibold text-white">${data.arrival_date_formatted}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Departure</td><td class="py-1 font-semibold text-white">${data.departure_date_formatted || '-'}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Attendance</td><td class="py-1 font-semibold text-white">${data.total_attendance}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Created By</td><td class="py-1 font-semibold text-white">${data.created_by_name}</td></tr>
                                <tr><td class="py-1 pr-4 text-gray-400">Status</td><td class="py-1 font-semibold">
                                    <span class="px-2 py-1 rounded-full text-xs bg-gradient-to-r from-cyan-500/30 to-blue-500/30 text-cyan-200">${data.status.charAt(0).toUpperCase() + data.status.slice(1)}</span>
                                </td></tr>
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
                                ${(data.payments || []).map(payment => `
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
        .catch(() => { showToast('Error loading detail', 'error'); hideLoading(); });
}
function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

// === CHECK OUT ===
function checkOutInhouse(id) {
    if (!confirm('Check out this guest?')) return;
    showLoading();
    fetch(`/admin/in-house/${id}/check-out`, { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' } })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast('Check out successful');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showToast(data.message || 'Failed to check out', 'error');
            }
            hideLoading();
        })
        .catch(() => { showToast('Failed to check out', 'error'); hideLoading(); });
}

// === SORTING TABLE ===
(function() {
    const table = document.getElementById('inhouseTable');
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
            // Numeric sort for ID, Attendance, Total, Paid, Balance
            if (["id", "attendance", "total", "paid", "balance"].includes(col)) {
                aVal = parseFloat(aVal.replace(/[^\d.\-]/g, '')) || 0;
                bVal = parseFloat(bVal.replace(/[^\d.\-]/g, '')) || 0;
            }
            // Date sort for arrival, departure
            if (["arrival", "departure"].includes(col)) {
                aVal = Date.parse(aVal) || 0;
                bVal = Date.parse(bVal) || 0;
            }
            // Status sort: Inhouse < Expired
            if (col === "status") {
                const order = {inhouse: 1, expired: 2};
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
@endsection
