<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\JalurPendakian;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BookingService
{
    public function __construct(private readonly QuotaService $quotaService, private readonly BookingPriceService $priceService) {}

    public function create(User $user, array $data): Booking
    {
        return DB::transaction(function () use ($user, $data) {
            $this->quotaService->checkAvailability((int) $data['jalur_id'], $data['tanggal_naik'], (int) $data['jumlah_pendaki']);
            $jalur = JalurPendakian::findOrFail($data['jalur_id']);
            $booking = Booking::create([
                ...Arr::only($data, ['jalur_id', 'tanggal_naik', 'tanggal_turun', 'jumlah_pendaki']),
                'kode_booking' => $this->generateCode(),
                'user_id' => $user->id,
                'booking_type' => 'online',
                'tanggal_booking' => now()->toDateString(),
                'total_pembayaran' => $this->priceService->calculate($jalur, (int) $data['jumlah_pendaki']),
                'status_booking' => BookingStatus::Pending,
            ]);
            $this->recordStatus($booking, null, BookingStatus::Pending, $user);

            return $booking;
        }, 3);
    }

    public function update(Booking $booking, array $data, User $actor): Booking
    {
        return DB::transaction(function () use ($booking, $data) {
            $this->quotaService->checkAvailability((int) ($data['jalur_id'] ?? $booking->jalur_id), $data['tanggal_naik'] ?? $booking->tanggal_naik->toDateString(), (int) ($data['jumlah_pendaki'] ?? $booking->jumlah_pendaki), $booking->id);
            $jalur = JalurPendakian::findOrFail($data['jalur_id'] ?? $booking->jalur_id);
            $booking->update([...Arr::only($data, ['jalur_id', 'tanggal_naik', 'tanggal_turun', 'jumlah_pendaki']), 'total_pembayaran' => $this->priceService->calculate($jalur, (int) ($data['jumlah_pendaki'] ?? $booking->jumlah_pendaki))]);

            return $booking->refresh();
        }, 3);
    }

    public function createOffline(User $admin, array $data): Booking
    {
        return DB::transaction(function () use ($admin, $data) {
            $this->quotaService->checkAvailability((int) $data['jalur_id'], $data['tanggal_naik'], (int) $data['jumlah_pendaki']);
            $jalur = JalurPendakian::findOrFail($data['jalur_id']);
            $leader = User::query()->where('nik', $data['ketua_nik'])
                ->when($data['ketua_email'] ?? null, fn ($query, $email) => $query->orWhere('email', $email))->first();
            if (! $leader) {
                $leader = User::create([
                    'name' => $data['ketua_nama'], 'nik' => $data['ketua_nik'], 'phone' => $data['ketua_nomor_hp'],
                    'email' => ($data['ketua_email'] ?? null) ?: 'offline.'.$data['ketua_nik'].'@argopuro.local',
                    'address' => $data['ketua_alamat'], 'birth_date' => $data['ketua_tanggal_lahir'],
                    'password' => Hash::make(Str::random(32)), 'role' => 'USER', 'status' => 'active', 'email_verified_at' => now(),
                ]);
            }
            $booking = Booking::create([
                'kode_booking' => $this->generateCode(), 'user_id' => $leader->id, 'jalur_id' => $data['jalur_id'],
                'booking_type' => 'offline', 'tanggal_booking' => now()->toDateString(), 'tanggal_naik' => $data['tanggal_naik'],
                'tanggal_turun' => $data['tanggal_turun'], 'jumlah_pendaki' => $data['jumlah_pendaki'],
                'total_pembayaran' => $this->priceService->calculate($jalur, (int) $data['jumlah_pendaki']),
                'status_booking' => BookingStatus::Paid,
            ]);
            $booking->anggota()->create([
                'nama' => $data['ketua_nama'], 'nik' => $data['ketua_nik'], 'tanggal_lahir' => $data['ketua_tanggal_lahir'],
                'jenis_kelamin' => $data['ketua_jenis_kelamin'], 'alamat' => $data['ketua_alamat'],
                'nomor_hp' => $data['ketua_nomor_hp'], 'kontak_darurat' => $data['ketua_kontak_darurat'],
            ]);
            foreach ($data['anggota'] ?? [] as $member) {
                $booking->anggota()->create($member);
            }
            $this->recordStatus($booking, null, BookingStatus::Paid, $admin, 'Booking offline dibuat oleh admin.');

            return $booking;
        }, 3);
    }

    public function cancel(Booking $booking, User $actor): Booking
    {
        return $this->changeStatus($booking, BookingStatus::Cancelled, $actor, 'Dibatalkan oleh pengguna.');
    }

    public function changeStatus(Booking $booking, BookingStatus $status, User $actor, ?string $note = null): Booking
    {
        return DB::transaction(function () use ($booking, $status, $actor, $note) {
            $oldStatus = $booking->status_booking;
            $booking->update(['status_booking' => $status]);
            $this->recordStatus($booking, $oldStatus, $status, $actor, $note);

            return $booking->refresh();
        }, 3);
    }

    private function recordStatus(Booking $booking, ?BookingStatus $old, BookingStatus $new, User $actor, ?string $note = null): void
    {
        $booking->statusHistories()->create(['status_lama' => $old?->value, 'status_baru' => $new->value, 'changed_by' => $actor->id, 'catatan' => $note]);
    }

    private function generateCode(): string
    {
        do {
            $code = 'ARG-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
        } while (Booking::where('kode_booking', $code)->exists());

        return $code;
    }
}
