<?php

namespace App\Http\Controllers\User;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Services\QuotaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = $request->user()->bookings();
        $activeBookings = (clone $query)->whereIn('status_booking', array_map(fn (BookingStatus $status) => $status->value, QuotaService::ACTIVE_STATUSES))->count();
        $latestBooking = (clone $query)->with('jalur')->latest()->first();
        $pendingPayments = Pembayaran::whereHas('booking', fn ($booking) => $booking->where('user_id', $request->user()->id))->where('status_pembayaran', 'pending')->count();
        $latestPayment = Pembayaran::whereHas('booking', fn ($booking) => $booking->where('user_id', $request->user()->id))->latest()->first();

        return view('dashboard', compact('activeBookings', 'latestBooking', 'pendingPayments', 'latestPayment'));
    }
}
