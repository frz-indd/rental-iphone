<?php

namespace App\Http\Controllers;

use App\Exports\BookingsReportExport;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class AdminReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $bookings = Booking::with(['user', 'iphone'])->latest()->get();

        $summary = [
            'total_bookings' => $bookings->count(),
            'pending_bookings' => $bookings->where('status', 'pending')->count(),
            'approved_bookings' => $bookings->whereIn('status', ['approved', 'confirmed'])->count(),
            'rejected_bookings' => $bookings->where('status', 'rejected')->count(),
            'total_revenue' => $bookings->where('payment_status', 'paid')->sum('total'),
        ];

        return view('admin.reports.index', compact('bookings', 'summary'));
    }

    public function pdf()
    {
        $bookings = Booking::with(['user', 'iphone'])->latest()->get();

        $summary = [
            'total_bookings' => $bookings->count(),
            'pending_bookings' => $bookings->where('status', 'pending')->count(),
            'approved_bookings' => $bookings->whereIn('status', ['approved', 'confirmed'])->count(),
            'rejected_bookings' => $bookings->where('status', 'rejected')->count(),
            'total_revenue' => $bookings->where('payment_status', 'paid')->sum('total'),
        ];

        $pdf = Pdf::loadView('admin.reports.pdf', compact('bookings', 'summary'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('reni-bookings-report.pdf');
    }

    public function excel()
    {
        return Excel::download(new BookingsReportExport(), 'reni-bookings-report.xlsx');
    }
}
