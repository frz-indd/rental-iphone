@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-xl mx-auto bg-white rounded-lg shadow p-6">
        <h1 class="text-3xl font-bold mb-4">Delete Product</h1>

        <p class="text-gray-700 mb-2">You are about to delete:</p>
        <div class="mb-6">
            <p class="font-semibold">{{ $product->name }}</p>
            <p class="text-sm text-gray-600">{{ $product->storage }} | {{ $product->color }}</p>
        </div>

        <p class="text-red-600 mb-6">This action cannot be undone.</p>

        <form action="{{ route('admin.products.destroy', ['product' => $product]) }}" method="POST" class="flex gap-3">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg">
                Delete
            </button>
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                Cancel
            </a>
        </form>
    </div>
</div>
@endsection
