@extends('layouts.admin')

@section('content')
<div class="min-h-screen w-full bg-gradient-to-br from-[#0a192f] to-[#1a2a4f] text-white pl-64 pt-8">
    <div class="w-full">
        <!-- Header & Filters -->
        <form method="GET" class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-8 bg-white/10 backdrop-blur-md rounded-xl p-8 shadow-2xl mx-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Reports & Analytics</h1>
                <p class="text-gray-300 mt-1">Comprehensive event, reservation, and financial reports</p>
            </div>
            <div class="flex flex-wrap gap-3 items-center">
                <div class="relative">
                    <input type="text" name="search" value="{{ $search }}" id="searchBar" placeholder="Search event, guest, company..." class="bg-gray-700/80 text-white p-3 pl-12 rounded-full w-64 focus:ring-2 focus:ring-cyan-500 focus:outline-none shadow-md">
                    <svg class="w-5 h-5 text-gray-400 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <div class="flex items-center gap-2">
                    <label for="dateRange" class="text-xs text-cyan-200 whitespace-nowrap">Date Range</label>
                    <input type="text" id="dateRange" name="date_range" class="bg-gray-700/80 text-white p-3 rounded-full focus:ring-2 focus:ring-cyan-500 focus:outline-none shadow-md" placeholder="Select date range" autocomplete="off">
                </div>
                <button type="submit" class="px-4 py-2 bg-cyan-600 rounded text-white font-semibold shadow">Filter</button>
            </div>
        </form>
        <!-- Summary Cards -->
        <div class="mx-4 mb-8 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <div class="bg-cyan-900/80 rounded-xl p-6 flex flex-col items-center shadow-lg">
                <div class="text-2xl font-bold text-cyan-300">{{ $totalReservations }}</div>
                <div class="text-sm text-gray-300 mt-2">Total Reservations</div>
            </div>
            <div class="bg-cyan-900/80 rounded-xl p-6 flex flex-col items-center shadow-lg">
                <div class="text-2xl font-bold text-green-400">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="text-sm text-gray-300 mt-2">Total Revenue</div>
            </div>
            <div class="bg-cyan-900/80 rounded-xl p-6 flex flex-col items-center shadow-lg">
                <div class="text-2xl font-bold text-yellow-400">Rp {{ number_format($outstandingBalance, 0, ',', '.') }}</div>
                <div class="text-sm text-gray-300 mt-2">Outstanding Balance</div>
            </div>
            <div class="bg-cyan-900/80 rounded-xl p-6 flex flex-col items-center shadow-lg">
                <div class="text-2xl font-bold text-blue-400">{{ $topEventNames[0] ?? '-' }}</div>
                <div class="text-sm text-gray-300 mt-2">Top Event</div>
            </div>
        </div>
        <!-- Reservation & Financial Charts -->
        <div class="mx-4 mb-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white/10 rounded-2xl shadow-2xl p-6 flex flex-col gap-4">
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-cyan-200 mb-2">Reservation Trend</h2>
                    <a href="{{ route('admin.reports.exportReservationsExcel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="text-xs bg-cyan-700 px-3 py-1 rounded text-white">Export Excel</a>
                </div>
                <canvas id="reservationTrendChart" class="h-56"></canvas>
            </div>
            <div class="bg-white/10 rounded-2xl shadow-2xl p-6 flex flex-col gap-4">
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-cyan-200 mb-2">Revenue Trend</h2>
                    <a href="{{ route('admin.reports.exportFinancialReportExcel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="text-xs bg-cyan-700 px-3 py-1 rounded text-white">Export Excel</a>
                </div>
                <canvas id="revenueTrendChart" class="h-56"></canvas>
            </div>
        </div>
        <div class="mx-4 mb-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white/10 rounded-2xl shadow-2xl p-6 flex flex-col gap-4">
                <h2 class="text-xl font-semibold text-cyan-200 mb-2">Reservation Status Breakdown</h2>
                <canvas id="statusBreakdownChart" class="h-56"></canvas>
            </div>
            <div class="bg-white/10 rounded-2xl shadow-2xl p-6 flex flex-col gap-4">
                <h2 class="text-xl font-semibold text-cyan-200 mb-2">Revenue by Payment Method</h2>
                <canvas id="revenueByMethodChart" class="h-56"></canvas>
            </div>
        </div>
        <div class="mx-4 mb-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white/10 rounded-2xl shadow-2xl p-6 flex flex-col gap-4">
                <h2 class="text-xl font-semibold text-cyan-200 mb-2">Top 5 Events by Reservation</h2>
                <table class="min-w-full text-sm text-cyan-100">
                    <thead><tr><th class="p-2 text-left">Event</th><th class="p-2 text-right">Reservations</th></tr></thead>
                    <tbody>
                        @foreach($topEventNames as $i => $name)
                        <tr><td class="p-2">{{ $name }}</td><td class="p-2 text-right">{{ $topEventCounts[$i] }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="bg-white/10 rounded-2xl shadow-2xl p-6 flex flex-col gap-4">
                <h2 class="text-xl font-semibold text-cyan-200 mb-2">Top 5 Guests/Companies</h2>
                <table class="min-w-full text-sm text-cyan-100">
                    <thead><tr><th class="p-2 text-left">Guest/Company</th><th class="p-2 text-right">Reservations</th></tr></thead>
                    <tbody>
                        @foreach($topGuests as $guestId => $count)
                        <tr><td class="p-2">{{ $guestNames[$guestId] ?? '-' }}</td><td class="p-2 text-right">{{ $count }}</td></tr>
                        @endforeach
                        @foreach($topCompanies as $company => $count)
                        @if($company)
                        <tr><td class="p-2">{{ $company }}</td><td class="p-2 text-right">{{ $count }}</td></tr>
                        @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mx-4 mb-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white/10 rounded-2xl shadow-2xl p-6 flex flex-col gap-4">
                <h2 class="text-xl font-semibold text-cyan-200 mb-2">Room Utilization</h2>
                <table class="min-w-full text-sm text-cyan-100">
                    <thead><tr><th class="p-2 text-left">Room</th><th class="p-2 text-right">Reservations</th><th class="p-2 text-right">Revenue</th></tr></thead>
                    <tbody>
                        @foreach($roomOccupancy as $room => $count)
                        <tr><td class="p-2">{{ $room }}</td><td class="p-2 text-right">{{ $count }}</td><td class="p-2 text-right">Rp {{ number_format($roomRevenue[$room] ?? 0, 0, ',', '.') }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="flex gap-4 mt-4">
                    <div>
                        <div class="text-xs text-gray-400">Most Booked</div>
                        @foreach($mostBookedRooms as $room => $count)
                        <div class="text-cyan-300 font-bold">{{ $room }} ({{ $count }})</div>
                        @endforeach
                    </div>
                    <div>
                        <div class="text-xs text-gray-400">Least Booked</div>
                        @foreach($leastBookedRooms as $room => $count)
                        <div class="text-cyan-300 font-bold">{{ $room }} ({{ $count }})</div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="bg-white/10 rounded-2xl shadow-2xl p-6 flex flex-col gap-4">
                <h2 class="text-xl font-semibold text-cyan-200 mb-2">Repeat Guest Rate</h2>
                <div class="text-3xl font-bold text-cyan-300 mb-2">{{ number_format($repeatGuestRate, 1) }}%</div>
                <div class="text-gray-400">Guests who made more than one reservation</div>
            </div>
        </div>
        <div class="mx-4 mb-8 grid grid-cols-1 gap-8">
            <div class="bg-white/10 rounded-2xl shadow-2xl p-6 flex flex-col gap-4">
                <h2 class="text-xl font-semibold text-cyan-200 mb-2">Event Performance</h2>
                <table class="min-w-full text-sm text-cyan-100">
                    <thead><tr><th class="p-2 text-left">Event</th><th class="p-2 text-right">Reservations</th><th class="p-2 text-right">Revenue</th><th class="p-2 text-right">Attendance</th><th class="p-2 text-right">Capacity</th></tr></thead>
                    <tbody>
                        @foreach($eventPerformance as $event => $perf)
                        <tr>
                            <td class="p-2">{{ $event }}</td>
                            <td class="p-2 text-right">{{ $perf['reservations'] }}</td>
                            <td class="p-2 text-right">Rp {{ number_format($perf['revenue'], 0, ',', '.') }}</td>
                            <td class="p-2 text-right">{{ $eventOccupancy[$event]['attendance'] ?? 0 }}</td>
                            <td class="p-2 text-right">{{ $eventOccupancy[$event]['capacity'] ?? 0 }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="text-xs text-gray-400 mt-2">Event Date Range: {{ $eventDateRange['earliest'] ?? '-' }} to {{ $eventDateRange['latest'] ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Date range picker
flatpickr('#dateRange', {
    mode: 'range',
    dateFormat: 'Y-m-d',
    disableMobile: 'true',
    defaultDate: ['{{ $startDate->format('Y-m-d') }}', '{{ $endDate->format('Y-m-d') }}'],
    onChange: function(selectedDates, dateStr, instance) {
        // Auto-submit form on date change
        if(selectedDates.length === 2) {
            document.querySelector('form').submit();
        }
    }
});
// Chart.js
const reservationTrend = @json(array_values($reservationTrend->toArray()));
const reservationTrendLabels = @json(array_keys($reservationTrend->toArray()));
const revenueTrend = @json(array_values($revenueTrend->toArray()));
const revenueTrendLabels = @json(array_keys($revenueTrend->toArray()));
const statusBreakdown = @json($statusBreakdown);
const revenueByMethod = @json($revenueByMethod);

// Reservation Trend Chart
new Chart(document.getElementById('reservationTrendChart'), {
    type: 'line',
    data: {
        labels: reservationTrendLabels,
        datasets: [{
            label: 'Reservations',
            data: reservationTrend,
            borderColor: '#06b6d4',
            backgroundColor: 'rgba(6,182,212,0.2)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {responsive: true, plugins: {legend: {display: false}}}
});
// Revenue Trend Chart
new Chart(document.getElementById('revenueTrendChart'), {
    type: 'line',
    data: {
        labels: revenueTrendLabels,
        datasets: [{
            label: 'Revenue',
            data: revenueTrend,
            borderColor: '#22d3ee',
            backgroundColor: 'rgba(34,211,238,0.2)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {responsive: true, plugins: {legend: {display: false}}}
});
// Status Breakdown Chart
new Chart(document.getElementById('statusBreakdownChart'), {
    type: 'pie',
    data: {
        labels: Object.keys(statusBreakdown),
        datasets: [{
            data: Object.values(statusBreakdown),
            backgroundColor: ['#06b6d4','#fbbf24','#f87171','#818cf8','#34d399']
        }]
    },
    options: {responsive: true}
});
// Revenue by Method Chart
new Chart(document.getElementById('revenueByMethodChart'), {
    type: 'bar',
    data: {
        labels: Object.keys(revenueByMethod),
        datasets: [{
            label: 'Revenue',
            data: Object.values(revenueByMethod),
            backgroundColor: '#22d3ee'
        }]
    },
    options: {responsive: true, plugins: {legend: {display: false}}}
});
</script>
@endsection
