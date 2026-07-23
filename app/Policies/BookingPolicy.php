<?php

namespace App\Policies;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isActive();
    }

    public function view(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || $booking->user_id === $user->id;
    }

    public function update(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || ($booking->user_id === $user->id && in_array($booking->status_booking, [BookingStatus::Draft, BookingStatus::Pending], true));
    }

    public function delete(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || ($booking->user_id === $user->id && $booking->status_booking === BookingStatus::Pending);
    }

    public function manageStatus(User $user, Booking $booking): bool
    {
        return $user->isAdmin();
    }
}
