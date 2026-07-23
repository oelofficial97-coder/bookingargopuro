<?php

namespace App\Http\Requests;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $booking = Booking::find($this->input('booking_id'));

        return $booking && $booking->user_id === $this->user()?->id && $booking->booking_type === 'online' && $booking->status_booking === BookingStatus::Approved;
    }

    public function rules(): array
    {
        return [
            'booking_id' => ['required', 'integer', Rule::exists('bookings', 'id')],
            'metode_pembayaran' => ['required', Rule::in(['bank_transfer', 'qris', 'ewallet'])],
            'bukti_pembayaran' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }
}
