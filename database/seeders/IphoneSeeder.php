<?php

namespace Database\Seeders;

use App\Models\Iphone;
use Illuminate\Database\Seeder;

class IphoneSeeder extends Seeder
{
    public function run(): void
    {
        Iphone::create([
            'name' => 'iPhone 15 Pro Max',
            'slug' => 'iphone-15-pro-max',
            'storage' => '256GB',
            'color' => 'Titanium',
            'condition' => 'like-new',
            'battery_health' => 100,
            'price_day' => 250000,
            'price_week' => 1500000,
            'price_month' => 4500000,
            'deposit' => 1000000,
            'stock' => 5,
            'thumbnail' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9',
            'description' => 'iPhone flagship terbaik dengan performa premium'
        ]);

        Iphone::create([
            'name' => 'iPhone 14 Pro',
            'slug' => 'iphone-14-pro',
            'storage' => '128GB',
            'color' => 'Deep Purple',
            'condition' => 'good',
            'battery_health' => 95,
            'price_day' => 200000,
            'price_week' => 1200000,
            'price_month' => 3500000,
            'deposit' => 800000,
            'stock' => 3,
            'thumbnail' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab',
            'description' => 'iPhone premium cocok untuk content creator'
        ]);

        Iphone::create([
            'name' => 'iPhone 13',
            'slug' => 'iphone-13',
            'storage' => '128GB',
            'color' => 'Blue',
            'condition' => 'good',
            'battery_health' => 90,
            'price_day' => 150000,
            'price_week' => 900000,
            'price_month' => 2500000,
            'deposit' => 600000,
            'stock' => 7,
            'thumbnail' => 'https://images.unsplash.com/photo-1605236453806-6ff36851218e',
            'description' => 'iPhone terbaik untuk harian dan gaming'
        ]);
    }
}
