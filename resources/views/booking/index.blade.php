@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">My Bookings</h1>

    @if ($bookings->isEmpty())
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-600 mb-4">You haven't made any bookings yet.</p>
            <a href="/catalog" class="inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                Browse iPhones
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4">
            @foreach ($bookings as $booking)
                <div class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
                        <div>
                            <p class="text-gray-600 text-sm">iPhone</p>
                            <p class="font-bold">{{ $booking->iphone->name }}</p>
                        </div>

                        <div>
                            <p class="text-gray-600 text-sm">Dates</p>
                            <p class="font-bold">{{ $booking->start_date->format('d M') }} - {{ $booking->end_date->format('d M Y') }}</p>
                        </div>

                        <div>
                            <p class="text-gray-600 text-sm">Status</p>
                            <p>
                                @if($booking->status === 'approved' || $booking->status === 'confirmed')
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">Diterima</span>
                                @elseif($booking->status === 'pending')
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-sm">Menunggu Persetujuan</span>
                                @elseif($booking->status === 'rejected')
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-sm">Ditolak</span>
                                @elseif($booking->status === 'active')
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-sm">Aktif</span>
                                @elseif($booking->status === 'completed')
                                    <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded text-sm">Selesai</span>
                                @else
                                    <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded text-sm">{{ ucfirst($booking->status) }}</span>
                                @endif
                            </p>
                            <p class="mt-2">
                                @if($booking->payment_status === 'paid')
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">Lunas</span>
                                @elseif(in_array($booking->status, ['approved', 'confirmed', 'active'], true))
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-sm">Menunggu Pembayaran</span>
                                @else
                                    <span class="px-2 py-1 bg-orange-100 text-orange-800 rounded text-sm">{{ ucfirst($booking->payment_status) }}</span>
                                @endif
                            </p>

                            <div class="mt-2">
                                @if($booking->return_status === 'requested')
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-sm">Menunggu konfirmasi admin</span>
                                @elseif($booking->return_status === 'returned')
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">Sudah dikembalikan</span>
                                @elseif($booking->return_status === 'not_returned')
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-sm">Belum dikembalikan</span>
                                @endif
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-gray-600 text-sm">Total</p>
                            <p class="font-bold text-lg text-blue-600">Rp {{ number_format($booking->total, 0) }}</p>
                            <a href="{{ route('booking.show', $booking) }}" class="text-sm text-blue-600 hover:underline">
                                View Details →
                            </a>

                            @if($booking->is_returnable)
                                <form action="{{ route('booking.returnRequest', $booking) }}" method="POST" class="mt-3">
                                    @csrf
                                    <button type="submit" class="text-sm px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                        Kembalikan iPhone
                                    </button>
                                </form>
                            @elseif($booking->return_status === 'requested')
                                <span class="inline-block mt-3 px-3 py-2 bg-yellow-100 text-yellow-800 rounded-lg text-sm">
                                    Menunggu konfirmasi admin
                                </span>
                            @elseif($booking->return_status === 'returned')
                                <span class="inline-block mt-3 px-3 py-2 bg-green-100 text-green-800 rounded-lg text-sm">
                                    Sudah dikembalikan
                                </span>
                            @elseif($booking->return_status === 'not_returned')
                                <form action="{{ route('booking.returnRequest', $booking) }}" method="POST" class="mt-3">
                                    @csrf
                                    <button type="submit" class="text-sm px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                        Ajukan Kembali
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
@endsection
