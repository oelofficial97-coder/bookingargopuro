<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
        $payments = Pembayaran::with(['booking.user', 'booking.jalur'])->when($request->search, fn ($q, $s) => $q->where(fn ($x) => $x->whereHas('booking', fn ($b) => $b->where('kode_booking', 'like', "%$s%"))->orWhereHas('booking.user', fn ($u) => $u->where('name', 'like', "%$s%"))))->when($request->status, fn ($q, $s) => $q->where('status_pembayaran', $s))->latest()->paginate(15)->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    public function show(Pembayaran $payment): View
    {
        $payment->load(['booking.user', 'booking.jalur', 'verifier']);

        return view('admin.payments.show', compact('payment'));
    }

    public function verify(Request $request, Pembayaran $payment): RedirectResponse
    {
        $this->paymentService->verify($payment, $request->user());

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function reject(Request $request, Pembayaran $payment): RedirectResponse
    {
        $data = $request->validate(['catatan' => ['required', 'string', 'max:1000']]);
        $this->paymentService->reject($payment, $request->user(), $data['catatan']);

        return back()->with('success','Pembayaran berhasil ditolak.');
    }
}
