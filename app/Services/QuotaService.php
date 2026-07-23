<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\JalurPendakian;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QuotaService
{
    public const ACTIVE_STATUSES = [
        BookingStatus::Pending,
        BookingStatus::Approved,
        BookingStatus::WaitingPayment,
        BookingStatus::WaitingVerification,
        BookingStatus::Paid,
        BookingStatus::TicketGenerated,
        BookingStatus::Hiking,
        BookingStatus::CheckedIn,
    ];

    public function checkAvailability(int $jalurId, string $tanggalNaik, int $jumlahPendaki, ?int $exceptBookingId = null): array
    {
        return DB::transaction(function () use ($jalurId, $tanggalNaik, $jumlahPendaki, $exceptBookingId) {
            $jalur = JalurPendakian::query()->lockForUpdate()->findOrFail($jalurId);
            $used = (int) Booking::query()
                ->where('jalur_id', $jalurId)
                ->whereDate('tanggal_naik', $tanggalNaik)
                ->whereIn('status_booking', array_map(fn (BookingStatus $status) => $status->value, self::ACTIVE_STATUSES))
                ->when($exceptBookingId, fn ($query) => $query->whereKeyNot($exceptBookingId))
                ->sum('jumlah_pendaki');
            $available = max(0, $jalur->kuota - $used);

            if ($jumlahPendaki > $available) {
                throw ValidationException::withMessages([
                    'jumlah_pendaki' => "Kuota tidak mencukupi. Tersedia {$available} dari total {$jalur->kuota} pendaki.",
                ]);
            }

            return ['quota' => (int) $jalur->kuota, 'used' => $used, 'available' => $available];
        }, 3);
    }
}
