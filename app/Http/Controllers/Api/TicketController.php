<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tiket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Tiket::class);

        $tickets = Tiket::query()
            ->whereHas('booking', fn ($query) => $query->where('user_id', $request->user()->id))
            ->with('booking.jalur')
            ->latest()
            ->get()
            ->map(fn (Tiket $ticket) => $this->ticketData($ticket))
            ->values();

        return response()->json([
            'success' => true,
            'data' => $tickets,
        ]);
    }

    public function show(Tiket $ticket): JsonResponse
    {
        $this->authorize('view', $ticket);

        $ticket->load('booking.jalur');

        return response()->json([
            'success' => true,
            'data' => $this->ticketData($ticket),
        ]);
    }

    private function ticketData(Tiket $ticket): array
    {
        return [
            'id' => $ticket->id,
            'ticket_number' => $ticket->nomor_tiket,
            'booking_code' => $ticket->booking->kode_booking,
            'jalur_pendakian' => $ticket->booking->jalur?->nama_jalur,
            'tanggal_naik' => $ticket->booking->tanggal_naik?->toDateString(),
            'status_tiket' => $ticket->status_label,
            'status_checkin' => $ticket->status_checkin,
            'status_checkout' => $ticket->status_checkout,
            'qr_code' => $ticket->qr_code,
        ];
    }
}
