<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Tiket::class);
        $tickets = Tiket::query()->whereHas('booking', fn ($query) => $query->where('user_id', $request->user()->id))
            ->with(['booking.jalur'])->latest()->paginate(10);

        return view('user.tickets.index', compact('tickets'));
    }

    public function show(Tiket $ticket): View
    {
        $this->authorize('view', $ticket);
        $ticket->load(['booking.user', 'booking.jalur', 'booking.anggota', 'booking.pembayaran']);

        return view('user.tickets.show', compact('ticket'));
    }

    public function downloadPdf(Tiket $ticket): StreamedResponse
    {
        $this->authorize('view', $ticket);
        abort_unless($ticket->pdf_path && Storage::disk('public')->exists($ticket->pdf_path), 404);

        return Storage::disk('public')->download($ticket->pdf_path, $ticket->nomor_tiket.'.pdf', ['Content-Type' => 'application/pdf']);
    }
}
