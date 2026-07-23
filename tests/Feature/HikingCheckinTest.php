<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\JalurPendakian;
use App\Models\Pembayaran;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HikingCheckinTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_ticket_number_can_be_found(): void
    {
        [$admin, , , $ticket] = $this->context();
        $this->actingAs($admin)->post('/admin/checkin/search', ['code' => $ticket->nomor_tiket])
            ->assertOk()->assertSee($ticket->nomor_tiket)->assertSee('Tiket Ditemukan');
    }

    public function test_valid_qr_json_payload_can_be_found(): void
    {
        [$admin, , $booking, $ticket] = $this->context();
        $payload = json_encode(['ticket' => $ticket->nomor_tiket, 'booking' => $booking->kode_booking, 'validation_url' => url('/user/tickets/'.$ticket->id)]);
        $this->actingAs($admin)->post('/admin/checkin/search', ['code' => $payload])
            ->assertOk()->assertSee($booking->user->name);
    }

    public function test_unknown_qr_code_is_not_found(): void
    {
        [$admin] = $this->context();
        $this->actingAs($admin)->post('/admin/checkin/search', ['code' => 'ARG-TKT-UNKNOWN'])
            ->assertRedirect()->assertSessionHasErrors('code');
    }

    public function test_admin_can_open_scanner_page(): void
    {
        [$admin] = $this->context();
        $this->actingAs($admin)->get('/admin/checkin')->assertOk()->assertSee('Camera Scanner');
    }

    public function test_guest_is_redirected_from_scanner_page(): void
    {
        $this->get('/admin/checkin')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_or_submit_checkin(): void
    {
        [, $owner, , $ticket] = $this->context();
        $this->actingAs($owner)->get('/admin/checkin')->assertForbidden();
        $this->actingAs($owner)->post("/admin/checkin/{$ticket->id}/checkin")->assertForbidden();
        $this->assertFalse($ticket->fresh()->status_checkin);
    }

    public function test_admin_can_checkin_a_valid_ticket(): void
    {
        [$admin, , , $ticket] = $this->context();
        $this->actingAs($admin)->post("/admin/checkin/{$ticket->id}/checkin")
            ->assertRedirect('/admin/hiking');
        $this->assertTrue($ticket->fresh()->status_checkin);
    }

    public function test_checked_in_ticket_cannot_checkin_twice(): void
    {
        [$admin, , , $ticket] = $this->context();
        $this->actingAs($admin)->post("/admin/checkin/{$ticket->id}/checkin");
        $this->actingAs($admin)->post("/admin/checkin/{$ticket->id}/checkin")
            ->assertSessionHasErrors('ticket');
    }

    public function test_checkout_is_rejected_before_checkin(): void
    {
        [$admin, , , $ticket] = $this->context();
        $this->actingAs($admin)->post("/admin/checkin/{$ticket->id}/checkout")
            ->assertSessionHasErrors('ticket');
        $this->assertFalse($ticket->fresh()->status_checkout);
    }

    public function test_checkout_succeeds_after_checkin(): void
    {
        [$admin, , , $ticket] = $this->context();
        $this->checkIn($admin, $ticket);
        $this->actingAs($admin)->post("/admin/checkin/{$ticket->id}/checkout")
            ->assertRedirect('/admin/hiking/history');
        $this->assertTrue($ticket->fresh()->status_checkout);
    }

    public function test_checkin_creates_status_history_automatically(): void
    {
        [$admin, , $booking, $ticket] = $this->context();
        $this->checkIn($admin, $ticket);
        $this->assertDatabaseHas('booking_status_histories', ['booking_id' => $booking->id, 'status_lama' => 'ticket_generated', 'status_baru' => 'hiking', 'changed_by' => $admin->id]);
    }

    public function test_checkout_creates_completed_status_history(): void
    {
        [$admin, , $booking, $ticket] = $this->context();
        $this->checkIn($admin, $ticket);
        $this->actingAs($admin)->post("/admin/checkin/{$ticket->id}/checkout");
        $this->assertDatabaseHas('booking_status_histories', ['booking_id' => $booking->id, 'status_lama' => 'hiking', 'status_baru' => 'completed', 'changed_by' => $admin->id]);
    }

    public function test_booking_changes_to_hiking_after_checkin(): void
    {
        [$admin, , $booking, $ticket] = $this->context();
        $this->checkIn($admin, $ticket);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status_booking' => 'hiking']);
    }

    public function test_booking_changes_to_completed_after_checkout(): void
    {
        [$admin, , $booking, $ticket] = $this->context();
        $this->checkIn($admin, $ticket);
        $this->actingAs($admin)->post("/admin/checkin/{$ticket->id}/checkout");
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status_booking' => 'completed']);
    }

    public function test_checkin_and_checkout_timestamps_are_stored_and_cast(): void
    {
        $this->travelTo(now()->startOfMinute());
        [$admin, , , $ticket] = $this->context();
        $this->checkIn($admin, $ticket);
        $checkedIn = $ticket->fresh();
        $this->assertNotNull($checkedIn->checkin_at);
        $this->assertTrue($checkedIn->checkin_at->equalTo(now()));
        $this->travel(2)->hours();
        $this->actingAs($admin)->post("/admin/checkin/{$ticket->id}/checkout");
        $checkedOut = $ticket->fresh();
        $this->assertNotNull($checkedOut->checkout_at);
        $this->assertTrue($checkedOut->checkout_at->equalTo(now()));
    }

    public function test_unverified_payment_cannot_be_checked_in(): void
    {
        [$admin, , , $ticket] = $this->context('pending');
        $this->actingAs($admin)->post("/admin/checkin/{$ticket->id}/checkin")
            ->assertSessionHasErrors('ticket');
        $this->assertFalse($ticket->fresh()->status_checkin);
    }

    public function test_active_hiking_page_only_lists_checked_in_not_checked_out_tickets(): void
    {
        [$admin, , , $active] = $this->context();
        $this->checkIn($admin, $active);
        [, , , $notActive] = $this->context('verified', 'TKT-B');
        $this->actingAs($admin)->get('/admin/hiking')->assertOk()
            ->assertSee($active->nomor_tiket)->assertDontSee($notActive->nomor_tiket);
    }

    public function test_hiking_history_only_lists_checked_out_tickets(): void
    {
        [$admin, , , $completed] = $this->context();
        $this->checkIn($admin, $completed);
        $this->actingAs($admin)->post("/admin/checkin/{$completed->id}/checkout");
        [, , , $active] = $this->context('verified', 'TKT-C');
        $this->actingAs($admin)->get('/admin/hiking/history')->assertOk()
            ->assertSee($completed->nomor_tiket)->assertDontSee($active->nomor_tiket);
    }

    private function checkIn(User $admin, Tiket $ticket): void
    {
        $this->actingAs($admin)->post("/admin/checkin/{$ticket->id}/checkin")->assertRedirect();
    }

    private function context(string $paymentStatus = 'verified', ?string $suffix = null): array
    {
        $suffix ??= str()->upper(str()->random(5));
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $owner = User::factory()->create();
        $route = JalurPendakian::create(['nama_jalur' => 'Jalur '.$suffix, 'lokasi' => 'Baderan', 'ketinggian' => 3088, 'deskripsi' => 'Jalur test check-in', 'estimasi_waktu' => '4 hari', 'kuota' => 100, 'harga' => 75000, 'status' => 'active']);
        $booking = Booking::create(['kode_booking' => 'HKG-'.$suffix, 'user_id' => $owner->id, 'jalur_id' => $route->id, 'booking_type' => 'online', 'tanggal_booking' => now(), 'tanggal_naik' => now()->addDay(), 'tanggal_turun' => now()->addDays(4), 'jumlah_pendaki' => 2, 'total_pembayaran' => 150000, 'status_booking' => 'ticket_generated']);
        Pembayaran::create(['booking_id' => $booking->id, 'metode_pembayaran' => 'bank_transfer', 'jenis_pembayaran' => 'full_payment', 'nominal' => 150000, 'status_pembayaran' => $paymentStatus, 'verified_at' => $paymentStatus === 'verified' ? now() : null]);
        $ticket = Tiket::create(['booking_id' => $booking->id, 'nomor_tiket' => 'ARG-TKT-260722-'.$suffix, 'qr_code' => 'tickets/'.$suffix.'/qr.svg', 'barcode' => 'tickets/'.$suffix.'/barcode.svg', 'pdf_path' => 'tickets/'.$suffix.'/ticket.pdf']);

        return [$admin, $owner, $booking, $ticket];
    }
}
