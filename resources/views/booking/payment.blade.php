@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold mb-2">Pembayaran Lokal</h1>
        <p class="text-gray-600 mb-6">Halaman ini hanya untuk simulasi pembayaran di localhost. Tidak terhubung ke payment gateway eksternal.</p>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
                <div class="mb-6">
                    <h2 class="text-xl font-bold mb-2">Ringkasan Booking</h2>
                    <p class="text-gray-600">Booking ID: <span class="font-mono">{{ $booking->id }}</span></p>
                    <p class="text-gray-600">iPhone: <span class="font-medium">{{ $booking->iphone->name }}</span></p>
                    <p class="text-gray-600">Periode: <span class="font-medium">{{ $booking->start_date->format('d M Y') }} - {{ $booking->end_date->format('d M Y') }}</span></p>
                    <p class="text-gray-600">Status: <span class="font-medium">{{ ucfirst($booking->status) }}</span></p>
                </div>

                <form action="{{ route('booking.paymentConfirm', $booking) }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="border rounded-lg p-4 bg-gray-50 space-y-3">
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-600">Biaya sewa</p>
                            <p class="font-semibold text-gray-900">Rp {{ number_format($booking->rental_fee, 0) }}</p>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-600">Deposit keamanan</p>
                            <p class="font-semibold text-gray-900">Rp {{ number_format($booking->deposit_amount, 0) }}</p>
                        </div>
                        <div class="border-t pt-3 flex items-center justify-between">
                            <p class="text-base font-bold text-gray-800">Total pembayaran awal</p>
                            <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($booking->grand_total, 0) }}</p>
                        </div>
                    </div>

                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <h3 class="font-bold text-blue-800 mb-2">Catatan transaksi</h3>
                        <p class="text-blue-700 text-sm leading-6">
                            Biaya sewa adalah tagihan penggunaan unit selama periode booking.
                            Deposit keamanan akan dikembalikan saat barang dikembalikan dalam kondisi semula sesuai pengecekan admin.
                        </p>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="px-5 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
                            Saya Sudah Bayar
                        </button>
                        <a href="{{ route('booking.show', $booking) }}" class="px-5 py-3 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 font-semibold">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
