<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\JalurPendakian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingCoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_booking_and_history_is_created(): void
    {
        $user = User::factory()->create();
        $jalur = $this->jalur();
        $response = $this->actingAs($user)->post('/user/booking', $this->payload($jalur, 2));
        $booking = Booking::firstOrFail();

        $response->assertRedirect("/user/booking/{$booking->id}");
        $this->assertSame(BookingStatus::Pending, $booking->status_booking);
        $this->assertSame(150000, $booking->total_pembayaran);
        $this->assertDatabaseHas('booking_status_histories', ['booking_id' => $booking->id, 'status_lama' => null, 'status_baru' => 'pending', 'changed_by' => $user->id]);
    }

    public function test_user_cannot_view_another_users_booking(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $booking = $this->createBooking($owner);

        $this->actingAs($stranger)->get("/user/booking/{$booking->id}")->assertForbidden();
    }

    public function test_user_cannot_delete_approved_booking(): void
    {
        $user = User::factory()->create();
        $booking = $this->createBooking($user);
        $booking->update(['status_booking' => BookingStatus::Approved]);

        $this->actingAs($user)->delete("/user/booking/{$booking->id}")->assertForbidden();
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status_booking' => 'approved']);
    }

    public function test_quota_cannot_be_exceeded(): void
    {
        $jalur = $this->jalur(['kuota' => 3]);
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();
        $this->actingAs($firstUser)->post('/user/booking', $this->payload($jalur, 2))->assertRedirect();

        $this->actingAs($secondUser)->post('/user/booking', $this->payload($jalur, 2))->assertSessionHasErrors('jumlah_pendaki');
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_pending_booking_can_be_cancelled_and_history_is_added(): void
    {
        $user = User::factory()->create();
        $booking = $this->createBooking($user);

        $this->actingAs($user)->delete("/user/booking/{$booking->id}")->assertRedirect('/user/booking');
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status_booking' => 'cancelled']);
        $this->assertDatabaseHas('booking_status_histories', ['booking_id' => $booking->id, 'status_lama' => 'pending', 'status_baru' => 'cancelled']);
    }

    private function createBooking(User $user): Booking
    {
        $jalur = $this->jalur();
        $this->actingAs($user)->post('/user/booking', $this->payload($jalur))->assertRedirect();

        return Booking::latest('id')->firstOrFail();
    }

    private function jalur(array $attributes = []): JalurPendakian
    {
        return JalurPendakian::create([...['nama_jalur' => 'Baderan Test', 'lokasi' => 'Situbondo', 'ketinggian' => 3088, 'deskripsi' => 'Jalur pengujian', 'estimasi_waktu' => '4 hari', 'kuota' => 10, 'harga' => 75000, 'status' => 'active'], ...$attributes]);
    }

    private function payload(JalurPendakian $jalur, int $jumlah = 1): array
    {
        return ['jalur_id' => $jalur->id, 'tanggal_naik' => now()->addDays(10)->toDateString(), 'tanggal_turun' => now()->addDays(13)->toDateString(), 'jumlah_pendaki' => $jumlah, 'persetujuan_syarat' => '1'];
    }
}
