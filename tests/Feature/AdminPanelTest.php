<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\JalurPendakian;
use App\Models\Kontak;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'ADMIN', 'status' => 'active']);
    }

    public function test_admin_can_login_and_open_dashboard(): void
    {
        $admin = $this->admin();
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect('/admin/dashboard');
        $this->get('/admin/dashboard')->assertOk()->assertSee('Jumlah User');
    }

    public function test_regular_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create(['role' => 'USER']);
        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/admin/users')->assertForbidden();
    }

    public function test_admin_can_create_update_and_delete_user_but_not_self(): void
    {
        $admin = $this->admin();
        $response = $this->actingAs($admin)->post('/admin/users', ['name' => 'Operator', 'email' => 'operator@example.com', 'phone' => '08123', 'role' => 'USER', 'status' => 'active', 'password' => 'password', 'password_confirmation' => 'password']);
        $response->assertRedirect('/admin/users');
        $user = User::whereEmail('operator@example.com')->firstOrFail();
        $this->actingAs($admin)->put("/admin/users/$user->id", ['name' => 'Operator Baru', 'email' => 'operator@example.com', 'role' => 'ADMIN', 'status' => 'inactive', 'password' => '', 'password_confirmation' => ''])->assertRedirect('/admin/users');
        $this->assertDatabaseHas('users', ['id' => $user->id, 'role' => 'ADMIN', 'status' => 'inactive']);
        $this->actingAs($admin)->delete("/admin/users/$user->id")->assertRedirect('/admin/users');
        $this->actingAs($admin)->delete("/admin/users/$admin->id")->assertForbidden();
    }

    public function test_jalur_crud_and_photo_upload_work(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $payload = ['nama_jalur' => 'Jalur Test', 'lokasi' => 'Situbondo', 'ketinggian' => 3000, 'deskripsi' => 'Deskripsi jalur pengujian', 'estimasi_waktu' => '3 hari', 'kuota' => 100, 'harga' => 50000, 'status' => 'active', 'foto' => UploadedFile::fake()->image('jalur.jpg')];
        $this->actingAs($admin)->post('/admin/jalur', $payload)->assertRedirect('/admin/jalur');
        $jalur = JalurPendakian::where('nama_jalur', 'Jalur Test')->firstOrFail();
        Storage::disk('public')->assertExists($jalur->foto);
        $this->actingAs($admin)->put("/admin/jalur/$jalur->id", [...$payload, 'nama_jalur' => 'Jalur Updated', 'foto' => UploadedFile::fake()->image('baru.jpg')])->assertRedirect('/admin/jalur');
        $this->actingAs($admin)->delete("/admin/jalur/$jalur->id")->assertRedirect('/admin/jalur');
    }

    public function test_multiple_gallery_upload_and_settings_work(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $this->actingAs($admin)->post('/admin/galeri', ['judul' => 'Galeri Test', 'deskripsi' => 'Foto test', 'foto' => [UploadedFile::fake()->image('one.jpg'), UploadedFile::fake()->image('two.jpg')]])->assertRedirect('/admin/galeri');
        $this->assertDatabaseCount('galeri', 2);
        $this->actingAs($admin)->put('/admin/settings', ['site_name' => 'Argopuro Test', 'email' => 'admin@example.com', 'logo' => UploadedFile::fake()->image('logo.png'), 'qris' => UploadedFile::fake()->image('qris.png')])->assertRedirect();
        $this->assertDatabaseHas('settings', ['key' => 'site_name', 'value' => 'Argopuro Test']);
    }

    public function test_cms_and_other_master_crud_work(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/admin/berita', ['judul' => 'Berita Pengujian', 'ringkasan' => 'Ringkasan', 'konten' => 'Isi berita pengujian', 'is_published' => '1'])->assertRedirect('/admin/berita');
        $berita = Berita::where('judul', 'Berita Pengujian')->firstOrFail();
        $this->actingAs($admin)->put("/admin/berita/$berita->id", ['judul' => 'Berita Diperbarui', 'konten' => 'Isi terbaru'])->assertRedirect('/admin/berita');

        $this->actingAs($admin)->post('/admin/pengumuman', ['judul' => 'Pengumuman Test', 'konten' => 'Isi', 'tanggal_mulai' => now()->toDateString(), 'is_active' => '1'])->assertRedirect('/admin/pengumuman');
        $this->actingAs($admin)->post('/admin/syarat', ['judul' => 'Syarat Test', 'deskripsi' => 'Isi syarat', 'urutan' => 10, 'is_active' => '1'])->assertRedirect('/admin/syarat');
        $this->actingAs($admin)->post('/admin/denda', ['nama_denda' => 'Denda Test', 'nominal' => 'Rp 250.000', 'deskripsi' => 'Deskripsi', 'is_active' => '1'])->assertRedirect('/admin/denda');
        $this->assertDatabaseHas('denda', ['nama_denda' => 'Denda Test', 'nominal' => 250000]);

        $contact = Kontak::create(['nama' => 'Pengirim', 'email' => 'sender@example.com', 'pesan' => 'Pesan pengujian', 'is_active' => true]);
        $this->actingAs($admin)->get("/admin/kontak/$contact->id")->assertOk()->assertSee('Pesan pengujian');
        $this->assertDatabaseHas('kontak', ['id' => $contact->id, 'is_active' => false]);
        $this->actingAs($admin)->delete("/admin/kontak/$contact->id")->assertRedirect('/admin/kontak');
    }
}
