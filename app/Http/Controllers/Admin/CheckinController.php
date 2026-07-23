<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tiket;
use App\Services\HikingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckinController extends Controller
{
    public function __construct(private readonly HikingService $hikingService) {}

    public function index(): View
    {
        $this->authorize('viewAny', Tiket::class);

        return view('admin.checkin.index', ['ticket' => null]);
    }

    public function scan(Request $request): View|RedirectResponse
    {
        $this->authorize('viewAny', Tiket::class);
        $data = $request->validate(['code' => ['required', 'string', 'max:2000']]);
        $number = $this->ticketNumber($data['code']);
        $ticket = Tiket::query()->with(['booking.user', 'booking.jalur', 'booking.pembayaran'])->where('nomor_tiket', $number)->first();

        if (! $ticket) {
            return back()->withErrors(['code' => 'Tiket tidak ditemukan.'])->withInput();
        }

        return view('admin.checkin.index', compact('ticket'));
    }

    public function checkIn(Request $request, Tiket $ticket): RedirectResponse
    {
        $this->authorize('checkIn', Tiket::class);
        $this->hikingService->checkIn($ticket, $request->user());

        return to_route('admin.hiking.index')->with('success', 'Check-in pendaki berhasil.');
    }

    public function checkOut(Request $request, Tiket $ticket): RedirectResponse
    {
        $this->authorize('checkOut', Tiket::class);
        $this->hikingService->checkOut($ticket, $request->user());

        return to_route('admin.hiking.history')->with('success', 'Check-out berhasil. Pendakian telah selesai.');
    }

    public function active(): View
    {
        $this->authorize('viewAny', Tiket::class);
        $tickets = Tiket::query()->with(['booking.user', 'booking.jalur'])
            ->where('status_checkin', true)->where('status_checkout', false)
            ->orderByDesc('checkin_at')->paginate(15);

        return view('admin.hiking.index', compact('tickets'));
    }

    public function history(): View
    {
        $this->authorize('viewAny', Tiket::class);
        $tickets = Tiket::query()->with(['booking.user', 'booking.jalur'])
            ->where('status_checkout', true)->orderByDesc('checkout_at')->paginate(15);

        return view('admin.hiking.history', compact('tickets'));
    }

    private function ticketNumber(string $code): string
    {
        $code = trim($code);
        $payload = json_decode($code, true);

        return is_array($payload) && is_string($payload['ticket'] ?? null)
            ? trim($payload['ticket'])
            : $code;
    }
}
