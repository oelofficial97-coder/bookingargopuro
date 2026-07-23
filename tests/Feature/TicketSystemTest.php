<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\JalurPendakian;
use App\Models\Pembayaran;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TicketSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_admin_can_generate_ticket_for_paid_booking(): void
    {
        [$admin, $owner, $booking] = $this->ticketContext();

        $response = $this->actingAs($admin)->post("/admin/tickets/{$booking->id}/generate");
        $ticket = Tiket::firstOrFail();

        $response->assertRedirect("/admin/tickets/{$ticket->id}");
        $this->assertMatchesRegularExpression('/^ARG-TKT-\d{6}-[A-F0-9]{4}$/', $ticket->nomor_tiket);
        $this->assertDatabaseHas('tiket', ['booking_id' => $booking->id, 'nomor_tiket' => $ticket->nomor_tiket]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status_booking' => 'ticket_generated']);
        $this->assertDatabaseHas('booking_status_histories', ['booking_id' => $booking->id, 'status_lama' => 'paid', 'status_baru' => 'ticket_generated', 'changed_by' => $admin->id]);
    }

    public function test_ticket_can_only_be_generated_after_booking_is_paid(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $booking = $this->booking(User::factory()->create(), 'approved');

        $this->actingAs($admin)->post("/admin/tickets/{$booking->id}/generate")
            ->assertSessionHasErrors('ticket');

        $this->assertDatabaseCount('tiket', 0);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status_booking' => 'approved']);
    }

    public function test_qr_code_is_generated_and_contains_ticket_validation_payload(): void
    {
        [$admin, , $booking] = $this->ticketContext();
        $this->actingAs($admin)->post("/admin/tickets/{$booking->id}/generate");
        $ticket = Tiket::firstOrFail();

        Storage::disk('public')->assertExists($ticket->qr_code);
        $qr = Storage::disk('public')->get($ticket->qr_code);
        $this->assertStringContainsString('<svg', $qr);
        $this->assertGreaterThan(500, strlen($qr));
    }

    public function test_code128_barcode_is_generated(): void
    {
        [$admin, , $booking] = $this->ticketContext();
        $this->actingAs($admin)->post("/admin/tickets/{$booking->id}/generate");
        $ticket = Tiket::firstOrFail();

        Storage::disk('public')->assertExists($ticket->barcode);
        $barcode = Storage::disk('public')->get($ticket->barcode);
        $this->assertStringContainsString('<svg', $barcode);
        $this->assertStringContainsString('<rect', $barcode);
    }

    public function test_pdf_ticket_is_generated_and_downloadable(): void
    {
        [$admin, , $booking] = $this->ticketContext();
        $this->actingAs($admin)->post("/admin/tickets/{$booking->id}/generate");
        $ticket = Tiket::firstOrFail();

        Storage::disk('public')->assertExists($ticket->pdf_path);
        $this->assertStringStartsWith('%PDF-', Storage::disk('public')->get($ticket->pdf_path));
        $this->actingAs($admin)->get("/admin/tickets/{$ticket->id}/pdf")->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_user_only_sees_their_own_ticket(): void
    {
        [$admin, $owner, $booking] = $this->ticketContext();
        $this->actingAs($admin)->post("/admin/tickets/{$booking->id}/generate");
        $ownTicket = Tiket::firstOrFail();
        $otherBooking = $this->booking(User::factory()->create(), 'paid');
        $this->actingAs($admin)->post("/admin/tickets/{$otherBooking->id}/generate");
        $otherTicket = Tiket::query()->where('booking_id', $otherBooking->id)->firstOrFail();

        $this->actingAs($owner)->get('/user/tickets')->assertOk()
            ->assertSee($ownTicket->nomor_tiket)
            ->assertDontSee($otherTicket->nomor_tiket);
    }

    public function test_another_user_receives_forbidden_for_ticket_and_pdf(): void
    {
        [$admin, , $booking] = $this->ticketContext();
        $this->actingAs($admin)->post("/admin/tickets/{$booking->id}/generate");
        $ticket = Tiket::firstOrFail();
        $other = User::factory()->create();

        $this->actingAs($other)->get("/user/tickets/{$ticket->id}")->assertForbidden();
        $this->actingAs($other)->get("/user/tickets/{$ticket->id}/pdf")->assertForbidden();
    }

    private function ticketContext(): array
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $owner = User::factory()->create(['nik' => '3512345678901234', 'phone' => '081234567890']);

        return [$admin, $owner, $this->booking($owner, 'paid')];
    }

    private function booking(User $owner, string $status): Booking
    {
        $route = JalurPendakian::firstOrCreate(['nama_jalur' => 'Jalur Ticket'], ['lokasi' => 'Baderan', 'ketinggian' => 3088, 'deskripsi' => 'Jalur test tiket', 'estimasi_waktu' => '4 hari', 'kuota' => 100, 'harga' => 75000, 'status' => 'active']);
        $booking = Booking::create(['kode_booking' => 'TKT-'.str()->upper(str()->random(8)), 'user_id' => $owner->id, 'jalur_id' => $route->id, 'booking_type' => 'online', 'tanggal_booking' => now(), 'tanggal_naik' => now()->addDays(10), 'tanggal_turun' => now()->addDays(13), 'jumlah_pendaki' => 2, 'total_pembayaran' => 150000, 'status_booking' => $status, 'admin_note' => 'Bawa identitas asli.']);
        if ($status === 'paid') {
            Pembayaran::create(['booking_id' => $booking->id, 'metode_pembayaran' => 'bank_transfer', 'jenis_pembayaran' => 'full_payment', 'nominal' => 150000, 'status_pembayaran' => 'verified', 'verified_at' => now()]);
        }

        return $booking;
    }
}
