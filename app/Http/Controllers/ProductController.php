<?php

namespace App\Http\Controllers;

use App\Models\Iphone;

class ProductController extends Controller
{
    public function show($slug)
    {
        $iphone = Iphone::where('slug', $slug)
            ->withCount(['bookings as reserved_count' => function ($query) {
                $query->whereIn('status', ['pending', 'approved', 'active']);
            }])
            ->firstOrFail();

        return view('product-detail', compact('iphone'));
    }
}
