<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBookingStatusRequest;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private readonly BookingService $bookingService) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Booking::class);
        $bookings = Booking::query()->with(['user', 'jalur'])
            ->when($request->search, fn ($query, $search) => $query->where(function ($sub) use ($search) {
                $sub->where('kode_booking', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('jalur', fn ($jalur) => $jalur->where('nama_jalur', 'like', "%{$search}%"));
            }))
            ->when($request->status, fn ($query, $status) => $query->where('status_booking', $status))
            ->when($request->booking_type, fn ($query, $type) => $query->where('booking_type', $type))
            ->when($request->tanggal, fn ($query, $date) => $query->whereDate('tanggal_naik', $date))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);
        $booking->load(['user', 'jalur', 'anggota', 'statusHistories.changedBy']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(UpdateBookingStatusRequest $request, Booking $booking): RedirectResponse
    {
        $this->authorize('manageStatus', $booking);
        $status = BookingStatus::from($request->validated('status'));
        if ($booking->status_booking === $status) {
            return back()->with('error', 'Status booking tidak berubah.');
        }
        $this->bookingService->changeStatus($booking, $status, $request->user(), $request->validated('catatan'));

        return back()->with('success', 'Status booking berhasil diperbarui.');
    }

    public function destroy(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('manageStatus', $booking);
        if ($booking->status_booking !== BookingStatus::Cancelled) {
            $this->bookingService->cancel($booking, $request->user());
        }

        return to_route('admin.bookings.index')->with('success', 'Booking berhasil dibatalkan.');
    }
}
