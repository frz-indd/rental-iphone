<?php

namespace App\Http\Controllers;

use App\Models\Iphone;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $iphones = Iphone::latest()->paginate(5);
        
        return view('admin.products.index', compact('iphones'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->merge($this->normalizeMoneyFields($request));

        $request->validate([
            'name' => 'required|string|max:255',
            'storage' => 'required|string',
            'color' => 'required|string',
            'condition' => 'required|in:new,like-new,good,fair',
            'battery_health' => 'required|integer|min:1|max:100',
            'price_day' => 'required|numeric|min:0',
            'price_week' => 'required|numeric|min:0',
            'price_month' => 'required|numeric|min:0',
            'deposit' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:1',
            'description' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('thumbnail');
        $data['slug'] = Str::slug($request->name . '-' . $request->storage);

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('iphones', 'public');
            $data['thumbnail'] = $path;
        }

        Iphone::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product added successfully!');
    }

    public function edit(Iphone $product)
    {
        return view('admin.products.edit', ['product' => $product]);
    }

    public function update(Request $request, Iphone $product)
    {
        $request->merge($this->normalizeMoneyFields($request));

        $request->validate([
            'name' => 'required|string|max:255',
            'storage' => 'required|string',
            'color' => 'required|string',
            'condition' => 'required|in:new,like-new,good,fair',
            'battery_health' => 'required|integer|min:1|max:100',
            'price_day' => 'required|numeric|min:0',
            'price_week' => 'required|numeric|min:0',
            'price_month' => 'required|numeric|min:0',
            'deposit' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:1',
            'description' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('thumbnail');
        $data['slug'] = Str::slug($request->name . '-' . $request->storage);

        if ($request->hasFile('thumbnail')) {
            if ($product->thumbnail) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($product->thumbnail);
            }
            $path = $request->file('thumbnail')->store('iphones', 'public');
            $data['thumbnail'] = $path;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy(Iphone $product)
    {
        if ($product->thumbnail) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($product->thumbnail);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }

    public function deleteConfirm(Iphone $product)
    {
        return view('admin.products.delete-confirm', ['product' => $product]);
    }

    private function normalizeMoneyFields(Request $request): array
    {
        $fields = ['price_day', 'price_week', 'price_month', 'deposit'];
        $normalized = [];

        foreach ($fields as $field) {
            $value = $request->input($field);

            if ($value === null || $value === '') {
                continue;
            }

            $normalized[$field] = preg_replace('/[^\d]/', '', (string) $value);
        }

        return $normalized;
    }
}
