@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">User Dashboard</h1>
            <p class="text-gray-600 mt-2">Ringkasan booking dan aktivitas akun kamu.</p>
            <div class="mt-4 flex gap-3">
                <a href="/catalog" class="inline-block px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900">
                    Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-gray-600 text-sm font-bold mb-2">Active Bookings</h3>
                <p class="text-3xl font-bold text-blue-600">
                    {{ auth()->user()->bookings()->where('status', 'active')->count() }}
                </p>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-gray-600 text-sm font-bold mb-2">Pending Bookings</h3>
                <p class="text-3xl font-bold text-yellow-600">
                    {{ auth()->user()->bookings()->where('status', 'pending')->count() }}
                </p>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-gray-600 text-sm font-bold mb-2">Total Spent</h3>
                <p class="text-3xl font-bold text-green-600">Rp {{ number_format(auth()->user()->bookings()->where('payment_status', 'paid')->sum('total'), 0) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold">Recent Bookings</h2>
                    <a href="{{ route('booking.index') }}" class="text-sm text-blue-600 hover:underline">View all</a>
                </div>

                @php
                    $recentBookings = auth()->user()->bookings()->with('iphone')->latest()->take(5)->get();
                @endphp

                @if ($recentBookings->isEmpty())
                    <p class="text-gray-600 mb-4">No bookings yet.</p>
                    <a href="/catalog" class="inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Browse iPhones</a>
                @else
                    <div class="space-y-3">
                        @foreach ($recentBookings as $booking)
                            <div class="border-b pb-3 flex justify-between items-center">
                                <div>
                                    <p class="font-bold">{{ $booking->iphone->name }}</p>
                                    <p class="text-sm text-gray-600">
                                        {{ $booking->start_date->format('d M') }} - {{ $booking->end_date->format('d M Y') }}
                                    </p>
                                </div>
                                @if($booking->payment_status === 'paid')
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">Lunas</span>
                                @elseif(in_array($booking->status, ['approved', 'confirmed'], true))
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-sm">Bayar Sekarang</span>
                                @elseif($booking->status === 'active')
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-sm">Aktif</span>
                                @else
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-sm">{{ ucfirst($booking->status) }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
                <div class="space-y-2">
                    <a href="/catalog" class="block w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-center">
                        Browse Catalog
                    </a>
                    <a href="{{ route('booking.index') }}" class="block w-full px-4 py-2 border border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50 text-center">
                        View All Bookings
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-6 bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">Lokasi Kami</h2>
                <span class="text-sm text-gray-500">Diandra Kost</span>
            </div>

            <div class="overflow-hidden rounded-lg border border-gray-200">
                <iframe
                    src="https://www.google.com/maps?q=-6.749093,108.524249&z=18&output=embed"
                    width="100%"
                    height="360"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Lokasi RENI (Rental Iphone)">
                </iframe>
            </div>
        </div>
    </div>
</div>
@endsection
