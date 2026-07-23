<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\JalurPendakian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBookingManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_see_all_online_and_offline_bookings(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $online = $this->booking(User::factory()->create(), 'online');
        $offline = $this->booking(User::factory()->create(), 'offline');

        $this->actingAs($admin)->get('/admin/bookings')->assertOk()->assertSee($online->kode_booking)->assertSee($offline->kode_booking);
        $this->actingAs($admin)->get("/admin/bookings/{$online->id}")->assertOk()->assertSee($online->user->name);
    }

    public function test_admin_can_approve_booking_and_history_is_created(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $booking = $this->booking(User::factory()->create());

        $this->actingAs($admin)->patch("/admin/bookings/{$booking->id}/status", ['status' => 'approved', 'catatan' => 'Data telah sesuai.'])->assertRedirect();
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status_booking' => 'approved']);
        $this->assertDatabaseHas('booking_status_histories', ['booking_id' => $booking->id, 'status_lama' => 'pending', 'status_baru' => 'approved', 'changed_by' => $admin->id, 'catatan' => 'Data telah sesuai.']);
    }

    public function test_admin_can_reject_booking_with_note_and_history(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $booking = $this->booking(User::factory()->create());

        $this->actingAs($admin)->patch("/admin/bookings/{$booking->id}/status", ['status' => 'rejected', 'catatan' => 'Data identitas belum lengkap.'])->assertRedirect();
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status_booking' => 'rejected']);
        $this->assertDatabaseHas('booking_status_histories', ['booking_id' => $booking->id, 'status_lama' => 'pending', 'status_baru' => 'rejected', 'changed_by' => $admin->id]);
    }

    public function test_regular_user_cannot_access_admin_booking_management(): void
    {
        $user = User::factory()->create(['role' => 'USER']);
        $booking = $this->booking($user);

        $this->actingAs($user)->get('/admin/bookings')->assertForbidden();
        $this->actingAs($user)->get("/admin/bookings/{$booking->id}")->assertForbidden();
        $this->actingAs($user)->patch("/admin/bookings/{$booking->id}/status", ['status' => 'approved'])->assertForbidden();
        $this->actingAs($user)->delete("/admin/bookings/{$booking->id}")->assertForbidden();
    }

    private function booking(User $user, string $type = 'online'): Booking
    {
        $jalur = JalurPendakian::firstOrCreate(['nama_jalur' => 'Jalur Management'], ['lokasi' => 'Situbondo', 'ketinggian' => 3088, 'deskripsi' => 'Jalur test', 'estimasi_waktu' => '4 hari', 'kuota' => 100, 'harga' => 75000, 'status' => 'active']);

        return Booking::create(['kode_booking' => 'TEST-'.str()->upper(str()->random(8)), 'user_id' => $user->id, 'jalur_id' => $jalur->id, 'booking_type' => $type, 'tanggal_booking' => now(), 'tanggal_naik' => now()->addDays(10), 'tanggal_turun' => now()->addDays(13), 'jumlah_pendaki' => 1, 'total_pembayaran' => 75000, 'status_booking' => 'pending']);
    }
}
