<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Iphone;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(Iphone $iphone)
    {
        if ($iphone->available_stock < 1) {
            return redirect('/catalog')->with('error', 'yahhh barang yang kamu cari sedang disewa semua nih... mau cari iPhone lain?');
        }

        return view('booking.create', compact('iphone'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'iphone_id' => 'required|exists:iphones,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'ktp' => 'required|string|min:16|max:25',
            'notes' => 'nullable|string',
        ]);

        $iphone = Iphone::findOrFail($request->iphone_id);

        if ($iphone->available_stock < 1) {
            return redirect('/catalog')->with('error', 'yahhh barang yang kamu cari sedang disewa semua nih... mau cari iPhone lain?');
        }
        
        // Check stock availability
        $existingBookings = Booking::where('iphone_id', $iphone->id)
            ->whereIn('status', ['pending', 'approved', 'active'])
            ->where('start_date', '<=', $request->end_date)
            ->where('end_date', '>=', $request->start_date)
            ->count();

        if ($existingBookings >= $iphone->stock) {
            return back()->with('error', 'iPhone not available for the selected dates');
        }

        // Calculate rental days and price
        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate = \Carbon\Carbon::parse($request->end_date);
        $days = $startDate->diffInDays($endDate) + 1;

        // Calculate price based on duration
        $total = $this->calculatePrice($iphone, $days);

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'iphone_id' => $iphone->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total' => $total,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'ktp' => $request->ktp,
            'notes' => $request->notes,
        ]);

        return redirect()->route('booking.show', $booking)->with('success', 'Booking submitted. Wait for admin approval.');
    }

    public function confirm(Booking $booking)
    {
        $this->authorize('view', $booking);
        
        return view('booking.confirm', compact('booking'));
    }

    public function confirmAction(Request $request, Booking $booking)
    {
        $this->authorize('view', $booking);
        
        $request->validate([
            'action' => 'required|in:confirm,cancel',
        ]);

        if ($request->action === 'confirm') {
            $booking->update([
                'status' => 'confirmed',
                'payment_status' => 'pending',
            ]);

            return redirect()->route('booking.show', $booking)
                ->with('success', 'Booking confirmed! Please proceed with payment.');
        } elseif ($request->action === 'cancel') {
            $this->authorize('delete', $booking);

            $booking->delete();
            
            return redirect('/catalog')
                ->with('success', 'Booking cancelled.');
        }
    }

    public function show(Booking $booking)
    {
        $this->authorize('view', $booking);
        $booking->loadMissing('iphone');
        
        return view('booking.show', compact('booking'));
    }

    public function payment(Booking $booking)
    {
        $this->authorize('pay', $booking);
        $booking->loadMissing('iphone');

        return view('booking.payment', compact('booking'));
    }

    public function paymentConfirm(Request $request, Booking $booking)
    {
        $this->authorize('pay', $booking);

        $booking->update([
            'status' => 'active',
            'payment_status' => 'paid',
        ]);

        return redirect()->route('booking.show', $booking)
            ->with('success', 'Pembayaran lokal berhasil dicatat. Booking sekarang aktif.');
    }

    public function requestReturn(Request $request, Booking $booking)
    {
        $this->authorize('returnBooking', $booking);

        $booking->update([
            'return_status' => 'requested',
            'return_requested_at' => now(),
        ]);

        return redirect()->route('booking.show', $booking)
            ->with('success', 'Permintaan pengembalian sudah dikirim ke admin.');
    }

    public function index()
    {
        $bookings = auth()->user()->bookings()->with('iphone')->latest()->paginate(10);
        
        return view('booking.index', compact('bookings'));
    }

    private function calculatePrice($iphone, $days)
    {
        if ($days >= 30) {
            return $iphone->price_month * ceil($days / 30);
        } elseif ($days >= 7) {
            return $iphone->price_week * ceil($days / 7);
        } else {
            return $iphone->price_day * $days;
        }
    }
}
