<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Pembayaran;
use App\Models\Tiket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    private const REVENUE_STATUSES = ['paid', 'ticket_generated', 'hiking', 'completed', 'checked_in', 'finished'];

    public function getStatistics(): array
    {
        $onlineRevenue = (int) Pembayaran::query()->where('status_pembayaran', 'verified')->sum('nominal');
        $offlineRevenue = (int) Booking::query()->where('booking_type', 'offline')->whereIn('status_booking', self::REVENUE_STATUSES)->sum('total_pembayaran');
        $monthStart = now()->startOfMonth();

        return [
            'users' => User::query()->where('role', 'USER')->count(),
            'bookings' => Booking::query()->count(),
            'bookings_today' => Booking::query()->whereDate('tanggal_booking', today())->count(),
            'pending' => Booking::query()->where('status_booking', 'pending')->count(),
            'approved' => Booking::query()->where('status_booking', 'approved')->count(),
            'active_hiking' => Tiket::query()->where('status_checkin', true)->where('status_checkout', false)->count(),
            'completed_hiking' => Tiket::query()->where('status_checkout', true)->count(),
            'revenue_online' => $onlineRevenue,
            'revenue_offline' => $offlineRevenue,
            'revenue_total' => $onlineRevenue + $offlineRevenue,
            'revenue_month' => (int) Pembayaran::query()->where('status_pembayaran', 'verified')->where('verified_at', '>=', $monthStart)->sum('nominal')
                + (int) Booking::query()->where('booking_type', 'offline')->whereIn('status_booking', self::REVENUE_STATUSES)->where('tanggal_booking', '>=', $monthStart->toDateString())->sum('total_pembayaran'),
        ];
    }

    public function getBookingChart(): array
    {
        $driver = DB::connection()->getDriverName();
        $month = $driver === 'sqlite' ? "strftime('%m', tanggal_booking)" : 'MONTH(tanggal_booking)';
        $rows = Booking::query()->whereYear('tanggal_booking', now()->year)->selectRaw("{$month} as month, COUNT(*) as total")->groupBy('month')->pluck('total', 'month');
        $statuses = ['pending', 'approved', 'paid', 'ticket_generated', 'hiking', 'completed', 'cancelled'];
        $counts = Booking::query()->whereIn('status_booking', $statuses)->selectRaw('status_booking, COUNT(*) as total')->groupBy('status_booking')->pluck('total', 'status_booking');

        return [
            'months' => collect(range(1, 12))->map(fn (int $value) => (int) ($rows[str_pad((string) $value, 2, '0', STR_PAD_LEFT)] ?? $rows[$value] ?? 0))->all(),
            'status_labels' => $statuses,
            'status_values' => collect($statuses)->map(fn (string $status) => (int) ($counts[$status] ?? 0))->all(),
        ];
    }

    public function getRevenueChart(): array
    {
        $statistics = $this->getStatistics();

        return [
            'labels' => ['Pembayaran Online', 'Booking Offline', 'Total'],
            'values' => [$statistics['revenue_online'], $statistics['revenue_offline'], $statistics['revenue_total']],
        ];
    }

    public function getActiveHiking(): Collection
    {
        return Tiket::query()->with(['booking.user', 'booking.jalur', 'booking.anggota'])
            ->where('status_checkin', true)->where('status_checkout', false)
            ->orderByDesc('checkin_at')->limit(10)->get();
    }

    public function getReport(array $filters): array
    {
        $bookings = $this->reportQuery($filters)->with(['user', 'jalur', 'pembayaran'])->orderByDesc('tanggal_naik')->get();
        $online = (int) $bookings->filter(fn (Booking $booking) => $booking->booking_type === 'online' && $booking->pembayaran?->status_pembayaran === 'verified')->sum(fn (Booking $booking) => $booking->pembayaran->nominal);
        $offline = (int) $bookings->filter(fn (Booking $booking) => $booking->booking_type === 'offline' && in_array($booking->status_booking->value, self::REVENUE_STATUSES, true))->sum('total_pembayaran');

        return [
            'bookings' => $bookings,
            'summary' => [
                'total_hiking' => $bookings->count(),
                'total_hikers' => (int) $bookings->sum('jumlah_pendaki'),
                'online_bookings' => $bookings->where('booking_type', 'online')->count(),
                'offline_bookings' => $bookings->where('booking_type', 'offline')->count(),
                'online_revenue' => $online,
                'offline_revenue' => $offline,
                'revenue_total' => $online + $offline,
            ],
            'period' => [
                'from' => $filters['from'] ?? null,
                'to' => $filters['to'] ?? null,
            ],
        ];
    }

    private function reportQuery(array $filters): Builder
    {
        return Booking::query()
            ->when($filters['from'] ?? null, fn (Builder $query, string $date) => $query->whereDate('tanggal_naik', '>=', Carbon::parse($date)->toDateString()))
            ->when($filters['to'] ?? null, fn (Builder $query, string $date) => $query->whereDate('tanggal_naik', '<=', Carbon::parse($date)->toDateString()))
            ->when($filters['jalur_id'] ?? null, fn (Builder $query, int $id) => $query->where('jalur_id', $id));
    }
}
