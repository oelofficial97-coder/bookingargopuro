<?php

namespace App\Policies;

use App\Models\Tiket;
use App\Models\User;

class TiketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive() || $user->isAdmin();
    }

    public function view(User $user, Tiket $tiket): bool
    {
        return $user->isAdmin() || $tiket->booking()->where('user_id', $user->id)->exists();
    }

    public function generate(User $user): bool
    {
        return $user->isAdmin();
    }

    public function checkIn(User $user): bool
    {
        return $user->isAdmin();
    }

    public function checkOut(User $user): bool
    {
        return $user->isAdmin();
    }
}
