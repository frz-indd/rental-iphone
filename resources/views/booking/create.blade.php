@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Pesan {{ $iphone->name }}</h1>

        @if($iphone->available_stock < 1)
            <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <p class="text-yellow-800 font-semibold">
                    yahhh barang yang kamu cari sedang disewa semua nih... mau cari iPhone lain?
                </p>
                <a href="/catalog" class="inline-block mt-3 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Kembali ke Catalog
                </a>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                    <div class="bg-white rounded-lg shadow p-4">
                        @if($iphone->thumbnail)
                        <img src="{{ $iphone->thumbnail_url }}" alt="{{ $iphone->name }}" class="w-full rounded">
                        @endif
                    <h3 class="font-bold text-lg mt-4">{{ $iphone->name }}</h3>
                    <p class="text-gray-600">Storage: {{ $iphone->storage }}</p>
                    <p class="text-gray-600">Color: {{ $iphone->color }}</p>
                </div>
            </div>

            <div>
                <form action="{{ route('booking.store') }}" method="POST" class="bg-white rounded-lg shadow p-6">
                    @csrf

                    <input type="hidden" name="iphone_id" value="{{ $iphone->id }}">

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Start Date</label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}" required
                               min="{{ now()->format('Y-m-d') }}"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                        @error('start_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Tanggal Selesai</label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}" required
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                        @error('end_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nomor KTP</label>
                        <input type="text" name="ktp" value="{{ old('ktp') }}" required
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500"
                               placeholder="Masukkan nomor KTP Anda">
                        @error('ktp')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Catatan</label>
                        <textarea name="notes" rows="3"
                                  class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500"
                                  placeholder="Permintaan khusus atau kebutuhan tambahan...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="mb-6">
                        <p class="text-gray-600 mb-2"><strong>Harga per hari:</strong> Rp {{ number_format($iphone->price_day, 0) }}</p>
                        <p class="text-gray-600"><strong>Deposit keamanan:</strong> Rp {{ number_format($iphone->deposit, 0) }}</p>
                    </div>

                    @if($iphone->available_stock > 0)
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                            Lanjutkan ke Konfirmasi
                        </button>
                    @else
                        <button type="button" disabled class="w-full bg-gray-400 text-white font-bold py-2 px-4 rounded-lg transition cursor-not-allowed">
                            Stok Habis
                        </button>
                    @endif

                    <a href="/iphone/{{ $iphone->slug }}" class="block text-center mt-3 text-gray-600 hover:underline">
                        Kembali
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
