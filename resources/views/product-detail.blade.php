@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">{{ $iphone->name }}</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-1">
                @if($iphone->thumbnail)
                    <img src="{{ $iphone->thumbnail_url }}" alt="{{ $iphone->name }}" class="w-full rounded-lg shadow-lg">
                @else
                    <div class="w-full bg-gray-300 rounded-lg h-64 flex items-center justify-center">No image</div>
                @endif
            </div>
            
            <div class="md:col-span-2">
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <div class="mb-4">
                        <p class="text-gray-600"><strong>Storage:</strong> {{ $iphone->storage }}</p>
                        <p class="text-gray-600"><strong>Color:</strong> {{ $iphone->color }}</p>
                        <p class="text-gray-600"><strong>Condition:</strong> <span class="capitalize">{{ $iphone->condition }}</span></p>
                        <p class="text-gray-600"><strong>Battery Health:</strong> {{ $iphone->battery_health }}%</p>
                        <p class="text-gray-600"><strong>Stock:</strong> {{ $iphone->available_stock }} available</p>
                    </div>

                    @if($iphone->available_stock < 1)
                        <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <p class="text-yellow-800 font-semibold">
                                yahhh barang yang kamu cari sedang disewa semua nih... mau cari iPhone lain?
                            </p>
                        </div>
                    @endif

                    <div class="mb-6">
                        <h3 class="text-xl font-bold mb-2">Pricing</h3>
                        <p class="text-gray-600">Per Day: <span class="text-lg font-bold">Rp {{ number_format($iphone->price_day, 0) }}</span></p>
                        <p class="text-gray-600">Per Week: <span class="text-lg font-bold">Rp {{ number_format($iphone->price_week, 0) }}</span></p>
                        <p class="text-gray-600">Per Month: <span class="text-lg font-bold">Rp {{ number_format($iphone->price_month, 0) }}</span></p>
                        <p class="text-red-600 mt-2"><strong>Security Deposit:</strong> Rp {{ number_format($iphone->deposit, 0) }}</p>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-bold mb-2">Description</h3>
                        <p class="text-gray-700">{{ $iphone->description }}</p>
                    </div>

                    @auth
                        @if($iphone->available_stock > 0)
                            <form action="{{ route('booking.create', $iphone) }}" method="GET" class="space-y-4">
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition">
                                    Book Now
                                </button>
                            </form>
                        @else
                            <a href="/catalog" class="block w-full bg-gray-400 text-white font-bold py-3 px-4 rounded-lg text-center transition">
                                Cari iPhone Lain
                            </a>
                        @endif
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <p class="text-yellow-800">Please <a href="{{ route('login') }}" class="font-bold underline">log in</a> or <a href="{{ route('register') }}" class="font-bold underline">register</a> to book this iPhone.</p>
                        </div>
                    @endauth
                </div>
            </div>
        </div>

        <div class="mt-6">
            <a href="/catalog" class="text-blue-600 hover:underline">← Back to Catalog</a>
        </div>
    </div>
</div>

@endsection
