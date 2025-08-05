@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-[#0a192f] to-[#1a2a4f] text-white p-8 pl-72">
    <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-cyan-300 mb-2 font-[Orbitron] drop-shadow-cyan">Welcome, {{ Auth::user()->name }}</h1>
        <p class="text-cyan-100 text-lg">Here's a quick overview of your event management dashboard.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
        <div class="bg-cyan-900/60 rounded-2xl p-8 shadow-lg flex flex-col items-center neon-box">
            <p class="text-cyan-200 mb-2">This Week's Reservations</p>
            <p class="text-5xl font-extrabold text-cyan-300">{{ $stats['reservations_this_week'] ?? 0 }}</p>
        </div>
        <div class="bg-cyan-900/60 rounded-2xl p-8 shadow-lg flex flex-col items-center neon-box">
            <p class="text-cyan-200 mb-2">This Month's Reservations</p>
            <p class="text-5xl font-extrabold text-cyan-300">{{ $stats['reservations_this_month'] ?? 0 }}</p>
        </div>
        <div class="bg-cyan-900/60 rounded-2xl p-8 shadow-lg flex flex-col items-center neon-box">
            <p class="text-cyan-200 mb-2">Revenue for This Month</p>
            <p class="text-5xl font-extrabold text-cyan-300">Rp {{ number_format($stats['revenue_this_month'] ?? 0, 0, ',', '.') }}</p>
        </div>
    </div>
    {{-- Grafik Event/Revenue --}}
    <div class="bg-cyan-900/40 rounded-2xl p-8 shadow-lg mb-10">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4 gap-4">
            <h2 class="text-2xl font-bold text-cyan-200">Event & Revenue Chart</h2>
            <div class="flex flex-wrap gap-2 items-center">
                <select id="chartType" class="bg-cyan-800 text-cyan-200 rounded px-3 py-1">
                    <option value="event">Event</option>
                    <option value="revenue">Revenue</option>
                </select>
                <select id="chartPeriod" class="bg-cyan-800 text-cyan-200 rounded px-3 py-1">
                    <option value="year">Year</option>
                    <option value="month">Month</option>
                    <option value="week">Week</option>
                </select>
                <select id="chartEvent" class="bg-cyan-800 text-cyan-200 rounded px-3 py-1 hidden"></select>
            </div>
        </div>
        <canvas id="dashboardChart" class="w-full h-96"></canvas>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    let dashboardChart;
    let chartEventSelect = document.getElementById('chartEvent');
    function fetchChartData() {
        const type = document.getElementById('chartType').value;
        const period = document.getElementById('chartPeriod').value;
        const eventId = chartEventSelect.value || '';
        let url = `{{ route('admin.dashboard.chartData') }}?type=${type}&period=${period}`;
        if (type === 'event' && eventId) url += `&event_id=${eventId}`;
        fetch(url)
            .then(res => res.json())
            .then(data => {
                if (dashboardChart) dashboardChart.destroy();
                dashboardChart = new Chart(document.getElementById('dashboardChart').getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: data.datasets.map((ds, i) => ({
                            ...ds,
                            borderColor: `hsl(${i*60},70%,60%)`,
                            backgroundColor: `hsla(${i*60},70%,60%,0.2)`,
                            fill: true,
                            tension: 0.4
                        }))
                    },
                    options: {responsive: true, plugins: {legend: {display: true}}}
                });
                // Populate event dropdown if type=event
                if (type === 'event') {
                    chartEventSelect.innerHTML = '<option value="">All Events</option>';
                    data.datasets.forEach(ds => {
                        const opt = document.createElement('option');
                        opt.value = ds.label;
                        opt.textContent = ds.label;
                        chartEventSelect.appendChild(opt);
                    });
                    chartEventSelect.classList.remove('hidden');
                } else {
                    chartEventSelect.classList.add('hidden');
                }
            });
    }
    document.getElementById('chartType').addEventListener('change', fetchChartData);
    document.getElementById('chartPeriod').addEventListener('change', fetchChartData);
    chartEventSelect.addEventListener('change', fetchChartData);
    window.addEventListener('DOMContentLoaded', fetchChartData);
    </script>
</div>
@endsection
