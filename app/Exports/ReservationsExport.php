<?php

namespace App\Exports;

use App\Models\Reservation;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReservationsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
        return Reservation::with(['event', 'guest', 'room'])
            ->whereBetween('reservation_date', [$this->startDate, $this->endDate])
            ->orderBy('reservation_date', 'desc')
            ->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Reservation Date',
            'Guest Name',
            'Event Type',
            'Room',
            'Arrival Date',
            'Departure Date',
            'Total Attendance',
            'Company',
            'Total Amount',
            'Paid Amount',
            'Remaining Balance',
            'Status',
            'Created At'
        ];
    }

    /**
     * @param mixed $reservation
     * @return array
     */
    public function map($reservation): array
    {
        return [
            $reservation->id,
            Carbon::parse($reservation->reservation_date)->format('Y-m-d H:i'),
            $reservation->guest->name ?? 'N/A',
            $reservation->event->name ?? 'N/A',
            $reservation->room->name ?? 'N/A',
            Carbon::parse($reservation->arrival_date)->format('Y-m-d H:i'),
            $reservation->departure_date ? Carbon::parse($reservation->departure_date)->format('Y-m-d H:i') : 'N/A',
            $reservation->total_attendance,
            $reservation->company ?? 'N/A',
            number_format($reservation->total_amount, 2),
            number_format($reservation->paid_amount, 2),
            number_format($reservation->total_amount - $reservation->paid_amount, 2),
            ucfirst($reservation->status),
            Carbon::parse($reservation->created_at)->format('Y-m-d H:i')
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
