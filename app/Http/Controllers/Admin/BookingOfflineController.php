<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreOfflineBookingRequest;
use App\Models\Booking;
use App\Models\JalurPendakian;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingOfflineController extends Controller
{
    public function __construct(private readonly BookingService $bookingService) {}

    public function index(Request $request): View
    {
        $bookings = Booking::query()->with(['user', 'jalur'])->where('booking_type', 'offline')
            ->when($request->search, fn ($query, $search) => $query->where(function ($sub) use ($search) {
                $sub->where('kode_booking', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('jalur', fn ($jalur) => $jalur->where('nama_jalur', 'like', "%{$search}%"));
            }))->latest()->paginate(10)->withQueryString();

        return view('admin.bookings.offline.index', compact('bookings'));
    }

    public function create(): View
    {
        $jalur = JalurPendakian::where('status', 'active')->orderBy('nama_jalur')->get();

        return view('admin.bookings.offline.create', compact('jalur'));
    }

    public function store(StoreOfflineBookingRequest $request): RedirectResponse
    {
        $booking = $this->bookingService->createOffline($request->user(), $request->validated());

        return to_route('admin.bookings.offline.show', $booking)->with('success', 'Booking offline berhasil dibuat.');
    }

    public function show(Booking $booking): View
    {
        abort_unless($booking->booking_type === 'offline', 404);
        $this->authorize('view', $booking);
        $booking->load(['user', 'jalur', 'anggota', 'statusHistories.changedBy']);

        return view('admin.bookings.offline.show', compact('booking'));
    }

    public function destroy(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->booking_type === 'offline', 404);
        $this->authorize('delete', $booking);
        $this->bookingService->cancel($booking, $request->user());

        return to_route('admin.bookings.offline.index')->with('success', 'Booking offline berhasil dibatalkan.');
    }
}
