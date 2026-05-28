@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Product Management</h1>
        <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
            + Add New Product
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if ($iphones->isEmpty())
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-600 mb-4">No products yet. Create your first product!</p>
            <a href="{{ route('admin.products.create') }}" class="inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                Add Product
            </a>
        </div>
    @else
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Storage</th>
                        <th class="px-4 py-3 text-left">Price/Day</th>
                        <th class="px-4 py-3 text-left">Stock</th>
                        <th class="px-4 py-3 text-left">Condition</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($iphones as $product)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    @if($product->thumbnail)
                                        <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" class="w-10 h-10 rounded">
                                    @endif
                                    {{ $product->name }}
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ $product->storage }}</td>
                            <td class="px-4 py-3">Rp {{ number_format($product->price_day, 0) }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded">{{ $product->stock }}</span>
                            </td>
                            <td class="px-4 py-3"><span class="capitalize">{{ $product->condition }}</span></td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('admin.products.edit', ['product' => $product]) }}" class="text-blue-600 hover:underline mr-3">Edit</a>
                                <form action="{{ route('admin.products.destroy', ['product' => $product]) }}" method="POST" class="inline" onsubmit="return confirm('Delete this product? This action cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $iphones->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
