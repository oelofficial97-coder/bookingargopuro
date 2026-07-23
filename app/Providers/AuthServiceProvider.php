<?php

namespace App\Providers;

use App\Models\Berita;
use App\Models\Booking;
use App\Models\Denda;
use App\Models\Galeri;
use App\Models\JalurPendakian;
use App\Models\Kontak;
use App\Models\Pengumuman;
use App\Models\Syarat;
use App\Models\Tiket;
use App\Models\User;
use App\Policies\BookingPolicy;
use App\Policies\MasterDataPolicy;
use App\Policies\TiketPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Booking::class => BookingPolicy::class,
        User::class => UserPolicy::class,
        JalurPendakian::class => MasterDataPolicy::class,
        Berita::class => MasterDataPolicy::class,
        Galeri::class => MasterDataPolicy::class,
        Pengumuman::class => MasterDataPolicy::class,
        Syarat::class => MasterDataPolicy::class,
        Denda::class => MasterDataPolicy::class,
        Kontak::class => MasterDataPolicy::class,
        Tiket::class => TiketPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::define('manage-settings', fn (User $user) => $user->isAdmin());
    }
}
