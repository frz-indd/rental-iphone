<?php

namespace App\Exports;

use App\Models\Booking;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BookingsReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function collection(): Collection
    {
        return Booking::with(['user', 'iphone'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Booking ID',
            'User',
            'Email',
            'iPhone',
            'Start Date',
            'End Date',
            'Total',
            'Status',
            'Payment',
            'KTP',
            'Notes',
        ];
    }

    public function map($booking): array
    {
        return [
            $booking->id,
            $booking->user?->name ?? '-',
            $booking->user?->email ?? '-',
            $booking->iphone?->name ?? '-',
            optional($booking->start_date)->format('d M Y'),
            optional($booking->end_date)->format('d M Y'),
            (float) $booking->total,
            strtoupper($booking->status),
            strtoupper($booking->payment_status),
            $booking->ktp,
            $booking->notes,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => 'FFFFFFFF'],
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['argb' => 'FF1D4ED8'],
                ],
            ],
        ];
    }
}
