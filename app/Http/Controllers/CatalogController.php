<?php

namespace App\Http\Controllers;

use App\Models\Iphone;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Iphone::query()->withCount(['bookings as reserved_count' => function ($bookings) {
            $bookings->whereIn('status', ['pending', 'approved', 'active']);
        }]);

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $iphones = $query->paginate(12);

        return view('catalog', compact('iphones'));
    }
}
