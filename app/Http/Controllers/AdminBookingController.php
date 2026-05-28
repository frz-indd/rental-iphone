<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $bookings = Booking::with(['user', 'iphone'])->latest()->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'iphone']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Request $request, Booking $booking)
    {
        $booking->update([
            'status' => 'approved',
            'payment_status' => 'pending',
        ]);

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Booking approved successfully.');
    }

    public function reject(Request $request, Booking $booking)
    {
        $booking->update([
            'status' => 'rejected',
            'payment_status' => 'unpaid',
        ]);

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Booking rejected successfully.');
    }

    public function confirmReturn(Request $request, Booking $booking)
    {
        $booking->update([
            'status' => 'completed',
            'return_status' => 'returned',
            'returned_at' => now(),
        ]);

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Return confirmed. iPhone is now available again.');
    }

    public function markNotReturned(Request $request, Booking $booking)
    {
        $booking->update([
            'return_status' => 'not_returned',
        ]);

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Return has been marked as not received yet.');
    }
}
