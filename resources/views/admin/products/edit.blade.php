@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Edit Product</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', ['product' => $product]) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Product Name</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Storage</label>
                    <input type="text" name="storage" value="{{ old('storage', $product->storage) }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Color</label>
                    <input type="text" name="color" value="{{ old('color', $product->color) }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Condition</label>
                    <select name="condition" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="new" {{ old('condition', $product->condition) === 'new' ? 'selected' : '' }}>New</option>
                        <option value="like-new" {{ old('condition', $product->condition) === 'like-new' ? 'selected' : '' }}>Like New</option>
                        <option value="good" {{ old('condition', $product->condition) === 'good' ? 'selected' : '' }}>Good</option>
                        <option value="fair" {{ old('condition', $product->condition) === 'fair' ? 'selected' : '' }}>Fair</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Battery Health (%)</label>
                    <input type="number" name="battery_health" value="{{ old('battery_health', $product->battery_health) }}" min="1" max="100" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Price/Day (Rp)</label>
                    <input type="text" name="price_day" value="{{ old('price_day', number_format($product->price_day, 0, ',', '.')) }}" inputmode="numeric" placeholder="1.000.000" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Price/Week (Rp)</label>
                    <input type="text" name="price_week" value="{{ old('price_week', number_format($product->price_week, 0, ',', '.')) }}" inputmode="numeric" placeholder="1.500.000" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Price/Month (Rp)</label>
                    <input type="text" name="price_month" value="{{ old('price_month', number_format($product->price_month, 0, ',', '.')) }}" inputmode="numeric" placeholder="4.500.000" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Security Deposit (Rp)</label>
                    <input type="text" name="deposit" value="{{ old('deposit', number_format($product->deposit, 0, ',', '.')) }}" inputmode="numeric" placeholder="1.000.000" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Stock</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="1" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Product Image</label>
                @if($product->thumbnail)
                    <div class="mb-2">
                        <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" class="w-32 h-32 object-cover rounded">
                    </div>
                @endif
                <input type="file" name="thumbnail" accept="image/jpeg,image/png,.jpg,.jpeg,.png"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">
                <p class="text-gray-600 text-sm mt-1">Leave empty to keep current image</p>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Description</label>
                <textarea name="description" rows="4" required
                          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition">
                    Update Product
                </button>
                <a href="{{ route('admin.products.index') }}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
