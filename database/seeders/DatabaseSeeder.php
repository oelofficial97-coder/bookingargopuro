<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Denda;
use App\Models\Galeri;
use App\Models\JalurPendakian;
use App\Models\Kontak;
use App\Models\Pengumuman;
use App\Models\Setting;
use App\Models\Syarat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(['email' => 'admin@argopuro.com'], ['name' => 'Administrator Argopuro', 'phone' => '081234567890', 'password' => Hash::make('password'), 'role' => 'ADMIN', 'status' => 'active', 'email_verified_at' => now()]);
        User::updateOrCreate(['email' => 'user@argopuro.com'], ['name' => 'Pendaki Argopuro', 'phone' => '081298765432', 'password' => Hash::make('password'), 'role' => 'USER', 'status' => 'active', 'email_verified_at' => now()]);

        foreach ([
            ['nama_jalur' => 'Baderan – Bremi', 'lokasi' => 'Situbondo – Probolinggo', 'ketinggian' => 3088, 'deskripsi' => 'Lintasan klasik Gunung Argopuro dengan savana, danau, dan peninggalan bersejarah.', 'estimasi_waktu' => '4–5 hari', 'kuota' => 200, 'harga' => 75000, 'status' => 'active'],
            ['nama_jalur' => 'Bremi – Baderan', 'lokasi' => 'Probolinggo – Situbondo', 'ketinggian' => 3088, 'deskripsi' => 'Pendakian lintas jalur dari kawasan Bremi menuju Baderan.', 'estimasi_waktu' => '4–5 hari', 'kuota' => 150, 'harga' => 75000, 'status' => 'active'],
        ] as $jalur) {
            JalurPendakian::updateOrCreate(['nama_jalur' => $jalur['nama_jalur']], $jalur);
        }

        Berita::updateOrCreate(['slug' => 'selamat-datang-di-argopuro-adventure'], ['judul' => 'Selamat Datang di Argopuro Adventure', 'ringkasan' => 'Portal resmi informasi dan booking pendakian.', 'konten' => 'Rencanakan pendakian dengan aman dan ikut menjaga kelestarian Gunung Argopuro.', 'is_published' => true, 'published_at' => now(), 'author_id' => $admin->id]);
        foreach ([['judul' => 'Savana Cikasur', 'deskripsi' => 'Hamparan savana di jalur Argopuro.', 'foto' => 'gallery/savana-cikasur.jpg'], ['judul' => 'Danau Taman Hidup', 'deskripsi' => 'Danau alami yang tenang di kawasan Argopuro.', 'foto' => 'gallery/taman-hidup.jpg']] as $item) {
            Galeri::updateOrCreate(['judul' => $item['judul']], $item);
        }
        Pengumuman::updateOrCreate(['judul' => 'Pendakian Bertanggung Jawab'], ['konten' => 'Bawa turun kembali seluruh sampah dan patuhi arahan petugas.', 'tanggal_mulai' => now()->toDateString(), 'is_active' => true]);
        foreach ([['judul' => 'Identitas resmi', 'deskripsi' => 'Membawa KTP atau identitas resmi yang masih berlaku.', 'urutan' => 1], ['judul' => 'Surat kesehatan', 'deskripsi' => 'Membawa surat keterangan sehat sebelum pendakian.', 'urutan' => 2], ['judul' => 'Peralatan standar', 'deskripsi' => 'Membawa perlengkapan pendakian dan logistik yang memadai.', 'urutan' => 3]] as $item) {
            Syarat::updateOrCreate(['judul' => $item['judul']], $item);
        }
        foreach ([['nama_denda' => 'Membuang sampah sembarangan', 'deskripsi' => 'Pelanggaran aturan kebersihan kawasan.', 'nominal' => 500000], ['nama_denda' => 'Merusak vegetasi', 'deskripsi' => 'Merusak atau mengambil flora kawasan konservasi.', 'nominal' => 1000000]] as $item) {
            Denda::updateOrCreate(['nama_denda' => $item['nama_denda']], $item);
        }
        Kontak::updateOrCreate(['nama' => 'Pos Baderan'], ['email' => 'info@argopuro.com', 'telepon' => '081234567890', 'alamat' => 'Baderan, Sumbermalang, Situbondo', 'jenis' => 'office', 'is_active' => true]);
        foreach (['site_name' => 'Argopuro Adventure', 'tagline' => 'Explore Nature Responsibly', 'primary_color' => '#2E7D32'] as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'general']);
        }
    }
}
