<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\JalurPendakian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingOfflineTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_paid_offline_booking_with_members_and_history(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $jalur = $this->jalur();
        $response = $this->actingAs($admin)->post('/admin/bookings/offline', $this->payload($jalur));
        $booking = Booking::firstOrFail();

        $response->assertRedirect("/admin/bookings/offline/{$booking->id}");
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'booking_type' => 'offline', 'status_booking' => 'paid', 'jumlah_pendaki' => 2, 'total_pembayaran' => 150000]);
        $this->assertDatabaseHas('booking_status_histories', ['booking_id' => $booking->id, 'status_lama' => null, 'status_baru' => 'paid', 'changed_by' => $admin->id]);
        $this->assertDatabaseCount('anggota_pendaki', 2);
        $this->assertDatabaseHas('anggota_pendaki', ['booking_id' => $booking->id, 'nik' => '3512345678901234', 'nama' => 'Ketua Offline']);
    }

    public function test_offline_booking_still_respects_quota(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $jalur = $this->jalur(['kuota' => 2]);
        $this->actingAs($admin)->post('/admin/bookings/offline', $this->payload($jalur))->assertRedirect();
        $payload = $this->payload($jalur);
        $payload['ketua_nik'] = '3512345678909999';
        $payload['ketua_email'] = 'other@example.com';
        $payload['anggota'][0]['nik'] = '3512345678908888';

        $this->actingAs($admin)->post('/admin/bookings/offline', $payload)->assertSessionHasErrors('jumlah_pendaki');
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_regular_user_cannot_access_offline_booking_pages(): void
    {
        $user = User::factory()->create(['role' => 'USER']);

        $this->actingAs($user)->get('/admin/bookings/offline')->assertForbidden();
        $this->actingAs($user)->get('/admin/bookings/offline/create')->assertForbidden();
        $this->actingAs($user)->post('/admin/bookings/offline', [])->assertForbidden();
    }

    private function jalur(array $attributes = []): JalurPendakian
    {
        return JalurPendakian::create([...['nama_jalur' => 'Jalur Offline', 'lokasi' => 'Situbondo', 'ketinggian' => 3088, 'deskripsi' => 'Jalur test', 'estimasi_waktu' => '4 hari', 'kuota' => 10, 'harga' => 75000, 'status' => 'active'], ...$attributes]);
    }

    private function payload(JalurPendakian $jalur): array
    {
        return [
            'ketua_nama' => 'Ketua Offline', 'ketua_nik' => '3512345678901234', 'ketua_nomor_hp' => '08123456789',
            'ketua_email' => 'offline@example.com', 'ketua_alamat' => 'Situbondo', 'ketua_tanggal_lahir' => '1995-05-10',
            'ketua_jenis_kelamin' => 'L', 'ketua_kontak_darurat' => '08111111111', 'jalur_id' => $jalur->id,
            'tanggal_naik' => now()->addDays(15)->toDateString(), 'tanggal_turun' => now()->addDays(18)->toDateString(), 'jumlah_pendaki' => 2,
            'anggota' => [['nama' => 'Anggota Offline', 'nik' => '3512345678905678', 'tanggal_lahir' => '1998-08-12', 'jenis_kelamin' => 'P', 'alamat' => 'Bondowoso', 'nomor_hp' => '08222222222', 'kontak_darurat' => '08333333333', 'golongan_darah' => 'O', 'riwayat_penyakit' => null]],
        ];
    }
}
