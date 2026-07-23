<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Setting;
use App\Models\Tiket;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Picqer\Barcode\BarcodeGeneratorSVG;
use RuntimeException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Throwable;

class TicketService
{
    public function __construct(private readonly BookingService $bookingService) {}

    public function generate(Booking $booking, User $admin): Tiket
    {
        $writtenFiles = [];

        try {
            return DB::transaction(function () use ($booking, $admin, &$writtenFiles): Tiket {
                $booking = Booking::query()->with(['user', 'jalur', 'anggota', 'pembayaran'])->lockForUpdate()->findOrFail($booking->id);

                if ($booking->status_booking !== BookingStatus::Paid) {
                    throw ValidationException::withMessages(['ticket' => 'Tiket hanya dapat dibuat untuk booking berstatus paid.']);
                }

                if ($booking->tiket()->exists()) {
                    throw ValidationException::withMessages(['ticket' => 'Booking ini sudah memiliki tiket.']);
                }

                $number = $this->generateNumber();
                $basePath = 'tickets/'.$number;
                $ticket = $booking->tiket()->create([
                    'nomor_tiket' => $number,
                    'qr_code' => $basePath.'/qr.svg',
                    'barcode' => $basePath.'/barcode.svg',
                    'pdf_path' => $basePath.'/ticket.pdf',
                ]);

                $validationUrl = route('user.tickets.show', $ticket);
                $qrPayload = json_encode([
                    'ticket' => $number,
                    'booking' => $booking->kode_booking,
                    'validation_url' => $validationUrl,
                ], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
                $qrSvg = (string) QrCode::format('svg')->size(320)->margin(1)->errorCorrection('H')->generate($qrPayload);
                $barcodeSvg = (new BarcodeGeneratorSVG)->getBarcode($number, BarcodeGeneratorSVG::TYPE_CODE_128, 2, 70);

                $this->store($ticket->qr_code, $qrSvg, $writtenFiles);
                $this->store($ticket->barcode, $barcodeSvg, $writtenFiles);

                $ticket->setRelation('booking', $booking);
                $pdf = Pdf::loadView('pdf.ticket', $this->viewData($ticket, $qrSvg, $barcodeSvg))->setPaper('a4');
                $this->store($ticket->pdf_path, $pdf->output(), $writtenFiles);

                $this->bookingService->changeStatus($booking, BookingStatus::TicketGenerated, $admin, 'Tiket pendakian '.$number.' dibuat oleh admin.');

                return $ticket->fresh(['booking.user', 'booking.jalur', 'booking.anggota', 'booking.pembayaran']);
            }, 3);
        } catch (Throwable $exception) {
            foreach ($writtenFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }
    }

    private function generateNumber(): string
    {
        do {
            $number = 'ARG-TKT-'.now()->format('ymd').'-'.strtoupper(bin2hex(random_bytes(2)));
        } while (Tiket::query()->where('nomor_tiket', $number)->exists());

        return $number;
    }

    private function store(string $path, string $contents, array &$writtenFiles): void
    {
        if (! Storage::disk('public')->put($path, $contents)) {
            throw new RuntimeException('Gagal menyimpan berkas tiket: '.$path);
        }

        $writtenFiles[] = $path;
    }

    private function viewData(Tiket $ticket, string $qrSvg, string $barcodeSvg): array
    {
        $settings = Setting::query()->whereIn('key', ['logo', 'emergency_contact'])->pluck('value', 'key');
        $logoData = null;
        if ($settings->get('logo') && Storage::disk('public')->exists($settings->get('logo'))) {
            $mime = Storage::disk('public')->mimeType($settings->get('logo')) ?: 'image/png';
            $logoData = 'data:'.$mime.';base64,'.base64_encode(Storage::disk('public')->get($settings->get('logo')));
        }

        return [
            'ticket' => $ticket,
            'qrData' => 'data:image/svg+xml;base64,'.base64_encode($qrSvg),
            'barcodeData' => 'data:image/svg+xml;base64,'.base64_encode($barcodeSvg),
            'logoData' => $logoData,
            'emergencyContact' => $settings->get('emergency_contact', '-'),
        ];
    }
}
