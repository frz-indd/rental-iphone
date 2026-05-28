<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->id === $booking->user_id || $user->isAdmin();
    }

    public function update(User $user, Booking $booking): bool
    {
        return $user->id === $booking->user_id || $user->isAdmin();
    }

    public function delete(User $user, Booking $booking): bool
    {
        return $user->id === $booking->user_id && $booking->status === 'pending';
    }

    public function pay(User $user, Booking $booking): bool
    {
        return $user->id === $booking->user_id
            && in_array($booking->status, ['approved', 'confirmed', 'active'], true)
            && in_array($booking->payment_status, ['pending', 'unpaid'], true);
    }

    public function returnBooking(User $user, Booking $booking): bool
    {
        return $user->id === $booking->user_id
            && $booking->status === 'active'
            && $booking->payment_status === 'paid'
            && in_array($booking->return_status, ['none', 'not_returned'], true);
    }
}
