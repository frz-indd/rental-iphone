@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Booking Submitted</h1>

        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-gray-600"><strong>iPhone:</strong></p>
                    <p class="text-lg">{{ $booking->iphone->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600"><strong>Status:</strong></p>
                    <p class="text-lg"><span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full">Menunggu Persetujuan</span></p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-gray-600"><strong>Tanggal Mulai:</strong></p>
                    <p class="text-lg">{{ $booking->start_date->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-600"><strong>Tanggal Selesai:</strong></p>
                    <p class="text-lg">{{ $booking->end_date->format('d M Y') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-gray-600"><strong>Durasi:</strong></p>
                    <p class="text-lg">{{ $booking->start_date->diffInDays($booking->end_date) + 1 }} hari</p>
                </div>
                <div>
                    <p class="text-gray-600"><strong>Total Harga:</strong></p>
                    <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($booking->total, 0) }}</p>
                </div>
            </div>

            @if ($booking->notes)
                <div class="mb-6">
                    <p class="text-gray-600"><strong>Catatan:</strong></p>
                    <p>{{ $booking->notes }}</p>
                </div>
            @endif

            <div class="mb-4">
                <p class="text-gray-600"><strong>Nomor KTP:</strong></p>
                <p class="text-lg">{{ $booking->ktp }}</p>
            </div>

            <div class="border-t pt-4">
                <p class="text-blue-700 font-semibold">Booking kamu sudah dikirimkan. Tunggu konfirmasi admin, ya.</p>
            </div>
        </div>

        <a href="{{ route('booking.show', $booking) }}" class="text-blue-600 hover:underline">
            Lihat detail booking
        </a>
    </div>
</div>
@endsection
