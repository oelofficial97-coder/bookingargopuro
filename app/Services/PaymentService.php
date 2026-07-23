<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function __construct(private readonly BookingService $bookingService) {}

    public function create(Booking $booking, string $method, UploadedFile $proof): Pembayaran
    {
        $oldPath = null;
        $newPath = null;
        $completed = false;

        try {
            $payment = DB::transaction(function () use ($booking, $method, $proof, &$oldPath, &$newPath) {
                $booking = Booking::query()->lockForUpdate()->findOrFail($booking->id);
                if ($booking->booking_type !== 'online' || $booking->status_booking !== BookingStatus::Approved) {
                    throw ValidationException::withMessages(['booking_id' => 'Hanya booking online berstatus approved yang dapat dibayar.']);
                }
                $payment = Pembayaran::query()->where('booking_id', $booking->id)->lockForUpdate()->first();
                if ($payment && $payment->status_pembayaran !== 'rejected') {
                    throw ValidationException::withMessages(['booking_id' => 'Pembayaran untuk booking ini sudah dikirim.']);
                }
                $newPath = $this->upload($proof);
                $oldPath = $payment?->bukti_pembayaran;
                $values = ['metode_pembayaran' => $method, 'jenis_pembayaran' => 'full_payment', 'bukti_pembayaran' => $newPath, 'nominal' => $booking->total_pembayaran, 'status_pembayaran' => 'pending', 'admin_note' => null, 'verified_by' => null, 'verified_at' => null];
                if ($payment) {
                    $payment->update($values);
                } else {
                    $payment = $booking->pembayaran()->create($values);
                }

                return $payment->refresh();
            }, 3);
            $completed = true;

            return $payment;
        } catch (\Throwable $exception) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }
            throw $exception;
        } finally {
            if ($completed && $oldPath && $newPath) {
                Storage::disk('public')->delete($oldPath);
            }
        }
    }

    public function upload(UploadedFile $proof): string
    {
        return $proof->store('payments', 'public');
    }

    public function verify(Pembayaran $payment, User $admin): Pembayaran
    {
        return DB::transaction(function () use ($payment, $admin) {
            $payment = Pembayaran::query()->with('booking')->lockForUpdate()->findOrFail($payment->id);
            if ($payment->status_pembayaran !== 'pending') {
                throw ValidationException::withMessages(['payment' => 'Hanya pembayaran pending yang dapat diverifikasi.']);
            }
            $payment->update(['status_pembayaran' => 'verified', 'admin_note' => null, 'verified_by' => $admin->id, 'verified_at' => now()]);
            $this->bookingService->changeStatus($payment->booking, BookingStatus::Paid, $admin, 'Pembayaran diverifikasi oleh admin.');

            return $payment->refresh();
        }, 3);
    }

    public function reject(Pembayaran $payment, User $admin, string $note): Pembayaran
    {
        return DB::transaction(function () use ($payment, $admin, $note) {
            $payment = Pembayaran::query()->lockForUpdate()->findOrFail($payment->id);
            if ($payment->status_pembayaran !== 'pending') {
                throw ValidationException::withMessages(['payment' => 'Hanya pembayaran pending yang dapat ditolak.']);
            }
            $payment->update(['status_pembayaran' => 'rejected', 'admin_note' => $note, 'verified_by' => $admin->id, 'verified_at' => now()]);

            return $payment->refresh();
        }, 3);
    }
}
