<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\JalurPendakian;
use App\Models\Pembayaran;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_monitoring_dashboard(): void
    {
        [$admin] = $this->records();

        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertOk()->assertSee('Dashboard Monitoring')->assertSee('Total User');
    }

    public function test_dashboard_booking_statistics_are_correct(): void
    {
        [$admin] = $this->records();

        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertSee('Total Booking')->assertSee('Booking Hari Ini')->assertSee('Booking Pending');
    }

    public function test_dashboard_revenue_includes_verified_online_and_paid_offline(): void
    {
        [$admin] = $this->records();

        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertSee('Rp 300.000')->assertSee('Pendapatan Bulan Ini');
    }

    public function test_active_hiker_is_displayed_on_dashboard(): void
    {
        [$admin, , , , $activeTicket] = $this->records();

        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertSee('Pendaki Sedang Di Gunung')->assertSee($activeTicket->nomor_tiket)->assertSee('Sedang Mendaki');
    }

    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        [, $user] = $this->records();

        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_admin_can_open_hiking_report(): void
    {
        [$admin] = $this->records();

        $this->actingAs($admin)->get('/admin/reports')
            ->assertOk()->assertSee('Laporan Pendakian')->assertSee('Daftar Booking');
    }

    public function test_report_date_filter_only_shows_matching_bookings(): void
    {
        [$admin, , $online, $offline] = $this->records();

        $this->actingAs($admin)->get('/admin/reports?from='.$online->tanggal_naik->toDateString().'&to='.$online->tanggal_naik->toDateString())
            ->assertOk()->assertSee($online->kode_booking)->assertDontSee($offline->kode_booking);
    }

    public function test_report_route_filter_works(): void
    {
        [$admin, , $online, $offline] = $this->records();

        $this->actingAs($admin)->get('/admin/reports?jalur_id='.$online->jalur_id)
            ->assertOk()->assertSee($online->kode_booking)->assertDontSee($offline->kode_booking);
    }

    public function test_report_pdf_is_generated(): void
    {
        [$admin] = $this->records();

        $response = $this->actingAs($admin)->get('/admin/reports/pdf');
        $response->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_report_shows_online_booking_data(): void
    {
        [$admin, , $online] = $this->records();

        $this->actingAs($admin)->get('/admin/reports')->assertSee($online->kode_booking)->assertSee('Online');
    }

    public function test_report_shows_offline_booking_data(): void
    {
        [$admin, , , $offline] = $this->records();

        $this->actingAs($admin)->get('/admin/reports')->assertSee($offline->kode_booking)->assertSee('Offline');
    }

    private function records(): array
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $user = User::factory()->create(['name' => 'Ketua Online']);
        $offlineUser = User::factory()->create(['name' => 'Ketua Offline']);
        $onlineRoute = JalurPendakian::create(['nama_jalur' => 'Jalur Baderan', 'lokasi' => 'Situbondo', 'ketinggian' => 3088, 'deskripsi' => 'Rute online', 'estimasi_waktu' => '4 hari', 'kuota' => 100, 'harga' => 100000, 'status' => 'active']);
        $offlineRoute = JalurPendakian::create(['nama_jalur' => 'Jalur Bremi', 'lokasi' => 'Probolinggo', 'ketinggian' => 3088, 'deskripsi' => 'Rute offline', 'estimasi_waktu' => '4 hari', 'kuota' => 100, 'harga' => 100000, 'status' => 'active']);
        $online = Booking::create(['kode_booking' => 'RPT-ONLINE', 'user_id' => $user->id, 'jalur_id' => $onlineRoute->id, 'booking_type' => 'online', 'tanggal_booking' => today(), 'tanggal_naik' => today()->addDays(2), 'tanggal_turun' => today()->addDays(5), 'jumlah_pendaki' => 2, 'total_pembayaran' => 100000, 'status_booking' => 'hiking']);
        Pembayaran::create(['booking_id' => $online->id, 'metode_pembayaran' => 'bank_transfer', 'jenis_pembayaran' => 'full_payment', 'nominal' => 100000, 'status_pembayaran' => 'verified', 'verified_at' => now()]);
        $activeTicket = Tiket::create(['booking_id' => $online->id, 'nomor_tiket' => 'ARG-TKT-RPT-ONLINE', 'status_checkin' => true, 'checkin_at' => now()]);
        $offline = Booking::create(['kode_booking' => 'RPT-OFFLINE', 'user_id' => $offlineUser->id, 'jalur_id' => $offlineRoute->id, 'booking_type' => 'offline', 'tanggal_booking' => today()->subDays(2), 'tanggal_naik' => today()->addDays(8), 'tanggal_turun' => today()->addDays(11), 'jumlah_pendaki' => 3, 'total_pembayaran' => 200000, 'status_booking' => 'paid']);
        Booking::create(['kode_booking' => 'RPT-PENDING', 'user_id' => $user->id, 'jalur_id' => $onlineRoute->id, 'booking_type' => 'online', 'tanggal_booking' => today(), 'tanggal_naik' => today()->addDays(12), 'tanggal_turun' => today()->addDays(15), 'jumlah_pendaki' => 1, 'total_pembayaran' => 100000, 'status_booking' => 'pending']);

        return [$admin, $user, $online, $offline, $activeTicket];
    }
}
