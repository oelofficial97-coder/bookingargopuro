<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\JalurPendakian;
use App\Models\Syarat;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private readonly BookingService $bookingService) {}

    public function index(Request $request): View
    {
        $bookings = $request->user()->bookings()->with('jalur')->latest()->paginate(8);

        return view('user.booking.index', compact('bookings'));
    }

    public function create(): View
    {
        $jalur = JalurPendakian::where('status', 'active')->orderBy('nama_jalur')->get();
        $syarat = Syarat::where('is_active', true)->orderBy('urutan')->get();

        return view('user.booking.create', compact('jalur', 'syarat'));
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $booking = $this->bookingService->create($request->user(), $request->validated());

        return to_route('user.booking.show', $booking)->with('success', 'Booking berhasil dibuat dan menunggu persetujuan.');
    }

    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);
        $booking->load(['jalur', 'statusHistories.changedBy']);

        return view('user.booking.show', compact('booking'));
    }

    public function destroy(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('delete', $booking);
        $this->bookingService->cancel($booking, $request->user());

        return to_route('user.booking.index')->with('success', 'Booking berhasil dibatalkan.');
    }
}
