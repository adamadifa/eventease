<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Reservation;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Count reservations for this week (exclude cancelled)
        $reservationsThisWeek = Reservation::whereBetween('arrival_date', [$startOfWeek, $endOfWeek])
            ->where('status', '!=', 'cancelled')
            ->count();
        // Count reservations for this month (exclude cancelled)
        $reservationsThisMonth = Reservation::whereBetween('arrival_date', [$startOfMonth, $endOfMonth])
            ->where('status', '!=', 'cancelled')
            ->count();
        // Sum revenue for this month (exclude cancelled)
        $revenueThisMonth = Reservation::whereBetween('arrival_date', [$startOfMonth, $endOfMonth])
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        $monthlyData = $this->getMonthlyReservationData();
        $activeEvents = Reservation::with(['event', 'guest'])
            ->where('status', 'confirmed')
            ->whereDate('reservation_date', '>=', $today)
            ->orderBy('reservation_date')
            ->take(8)
            ->get();
        $latestNotifications = $this->getLatestNotifications();
        $recentReservations = Reservation::with(['event', 'guest', 'room'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $stats = [
            'reservations_this_week' => $reservationsThisWeek,
            'reservations_this_month' => $reservationsThisMonth,
            'revenue_this_month' => $revenueThisMonth,
            'monthly_data' => $monthlyData,
            'active_events' => $activeEvents,
            'latest_notifications' => $latestNotifications,
            'recent_reservations' => $recentReservations,
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * API endpoint for dashboard chart data (event count or revenue)
     */
    public function chartData(Request $request)
    {
        $type = $request->input('type', 'event'); // 'event' or 'revenue'
        $period = $request->input('period', 'year'); // 'year', 'month', 'week'
        $year = $request->input('year', Carbon::now()->year);
        $month = $request->input('month', Carbon::now()->month);
        $eventId = $request->input('event_id'); // optional: filter by event

        if ($period === 'year') {
            $start = Carbon::create($year, 1, 1)->startOfYear();
            $end = Carbon::create($year, 12, 31)->endOfYear();
            $groupFormat = '%m';
            $labels = collect(range(1, 12))->map(fn($m) => Carbon::create()->month($m)->format('F'))->toArray();
        } elseif ($period === 'month') {
            $start = Carbon::create($year, $month, 1)->startOfMonth();
            $end = Carbon::create($year, $month, 1)->endOfMonth();
            $daysInMonth = $start->daysInMonth;
            $groupFormat = '%d';
            $labels = collect(range(1, $daysInMonth))->map(fn($d) => str_pad($d, 2, '0', STR_PAD_LEFT))->toArray();
        } else { // week
            $start = Carbon::now()->startOfWeek();
            $end = Carbon::now()->endOfWeek();
            $groupFormat = '%w';
            $labels = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        }

        if ($type === 'event') {
            $query = DB::table('reservations')
                ->selectRaw('event_id, DATE_FORMAT(arrival_date, "' . $groupFormat . '") as period, COUNT(*) as count')
                ->whereBetween('arrival_date', [$start, $end])
                ->where('status', '!=', 'cancelled')
                ->groupBy('event_id', 'period');
            if ($eventId) {
                $query->where('event_id', $eventId);
            }
            $raw = $query->get();
            $events = \App\Models\Event::whereIn('id', $raw->pluck('event_id')->unique())->pluck('name', 'id');
            $datasets = [];
            foreach ($events as $id => $name) {
                $data = array_fill(0, count($labels), 0);
                foreach ($raw->where('event_id', $id) as $row) {
                    $idx = (int)$row->period - ($period === 'year' ? 1 : 0); // month: 1-12, day: 1-31, week: 0-6
                    if (isset($data[$idx])) $data[$idx] = $row->count;
                }
                $datasets[] = [
                    'label' => $name,
                    'data' => $data,
                ];
            }
        } else { // revenue
            // Ambil revenue dari reservations (bukan payments)
            $query = DB::table('reservations')
                ->selectRaw('event_id, DATE_FORMAT(arrival_date, "' . $groupFormat . '") as period, SUM(total_amount) as total')
                ->whereBetween('arrival_date', [$start, $end])
                ->where('status', '!=', 'cancelled')
                ->groupBy('event_id', 'period');
            if ($eventId) {
                $query->where('event_id', $eventId);
            }
            $raw = $query->get();
            $events = \App\Models\Event::whereIn('id', $raw->pluck('event_id')->unique())->pluck('name', 'id');
            $datasets = [];
            foreach ($events as $id => $name) {
                $data = array_fill(0, count($labels), 0);
                foreach ($raw->where('event_id', $id) as $row) {
                    $idx = (int)$row->period - ($period === 'year' ? 1 : 0);
                    if (isset($data[$idx])) $data[$idx] = $row->total;
                }
                $datasets[] = [
                    'label' => $name,
                    'data' => $data,
                ];
            }
        }
        return response()->json([
            'labels' => $labels,
            'datasets' => $datasets,
        ]);
    }

    /**
     * Get monthly reservation data for chart
     */
    private function getMonthlyReservationData()
    {
        $currentYear = Carbon::now()->year;

        $monthlyData = DB::table('reservations')
            ->select(DB::raw('MONTH(arrival_date) as month'), DB::raw('COUNT(*) as count'))
            ->whereYear('arrival_date', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Format data for Chart.js
        $labels = [];
        $data = array_fill(0, 12, 0); // Initialize with zeros for all 12 months

        foreach ($monthlyData as $item) {
            $data[$item->month - 1] = $item->count;
        }

        // Create month labels
        for ($i = 1; $i <= 12; $i++) {
            $labels[] = Carbon::create()->month($i)->format('F');
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    /**
     * Get latest notifications
     */
    private function getLatestNotifications()
    {
        $newReservations = Reservation::where('created_at', '>=', Carbon::now()->subDays(3))
            ->with('guest')
            ->take(3)
            ->get()
            ->map(function ($reservation) {
                return [
                    'type' => 'new_reservation',
                    'message' => "New reservation by {$reservation->guest->name} for {$reservation->event->name}",
                    'time' => $reservation->created_at->diffForHumans(),
                ];
            });

        $recentPayments = Payment::where('created_at', '>=', Carbon::now()->subDays(3))
            ->with('reservation.guest')
            ->take(3)
            ->get()
            ->map(function ($payment) {
                return [
                    'type' => 'payment',
                    'message' => "Payment of $" . $payment->amount . " received for {$payment->reservation->guest->name}'s reservation",
                    'time' => $payment->created_at->diffForHumans(),
                ];
            });

        $cancelledReservations = Reservation::where('status', 'cancelled')
            ->where('updated_at', '>=', Carbon::now()->subDays(3))
            ->with('guest')
            ->take(2)
            ->get()
            ->map(function ($reservation) {
                return [
                    'type' => 'cancellation',
                    'message' => "Reservation by {$reservation->guest->name} was cancelled",
                    'time' => $reservation->updated_at->diffForHumans(),
                ];
            });

        // Combine all notifications and sort by time
        $allNotifications = $newReservations->concat($recentPayments)->concat($cancelledReservations);

        // Sort by the original timestamp rather than the "time ago" string
        return $allNotifications->sortByDesc(function ($notification) {
            // Instead of trying to parse the "time ago" string, we'll use the original timestamp
            // which is already a Carbon instance
            return $notification['time'];
        })->take(8)->values()->all();
    }
}
