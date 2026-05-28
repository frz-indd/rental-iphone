@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-8">

    <div class="mb-8">
        <h1 class="text-3xl font-bold mb-4">Browse Our Collection</h1>
        
        <form method="GET" class="flex gap-2">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search for iPhone model..."
                   class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                Search
            </button>
        </form>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 bg-yellow-100 border border-yellow-300 text-yellow-800 rounded">
            {{ session('error') }}
        </div>
    @endif

    @if($iphones->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-600 mb-4">No iPhones found matching your search.</p>
            <a href="/catalog" class="inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                View All Products
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($iphones as $iphone)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                    <div class="relative bg-gray-200 h-48 overflow-hidden">
                        @if($iphone->thumbnail)
                            <img src="{{ $iphone->thumbnail_url }}"
                                 alt="{{ $iphone->name }}"
                                 class="w-full h-full object-cover hover:scale-110 transition">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                No Image
                            </div>
                        @endif
                    </div>

                    <div class="p-4">
                        <h3 class="font-bold text-lg mb-2">{{ $iphone->name }}</h3>

                        <p class="text-sm text-gray-600 mb-2">
                            <span class="inline-block mr-3">{{ $iphone->storage }}</span>
                            <span class="inline-block">{{ $iphone->color }}</span>
                        </p>

                        <p class="text-sm text-gray-600 mb-3">
                            <span class="px-2 py-1 bg-gray-100 rounded">{{ ucfirst($iphone->condition) }}</span>
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded ml-2">{{ $iphone->battery_health }}% Battery</span>
                            @if($iphone->available_stock < 1)
                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded ml-2">Habis</span>
                            @endif
                        </p>

                        <div class="mb-4">
                            <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($iphone->price_day, 0) }}<span class="text-sm text-gray-600">/day</span></p>
                            <p class="text-xs text-gray-500">Weekly: Rp {{ number_format($iphone->price_week, 0) }}</p>
                        </div>

                        @if($iphone->stock > 0)
                            <a href="/iphone/{{ $iphone->slug }}"
                               class="block w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-center transition font-bold">
                                View Details
                            </a>
                        @else
                            <a href="/iphone/{{ $iphone->slug }}"
                               class="block w-full px-4 py-2 bg-gray-400 text-white rounded-lg text-center transition font-bold">
                                Lihat Detail
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $iphones->links() }}
        </div>
    @endif

</div>

@endsection
