<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Event;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReservationsExport;
use App\Exports\PaymentsExport;
use App\Exports\EventsReportExport;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now()->endOfDay();
        $search = $request->input('search');

        // Reservation Summary
        $reservationQuery = Reservation::with(['event', 'room', 'guest'])
            ->whereBetween('reservation_date', [$startDate, $endDate]);
        if ($search) {
            $reservationQuery->where(function ($q) use ($search) {
                $q->whereHas('event', fn($q) => $q->where('name', 'like', "%$search%"))
                    ->orWhereHas('guest', fn($q) => $q->where('name', 'like', "%$search%"))
                    ->orWhere('company', 'like', "%$search%")
                    ->orWhereHas('room', fn($q) => $q->where('name', 'like', "%$search%"));
            });
        }
        $reservations = $reservationQuery->get();
        $totalReservations = $reservations->count();
        $statusBreakdown = $reservations->groupBy('status')->map->count();
        $occupancyRate = $reservations->sum('total_attendance') / max(1, $reservations->sum(fn($r) => optional($r->room)->capacity ?? 0)) * 100;
        $topEvents = $reservations->groupBy('event_id')->map->count()->sortDesc()->take(5);
        $topEventNames = $topEvents->keys()->map(fn($id) => optional($reservations->firstWhere('event_id', $id))->event->name)->toArray();
        $topEventCounts = $topEvents->values()->toArray();
        $reservationTrend = $reservations->groupBy(fn($r) => Carbon::parse($r->reservation_date)->format('Y-m-d'))->map->count();

        // Financial Summary
        $payments = Payment::whereBetween('payment_date', [$startDate, $endDate])->with('reservation.event')->get();
        $totalRevenue = $payments->sum('amount');
        $revenueByMethod = $payments->groupBy('payment_method')->map->sum('amount');
        $outstandingBalance = $reservations->sum(fn($r) => $r->total_amount - $r->paid_amount);
        $topPayingEvents = $payments->groupBy(fn($p) => optional($p->reservation->event)->name)->map->sum('amount')->sortDesc()->take(5);
        $topPayingClients = $payments->groupBy(fn($p) => optional($p->reservation->guest)->name)->map->sum('amount')->sortDesc()->take(5);
        $revenueTrend = $payments->groupBy(fn($p) => Carbon::parse($p->payment_date)->format('Y-m-d'))->map->sum('amount');

        // Event Report
        $events = Event::with('reservations')->get();
        $eventPerformance = $events->mapWithKeys(fn($e) => [$e->name => [
            'reservations' => $e->reservations->count(),
            'revenue' => $e->reservations->sum('total_amount')
        ]]);
        $eventOccupancy = $events->mapWithKeys(fn($e) => [$e->name => [
            'attendance' => $e->reservations->sum('total_attendance'),
            'capacity' => $e->reservations->sum(fn($r) => optional($r->room)->capacity ?? 0)
        ]]);
        $eventDateRange = [
            'earliest' => $events->flatMap->reservations->min('reservation_date'),
            'latest' => $events->flatMap->reservations->max('reservation_date'),
        ];

        // Guest/Company Report
        $guests = $reservations->groupBy('guest_id');
        $topGuests = $guests->map->count()->sortDesc()->take(5);
        $repeatGuestRate = $guests->filter(fn($g) => $g->count() > 1)->count() / max(1, $guests->count()) * 100;
        $topCompanies = $reservations->groupBy('company')->map->count()->sortDesc()->take(5);

        // Room Utilization
        $rooms = \App\Models\Room::with('reservations')->get();
        $roomOccupancy = $rooms->mapWithKeys(fn($r) => [$r->name => $r->reservations->count()]);
        $mostBookedRooms = $roomOccupancy->sortDesc()->take(3);
        $leastBookedRooms = $roomOccupancy->sort()->take(3);
        $roomRevenue = $rooms->mapWithKeys(fn($r) => [$r->name => $r->reservations->sum('total_amount')]);

        $guestNames = $reservations->pluck('guest.name', 'guest_id')->toArray();

        return view('admin.reports.index', compact(
            'totalReservations',
            'statusBreakdown',
            'occupancyRate',
            'topEventNames',
            'topEventCounts',
            'reservationTrend',
            'totalRevenue',
            'revenueByMethod',
            'outstandingBalance',
            'topPayingEvents',
            'topPayingClients',
            'revenueTrend',
            'eventPerformance',
            'eventOccupancy',
            'eventDateRange',
            'topGuests',
            'repeatGuestRate',
            'topCompanies',
            'roomOccupancy',
            'mostBookedRooms',
            'leastBookedRooms',
            'roomRevenue',
            'startDate',
            'endDate',
            'search',
            'guestNames'
        ));
    }

    /**
     * Generate reservation report by event type
     */
    public function reservationsByEventType(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now()->endOfMonth();

        $reservationsByEvent = DB::table('reservations')
            ->join('events', 'reservations.event_id', '=', 'events.id')
            ->select('events.name', DB::raw('COUNT(reservations.id) as count'), DB::raw('SUM(reservations.total_amount) as total_amount'))
            ->whereBetween('reservations.reservation_date', [$startDate, $endDate])
            ->groupBy('events.name')
            ->orderBy('count', 'desc')
            ->get();

        $totalReservations = $reservationsByEvent->sum('count');
        $totalAmount = $reservationsByEvent->sum('total_amount');

        $chartData = [
            'labels' => $reservationsByEvent->pluck('name')->toArray(),
            'data' => $reservationsByEvent->pluck('count')->toArray(),
            'colors' => $this->generateChartColors(count($reservationsByEvent)),
        ];

        return view('admin.reports.reservations-by-event', compact(
            'reservationsByEvent',
            'startDate',
            'endDate',
            'totalReservations',
            'totalAmount',
            'chartData'
        ));
    }

    /**
     * Generate financial report
     */
    public function financialReport(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now()->endOfMonth();

        // Get payments data
        $payments = Payment::whereBetween('created_at', [$startDate, $endDate])
            ->with('reservation.event')
            ->get();

        // Group by payment method
        $paymentsByMethod = $payments->groupBy('payment_method')
            ->map(function ($items, $key) {
                return [
                    'method' => $key,
                    'count' => $items->count(),
                    'amount' => $items->sum('amount'),
                ];
            })->values();

        // Group by day
        $paymentsByDay = $payments->groupBy(function ($item) {
            return Carbon::parse($item->created_at)->format('Y-m-d');
        })
            ->map(function ($items, $key) {
                return [
                    'date' => $key,
                    'count' => $items->count(),
                    'amount' => $items->sum('amount'),
                ];
            })
            ->sortBy('date')
            ->values();

        // Calculate totals
        $totalPayments = $payments->count();
        $totalAmount = $payments->sum('amount');

        // Prepare chart data
        $chartData = [
            'labels' => $paymentsByDay->pluck('date')->toArray(),
            'data' => $paymentsByDay->pluck('amount')->toArray(),
        ];

        return view('admin.reports.financial', compact(
            'payments',
            'paymentsByMethod',
            'paymentsByDay',
            'startDate',
            'endDate',
            'totalPayments',
            'totalAmount',
            'chartData'
        ));
    }

    /**
     * Export reservations by event type to Excel
     */
    public function exportReservationsByEventTypeExcel(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now()->endOfMonth();

        $fileName = 'reservations_by_event_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.xlsx';

        return Excel::download(new EventsReportExport($startDate, $endDate), $fileName);
    }

    /**
     * Export reservations by event type to PDF
     */
    public function exportReservationsByEventTypePdf(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now()->endOfMonth();

        $reservationsByEvent = DB::table('reservations')
            ->join('events', 'reservations.event_id', '=', 'events.id')
            ->select('events.name', DB::raw('COUNT(reservations.id) as count'), DB::raw('SUM(reservations.total_amount) as total_amount'))
            ->whereBetween('reservations.reservation_date', [$startDate, $endDate])
            ->groupBy('events.name')
            ->orderBy('count', 'desc')
            ->get();

        $totalReservations = $reservationsByEvent->sum('count');
        $totalAmount = $reservationsByEvent->sum('total_amount');

        $pdf = PDF::loadView('admin.reports.pdf.reservations-by-event', compact(
            'reservationsByEvent',
            'startDate',
            'endDate',
            'totalReservations',
            'totalAmount'
        ));

        return $pdf->download('reservations_by_event_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.pdf');
    }

    /**
     * Export financial report to Excel
     */
    public function exportFinancialReportExcel(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now()->endOfMonth();

        $fileName = 'financial_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.xlsx';

        return Excel::download(new PaymentsExport($startDate, $endDate), $fileName);
    }

    /**
     * Export financial report to PDF
     */
    public function exportFinancialReportPdf(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now()->endOfMonth();

        // Get payments data
        $payments = Payment::whereBetween('created_at', [$startDate, $endDate])
            ->with('reservation.event')
            ->get();

        // Group by payment method
        $paymentsByMethod = $payments->groupBy('payment_method')
            ->map(function ($items, $key) {
                return [
                    'method' => $key,
                    'count' => $items->count(),
                    'amount' => $items->sum('amount'),
                ];
            })->values();

        // Calculate totals
        $totalPayments = $payments->count();
        $totalAmount = $payments->sum('amount');

        $pdf = PDF::loadView('admin.reports.pdf.financial', compact(
            'payments',
            'paymentsByMethod',
            'startDate',
            'endDate',
            'totalPayments',
            'totalAmount'
        ));

        return $pdf->download('financial_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.pdf');
    }

    /**
     * Export all reservations to Excel
     */
    public function exportReservationsExcel(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now()->endOfMonth();

        $fileName = 'reservations_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.xlsx';

        return Excel::download(new ReservationsExport($startDate, $endDate), $fileName);
    }

    /**
     * Generate random colors for chart
     */
    private function generateChartColors($count)
    {
        $colors = [];
        for ($i = 0; $i < $count; $i++) {
            $colors[] = 'rgba(' . rand(0, 255) . ',' . rand(0, 255) . ',' . rand(0, 255) . ',0.7)';
        }
        return $colors;
    }
}
