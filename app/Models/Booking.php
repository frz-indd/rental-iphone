<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'iphone_id',
        'start_date',
        'end_date',
        'total',
        'status',
        'payment_status',
        'return_status',
        'return_requested_at',
        'returned_at',
        'ktp',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'return_requested_at' => 'datetime',
        'returned_at' => 'datetime',
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function iphone()
    {
        return $this->belongsTo(Iphone::class);
    }

    public function getRentalFeeAttribute(): float
    {
        return (float) $this->total;
    }

    public function getDepositAmountAttribute(): float
    {
        return (float) optional($this->iphone)->deposit;
    }

    public function getGrandTotalAttribute(): float
    {
        return $this->rental_fee + $this->deposit_amount;
    }

    public function getIsReturnableAttribute(): bool
    {
        return $this->status === 'active'
            && $this->payment_status === 'paid'
            && in_array($this->return_status, ['none', 'not_returned'], true);
    }
}
