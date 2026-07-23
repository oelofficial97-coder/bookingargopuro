<?php

namespace App\Http\Controllers\User;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Booking;
use App\Models\Pembayaran;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService) {}

    public function index(Request $request): View
    {
        $payments = Pembayaran::whereHas('booking', fn ($q) => $q->where('user_id', $request->user()->id))->with('booking.jalur')->latest()->paginate(10);
        $payableBookings = $request->user()->bookings()->where('booking_type', 'online')->where('status_booking', BookingStatus::Approved->value)->whereDoesntHave('pembayaran', fn ($q) => $q->whereIn('status_pembayaran', ['pending', 'verified']))->with('jalur')->latest()->get();

        return view('user.payment.index', compact('payments', 'payableBookings'));
    }

    public function create(Request $request): View
    {
        $booking = $request->user()->bookings()->where('booking_type', 'online')->where('status_booking', BookingStatus::Approved->value)->with(['jalur', 'pembayaran'])->findOrFail($request->integer('booking'));
        abort_if($booking->pembayaran && $booking->pembayaran->status_pembayaran !== 'rejected', 422, 'Pembayaran sudah dikirim.');

        return view('user.payment.create', compact('booking'));
    }

    public function store(StorePaymentRequest $request): RedirectResponse
    {
        $booking = Booking::findOrFail($request->validated('booking_id'));
        $payment = $this->paymentService->create($booking, $request->validated('metode_pembayaran'), $request->file('bukti_pembayaran'));

        return to_route('user.payment.show', $payment)->with('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi.');
    }

    public function show(Request $request, Pembayaran $payment): View
    {
        abort_unless($payment->booking()->where('user_id', $request->user()->id)->exists(), 403);
        $payment->load(['booking.jalur', 'verifier']);

        return view('user.payment.show',compact('payment'));
    }
}
