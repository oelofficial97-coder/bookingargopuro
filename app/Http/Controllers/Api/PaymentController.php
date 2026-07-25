<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $service) {}

    public function show(Request $r, Booking $booking)
    {
        abort_unless($booking->user_id === $r->user()->id, 403);

        return response()->json([
            "success" => true,
            "message" => "Pembayaran berhasil diambil",
            "data" => $booking->load("pembayaran")->pembayaran,
        ]);
    }

    public function upload(Request $r, Booking $booking)
    {
        abort_unless($booking->user_id === $r->user()->id, 403);

        $d = $r->validate([
            "metode_pembayaran" => "required|in:bank_transfer,qris,ewallet",
            "bukti_pembayaran" => "required|file|mimes:jpg,jpeg,png,pdf|max:5120",
        ], [
            "bukti_pembayaran.required" => "Bukti pembayaran wajib dipilih.",
            "bukti_pembayaran.file" => "Bukti pembayaran gagal dibaca sebagai file.",
            "bukti_pembayaran.mimes" => "Format bukti pembayaran harus JPG, PNG, atau PDF.",
            "bukti_pembayaran.max" => "Ukuran bukti pembayaran maksimal 5 MB.",
            "metode_pembayaran.required" => "Metode pembayaran wajib dipilih.",
            "metode_pembayaran.in" => "Metode pembayaran tidak valid.",
        ]);

        $p = $this->service->create($booking, $d["metode_pembayaran"], $r->file("bukti_pembayaran"));

        return response()->json([
            "success" => true,
            "message" => "Bukti pembayaran berhasil dikirim",
            "data" => $p,
        ], 201);
    }
}
