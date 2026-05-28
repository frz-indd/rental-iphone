@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Booking Details</h1>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-gray-600"><strong>Booking ID:</strong></p>
                    <p class="text-lg font-mono">{{ $booking->id }}</p>
                </div>
                <div>
                    <p class="text-gray-600"><strong>Status:</strong></p>
                    <p class="text-lg">
                        @if($booking->status === 'approved' || $booking->status === 'confirmed')
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full">Diterima</span>
                        @elseif($booking->status === 'pending')
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full">Menunggu Persetujuan</span>
                        @elseif($booking->status === 'rejected')
                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full">Ditolak</span>
                        @elseif($booking->status === 'active')
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full">Active</span>
                        @else
                            <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full">{{ ucfirst($booking->status) }}</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-gray-600"><strong>iPhone:</strong></p>
                    <p class="text-lg">{{ $booking->iphone->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600"><strong>Payment Status:</strong></p>
                    <p class="text-lg">
                        @if($booking->payment_status === 'paid')
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full">Lunas</span>
                        @elseif(in_array($booking->status, ['approved', 'confirmed'], true) && in_array($booking->payment_status, ['pending', 'unpaid'], true))
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full">Menunggu Pembayaran</span>
                        @else
                            <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full">{{ ucfirst($booking->payment_status) }}</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-gray-600"><strong>Start Date:</strong></p>
                    <p class="text-lg">{{ $booking->start_date->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-600"><strong>End Date:</strong></p>
                    <p class="text-lg">{{ $booking->end_date->format('d M Y') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-gray-600"><strong>Duration:</strong></p>
                    <p class="text-lg">{{ $booking->start_date->diffInDays($booking->end_date) + 1 }} days</p>
                </div>
                <div>
                    <p class="text-gray-600"><strong>Total Price:</strong></p>
                    <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($booking->total, 0) }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="p-4 border rounded-lg bg-gray-50">
                    <p class="text-gray-600 text-sm">Biaya sewa</p>
                    <p class="text-xl font-bold text-gray-900">Rp {{ number_format($booking->rental_fee, 0) }}</p>
                </div>
                <div class="p-4 border rounded-lg bg-gray-50">
                    <p class="text-gray-600 text-sm">Deposit keamanan</p>
                    <p class="text-xl font-bold text-gray-900">Rp {{ number_format($booking->deposit_amount, 0) }}</p>
                </div>
                <div class="p-4 border rounded-lg bg-blue-50">
                    <p class="text-gray-600 text-sm">Total pembayaran awal</p>
                    <p class="text-xl font-bold text-blue-700">Rp {{ number_format($booking->grand_total, 0) }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-gray-600"><strong>Nomor KTP:</strong></p>
                    <p class="text-lg">{{ $booking->ktp }}</p>
                </div>
                <div>
                    <p class="text-gray-600"><strong>Tanggal Pesan:</strong></p>
                    <p class="text-lg">{{ $booking->created_at->format('d M Y H:i') }}</p>
                </div>
            </div>

            @if ($booking->notes)
                <div class="mb-6">
                    <p class="text-gray-600"><strong>Catatan:</strong></p>
                    <p>{{ $booking->notes }}</p>
                </div>
            @endif

            <div class="border-t pt-4">
                @if($booking->status === 'pending')
                    <p class="text-blue-700 font-semibold">Booking menunggu persetujuan admin.</p>
                @elseif($booking->status === 'approved' || $booking->status === 'confirmed')
                    @if($booking->payment_status === 'paid')
                        <p class="text-green-700 font-semibold">Pembayaran sudah lunas. Booking aktif dan siap diproses.</p>
                    @else
                        <p class="text-green-700 font-semibold">Booking disetujui. Lanjutkan pembayaran lokal untuk mengaktifkan booking.</p>
                    @endif
                @elseif($booking->status === 'rejected')
                    <p class="text-red-700 font-semibold">Booking ditolak oleh admin.</p>
                @elseif($booking->status === 'active')
                    <p class="text-green-700 font-semibold">Pembayaran sudah diterima. Booking sedang aktif.</p>
                @elseif($booking->status === 'completed')
                    <p class="text-gray-700 font-semibold">Booking selesai. iPhone sudah dikembalikan.</p>
                @endif
            </div>

            @if($booking->return_status === 'requested')
                <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-yellow-800 font-semibold">Permintaan pengembalian sedang menunggu konfirmasi admin.</p>
                </div>
            @elseif($booking->return_status === 'returned')
                <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <p class="text-green-800 font-semibold">iPhone sudah dikonfirmasi kembali oleh admin.</p>
                </div>
            @elseif($booking->return_status === 'not_returned')
                <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-red-800 font-semibold">Admin menandai iPhone belum diterima kembali.</p>
                </div>
            @endif

            @if(in_array($booking->status, ['approved', 'confirmed', 'active'], true) && in_array($booking->payment_status, ['pending', 'unpaid'], true))
                <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="font-semibold text-yellow-800 mb-2">Pembayaran lokal belum selesai.</p>
                    <p class="text-sm text-yellow-700 mb-4">Tagihan terdiri dari biaya sewa dan deposit keamanan. Deposit dikembalikan saat unit kembali dalam kondisi semula.</p>
                    <a href="{{ route('booking.payment', $booking) }}" class="inline-flex px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Lanjutkan Pembayaran
                    </a>
                </div>
            @endif

            @if($booking->is_returnable)
                <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <p class="font-semibold text-green-800 mb-2">Sudah selesai pakai?</p>
                    <p class="text-sm text-green-700 mb-4">Ajukan pengembalian iPhone ke admin. Setelah admin konfirmasi, booking akan selesai dan unit kembali tersedia.</p>
                    <form action="{{ route('booking.returnRequest', $booking) }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            Kembalikan iPhone
                        </button>
                    </form>
                </div>
            @elseif($booking->return_status === 'requested')
                <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="font-semibold text-yellow-800">Menunggu konfirmasi admin untuk pengembalian.</p>
                </div>
            @elseif($booking->return_status === 'returned')
                <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <p class="font-semibold text-green-800">iPhone sudah dikembalikan dan booking selesai.</p>
                </div>
            @endif
        </div>

        <a href="{{ route('booking.index') }}" class="text-blue-600 hover:underline">
            &larr; View All Bookings
        </a>
    </div>
</div>

@endsection
