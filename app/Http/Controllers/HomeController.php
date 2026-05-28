<?php

namespace App\Http\Controllers;

use App\Models\Iphone;

class HomeController extends Controller
{
    public function index()
    {
        $iphones = Iphone::latest()->take(8)->get();

        $featuredOrder = [
            'iPhone 17 Pro',
            'iPhone 16 Pro',
            'iPhone 16',
            'iPhone 15 Pro Max',
            'iPhone 15',
            'iPhone 14 Pro',
            'iPhone 14',
            'iPhone 13',
            'iPhone XR',
        ];

        $featuredIphones = Iphone::query()
            ->whereIn('name', $featuredOrder)
            ->withCount(['bookings as reserved_count' => function ($query) {
                $query->whereIn('status', ['pending', 'approved', 'active']);
            }])
            ->get()
            ->sortBy(fn ($iphone) => array_search($iphone->name, $featuredOrder, true))
            ->filter(fn ($iphone) => $iphone->available_stock > 0)
            ->values();

        $heroImages = [
            'iPhone 17 Pro' => 'https://www.apple.com/v/iphone-17-pro/f/images/overview/contextual_compare/slides/design/design__d24teumvm5km_large.jpg',
            'iPhone 16 Pro' => 'https://www.apple.com/v/iphone/home/ce/images/overview/consider_modals/innovation/modal_second__d7b8ozpwiigm_large.jpg',
            'iPhone 16' => 'https://www.apple.com/newsroom/images/2024/09/apple-introduces-iphone-16-and-iphone-16-plus/article/Apple-iPhone-16-lineup-240909_big.jpg.large.jpg',
            'iPhone 15 Pro Max' => 'https://www.apple.com/newsroom/images/2023/09/apple-unveils-iphone-15-pro-and-iphone-15-pro-max/article/Apple-iPhone-15-Pro-lineup-camera-system-230912_big.jpg.large.jpg',
            'iPhone 15' => 'https://www.apple.com/newsroom/images/2023/09/apple-debuts-iphone-15-and-iphone-15-plus/article/Apple-iPhone-15-lineup-color-lineup-230912_big.jpg.large.jpg',
            'iPhone 14 Pro' => 'https://www.apple.com/newsroom/images/product/iphone/standard/Apple-iPhone-14-Pro-iPhone-14-Pro-Max-hero-220907_Full-Bleed-Image.jpg.large.jpg',
            'iPhone 14' => 'https://www.apple.com/newsroom/images/product/iphone/standard/Apple-iPhone-14-iPhone-14-Plus-2up-midnight-220907_inline.jpg.large.jpg',
            'iPhone 13' => 'https://www.apple.com/newsroom/images/product/iphone/geo/Apple_iphone13_hero_geo_09142021_inline.jpg.large.jpg',
            'iPhone XR' => 'https://www.apple.com/newsroom/images/product/iphone/standard/iPhone_XR_double-back-white_09122018_inline.jpg.large.jpg',
        ];

        $featuredIphones = $featuredIphones->map(function ($iphone) use ($heroImages) {
            $iphone->hero_image = $heroImages[$iphone->name] ?? $iphone->thumbnail_url;

            return $iphone;
        });

        return view('home', compact('iphones', 'featuredIphones'));
    }
}
