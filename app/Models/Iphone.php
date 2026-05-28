<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Iphone extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'storage',
        'color',
        'condition',
        'battery_health',
        'price_day',
        'price_week',
        'price_month',
        'deposit',
        'stock',
        'thumbnail',
        'description'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getReservedCountAttribute(): int
    {
        if (array_key_exists('reserved_count', $this->attributes)) {
            return (int) $this->attributes['reserved_count'];
        }

        return (int) $this->bookings()
            ->whereIn('status', ['pending', 'approved', 'active'])
            ->count();
    }

    public function getAvailableStockAttribute(): int
    {
        return max(0, (int) $this->stock - $this->reserved_count);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if (! $this->thumbnail) {
            return null;
        }

        if (preg_match('/^https?:\\/\\//i', $this->thumbnail)) {
            return $this->thumbnail;
        }

        return Storage::disk('public')->url($this->thumbnail);
    }
}
