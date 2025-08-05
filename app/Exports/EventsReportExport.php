<?php

namespace App\Exports;

use App\Models\Event;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EventsReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return DB::table('reservations')
            ->join('events', 'reservations.event_id', '=', 'events.id')
            ->select(
                'events.id',
                'events.name',
                DB::raw('COUNT(reservations.id) as count'),
                DB::raw('SUM(reservations.total_amount) as total_amount'),
                DB::raw('SUM(reservations.total_attendance) as total_attendance')
            )
            ->whereBetween('reservations.reservation_date', [$this->startDate, $this->endDate])
            ->groupBy('events.id', 'events.name')
            ->orderBy('count', 'desc')
            ->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Event ID',
            'Event Name',
            'Number of Reservations',
            'Total Revenue',
            'Total Attendance',
            'Average Revenue per Reservation',
            'Average Attendance per Reservation',
            'Report Period'
        ];
    }

    /**
     * @param mixed $row
     * @return array
     */
    public function map($row): array
    {
        $avgRevenue = $row->count > 0 ? $row->total_amount / $row->count : 0;
        $avgAttendance = $row->count > 0 ? $row->total_attendance / $row->count : 0;

        return [
            $row->id,
            $row->name,
            $row->count,
            number_format($row->total_amount, 2),
            $row->total_attendance,
            number_format($avgRevenue, 2),
            number_format($avgAttendance, 1),
            $this->startDate->format('Y-m-d') . ' to ' . $this->endDate->format('Y-m-d')
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text
            1 => ['font' => ['bold' => true]],
        ];
    }
}
