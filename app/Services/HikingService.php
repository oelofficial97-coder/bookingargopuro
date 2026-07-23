<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HikingService
{
    public function __construct(private readonly BookingService $bookingService) {}

    public function checkIn(Tiket $ticket, User $actor): Tiket
    {
        return DB::transaction(function () use ($ticket, $actor): Tiket {
            $ticket = Tiket::query()->with(['booking.pembayaran'])->lockForUpdate()->findOrFail($ticket->id);
            $booking = $ticket->booking;

            if ($ticket->status_checkin) {
                throw ValidationException::withMessages(['ticket' => 'Tiket sudah digunakan untuk check-in.']);
            }
            if ($ticket->status_checkout) {
                throw ValidationException::withMessages(['ticket' => 'Tiket yang sudah check-out tidak dapat digunakan kembali.']);
            }
            if ($booking->status_booking !== BookingStatus::TicketGenerated) {
                throw ValidationException::withMessages(['ticket' => 'Status booking tidak valid untuk check-in.']);
            }
            $paymentComplete = $booking->booking_type === 'offline'
                || $booking->pembayaran?->status_pembayaran === 'verified';
            if (! $paymentComplete) {
                throw ValidationException::withMessages(['ticket' => 'Pembayaran booking belum selesai diverifikasi.']);
            }

            $ticket->update(['status_checkin' => true, 'checkin_at' => now()]);
            $this->bookingService->changeStatus($booking, BookingStatus::Hiking, $actor, 'Pendaki check-in di basecamp menggunakan tiket '.$ticket->nomor_tiket.'.');

            return $ticket->fresh(['booking.user', 'booking.jalur']);
        }, 3);
    }

    public function checkOut(Tiket $ticket, User $actor): Tiket
    {
        return DB::transaction(function () use ($ticket, $actor): Tiket {
            $ticket = Tiket::query()->with('booking')->lockForUpdate()->findOrFail($ticket->id);

            if (! $ticket->status_checkin) {
                throw ValidationException::withMessages(['ticket' => 'Check-out hanya dapat dilakukan setelah check-in.']);
            }
            if ($ticket->status_checkout) {
                throw ValidationException::withMessages(['ticket' => 'Tiket sudah digunakan untuk check-out.']);
            }
            if ($ticket->booking->status_booking !== BookingStatus::Hiking) {
                throw ValidationException::withMessages(['ticket' => 'Status booking tidak valid untuk check-out.']);
            }

            $ticket->update(['status_checkout' => true, 'checkout_at' => now()]);
            $this->bookingService->changeStatus($ticket->booking, BookingStatus::Completed, $actor, 'Pendaki check-out dan pendakian dinyatakan selesai.');

            return $ticket->fresh(['booking.user', 'booking.jalur']);
        }, 3);
    }
}
