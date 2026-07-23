<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\JalurPendakian;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_payment_proof_for_own_approved_booking(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $booking = $this->approvedBooking($user);

        $response = $this->actingAs($user)->post('/user/payment', ['booking_id' => $booking->id, 'metode_pembayaran' => 'bank_transfer', 'bukti_pembayaran' => UploadedFile::fake()->image('proof.jpg')]);
        $payment = Pembayaran::firstOrFail();

        $response->assertRedirect("/user/payment/{$payment->id}");
        $this->assertDatabaseHas('pembayaran', ['booking_id' => $booking->id, 'nominal' => 150000, 'status_pembayaran' => 'pending']);
        Storage::disk('public')->assertExists($payment->bukti_pembayaran);
    }

    public function test_user_cannot_pay_another_users_booking(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $booking = $this->approvedBooking($owner);

        $this->actingAs($other)->post('/user/payment', ['booking_id' => $booking->id, 'metode_pembayaran' => 'qris', 'bukti_pembayaran' => UploadedFile::fake()->image('proof.png')])->assertForbidden();
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_admin_can_view_and_verify_payment_then_booking_becomes_paid_with_history(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $booking = $this->approvedBooking($user);
        $payment = $this->upload($user, $booking);

        $this->actingAs($admin)->get('/admin/payments')->assertOk()->assertSee($booking->kode_booking);
        $this->actingAs($admin)->get("/admin/payments/{$payment->id}")->assertOk()->assertSee($user->name);
        $this->actingAs($admin)->patch("/admin/payments/{$payment->id}/verify")->assertRedirect();
        $this->assertDatabaseHas('pembayaran', ['id' => $payment->id, 'status_pembayaran' => 'verified', 'verified_by' => $admin->id]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status_booking' => 'paid']);
        $this->assertDatabaseHas('booking_status_histories', ['booking_id' => $booking->id, 'status_lama' => 'approved', 'status_baru' => 'paid', 'changed_by' => $admin->id]);
    }

    public function test_admin_can_reject_payment_and_booking_remains_approved(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $booking = $this->approvedBooking($user);
        $payment = $this->upload($user, $booking);

        $this->actingAs($admin)->patch("/admin/payments/{$payment->id}/reject", ['catatan' => 'Bukti pembayaran tidak terbaca.'])->assertRedirect();
        $this->assertDatabaseHas('pembayaran', ['id' => $payment->id, 'status_pembayaran' => 'rejected', 'admin_note' => 'Bukti pembayaran tidak terbaca.']);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status_booking' => 'approved']);
    }

    private function upload(User $user, Booking $booking): Pembayaran
    {
        $this->actingAs($user)->post('/user/payment', ['booking_id' => $booking->id, 'metode_pembayaran' => 'ewallet', 'bukti_pembayaran' => UploadedFile::fake()->image('payment.jpg')])->assertRedirect();

        return Pembayaran::firstOrFail();
    }

    private function approvedBooking(User $user): Booking
    {
        $jalur = JalurPendakian::firstOrCreate(['nama_jalur' => 'Jalur Payment'], ['lokasi' => 'Situbondo', 'ketinggian' => 3088, 'deskripsi' => 'Jalur test pembayaran', 'estimasi_waktu' => '4 hari', 'kuota' => 100, 'harga' => 75000, 'status' => 'active']);

        return Booking::create(['kode_booking' => 'PAY-'.str()->upper(str()->random(8)), 'user_id' => $user->id, 'jalur_id' => $jalur->id, 'booking_type' => 'online', 'tanggal_booking' => now(), 'tanggal_naik' => now()->addDays(10), 'tanggal_turun' => now()->addDays(13), 'jumlah_pendaki' => 2, 'total_pembayaran' => 150000, 'status_booking' => 'approved']);
    }
}
