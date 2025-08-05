@extends('layouts.admin')

@section('styles')
<!-- FullCalendar CSS -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
<style>
    .fc {
        background-color: #1F2937; /* bg-gray-800 */
        color: #F9FAFB; /* text-gray-50 */
    }
    .fc .fc-toolbar-title {
        color: #FFFFFF;
    }
    .fc .fc-col-header-cell-cushion, .fc .fc-daygrid-day-number {
        color: #D1D5DB; /* text-gray-300 */
    }
    .fc-theme-standard .fc-scrollgrid, .fc-theme-standard th, .fc-theme-standard td {
        border-color: #374151; /* border-gray-700 */
    }
    .fc .fc-button {
        background-color: #3B82F6; /* bg-blue-600 */
        border: none;
    }
    .fc .fc-button:hover {
        background-color: #2563EB; /* bg-blue-700 */
    }
</style>
@endsection

@section('content')
<div class="bg-gray-900 text-white min-h-screen pl-72">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col md:flex-row justify-between items-center mb-8">
            <h1 class="text-3xl font-bold mb-4 md:mb-0">Room Availability</h1>
            <form method="get" class="flex gap-2 items-center">
                <select name="mode" id="mode" class="px-2 py-1 bg-gray-700 rounded" onchange="this.form.submit()">
                    <option value="week" {{ $mode == 'week' ? 'selected' : '' }}>Week</option>
                    <option value="month" {{ $mode == 'month' ? 'selected' : '' }}>Month</option>
                    <option value="year" {{ $mode == 'year' ? 'selected' : '' }}>Year</option>
                    <option value="custom" {{ $mode == 'custom' ? 'selected' : '' }}>Custom</option>
                </select>
                <input type="date" name="start" value="{{ $startDate->format('Y-m-d') }}" class="px-2 py-1 bg-gray-700 rounded" onchange="this.form.submit()">
                @if($mode == 'custom')
                    <input type="number" name="days" min="1" max="365" value="{{ request('days', 7) }}" class="w-20 px-2 py-1 bg-gray-700 rounded" onchange="this.form.submit()">
                @endif
                <a href="?mode={{ $mode }}&start={{ $prev = $mode == 'week' ? $startDate->copy()->subDays(7)->format('Y-m-d') : ($mode == 'month' ? $startDate->copy()->subMonth()->format('Y-m-d') : ($mode == 'year' ? $startDate->copy()->subYear()->format('Y-m-d') : $startDate->copy()->subDays(request('days',7))->format('Y-m-d'))) }}@if($mode=='custom')&days={{ request('days',7) }}@endif" class="px-4 py-2 bg-gray-700 rounded hover:bg-gray-600">&laquo; Prev</a>
                <span class="px-4 py-2 bg-gray-700 rounded">{{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</span>
                <a href="?mode={{ $mode }}&start={{ $next = $mode == 'week' ? $startDate->copy()->addDays(7)->format('Y-m-d') : ($mode == 'month' ? $startDate->copy()->addMonth()->format('Y-m-d') : ($mode == 'year' ? $startDate->copy()->addYear()->format('Y-m-d') : $startDate->copy()->addDays(request('days',7))->format('Y-m-d'))) }}@if($mode=='custom')&days={{ request('days',7) }}@endif" class="px-4 py-2 bg-gray-700 rounded hover:bg-gray-600">Next &raquo;</a>
            </form>
        </div>
        <div class="bg-gray-800 rounded-lg p-6 overflow-x-auto">
            <table class="min-w-max w-full border border-gray-700 text-xs">
                <thead>
                    <tr>
                        <th class="p-2 border border-gray-700 bg-gray-700">Meeting Room</th>
                        <th class="p-2 border border-gray-700 bg-gray-700">Time</th>
                        @foreach($dates as $date)
                            <th class="p-2 border border-gray-700 bg-gray-700 text-center">{{ $date->format('j M') }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($rooms as $room)
                        @foreach($hours as $hour)
                            <tr>
                                @if($hour == $hours[0])
                                    <td class="p-2 border border-gray-700 bg-gray-900 font-bold" rowspan="{{ count($hours) }}">{{ $room->name }}</td>
                                @endif
                                <td class="p-2 border border-gray-700 bg-gray-900">{{ sprintf('%02d:00', $hour) }}</td>
                                @foreach($dates as $date)
                                    @php
                                        $found = $bookings->first(function($b) use ($room, $date, $hour) {
                                            $start = \Carbon\Carbon::parse($b->arrival_date);
                                            $end = \Carbon\Carbon::parse($b->departure_date);
                                            $slot = $date->copy()->setHour($hour)->setMinute(0)->setSecond(0);
                                            return $b->rooms->contains('id', $room->id) && $slot >= $start && $slot < $end;
                                        });
                                    @endphp
                                    <td class="p-2 border border-gray-700 text-center {{ $found ? 'bg-red-700/80' : 'bg-green-800/40' }}">
                                        @if($found)
                                            <div class="font-semibold">Booked</div>
                                            <div class="text-xs">{{ $found->guest->name ?? '-' }}</div>
                                            <div class="text-xs italic">{{ $found->event->name ?? '-' }}</div>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
