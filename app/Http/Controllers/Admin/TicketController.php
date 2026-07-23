<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Tiket;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TicketController extends Controller
{
    public function __construct(private readonly TicketService $ticketService) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Tiket::class);
        $tickets = Tiket::query()->with(['booking.user', 'booking.jalur'])
            ->when($request->search, fn ($query, $search) => $query->where(fn ($inner) => $inner
                ->where('nomor_tiket', 'like', "%{$search}%")
                ->orWhereHas('booking', fn ($booking) => $booking->where('kode_booking', 'like', "%{$search}%"))
                ->orWhereHas('booking.user', fn ($user) => $user->where('name', 'like', "%{$search}%"))))
            ->latest()->paginate(15)->withQueryString();
        $eligibleBookings = Booking::query()->with(['user', 'jalur'])->where('status_booking', BookingStatus::Paid->value)->whereDoesntHave('tiket')->latest()->get();

        return view('admin.tickets.index', compact('tickets', 'eligibleBookings'));
    }

    public function show(Tiket $ticket): View
    {
        $this->authorize('view', $ticket);
        $ticket->load(['booking.user', 'booking.jalur', 'booking.anggota', 'booking.pembayaran']);

        return view('admin.tickets.show', compact('ticket'));
    }

    public function generate(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('generate', Tiket::class);
        $ticket = $this->ticketService->generate($booking, $request->user());

        return to_route('admin.tickets.show', $ticket)->with('success', 'Tiket berhasil dibuat.');
    }

    public function downloadPdf(Tiket $ticket): StreamedResponse
    {
        $this->authorize('view', $ticket);
        abort_unless($ticket->pdf_path && Storage::disk('public')->exists($ticket->pdf_path), 404);

        return Storage::disk('public')->download($ticket->pdf_path, $ticket->nomor_tiket.'.pdf', ['Content-Type' => 'application/pdf']);
    }
}
