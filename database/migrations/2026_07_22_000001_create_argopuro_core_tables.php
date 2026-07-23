<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jalur_pendakian', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jalur');
            $table->string('lokasi');
            $table->unsignedInteger('ketinggian')->nullable();
            $table->text('deskripsi');
            $table->string('estimasi_waktu');
            $table->unsignedInteger('kuota')->default(0);
            $table->unsignedBigInteger('harga')->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active')->index();
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('jalur_id')->constrained('jalur_pendakian')->cascadeOnUpdate()->restrictOnDelete();
            $table->enum('booking_type', ['online', 'offline'])->default('online');
            $table->date('tanggal_booking');
            $table->date('tanggal_naik')->index();
            $table->date('tanggal_turun');
            $table->unsignedSmallInteger('jumlah_pendaki');
            $table->unsignedBigInteger('total_pembayaran')->default(0);
            $table->string('status_booking')->default('draft')->index();
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        Schema::create('anggota_pendaki', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('nama');
            $table->string('nik', 20);
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->text('alamat');
            $table->string('nomor_hp', 20);
            $table->string('kontak_darurat', 100);
            $table->string('golongan_darah', 3)->nullable();
            $table->text('riwayat_penyakit')->nullable();
            $table->timestamps();
            $table->unique(['booking_id', 'nik']);
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('metode_pembayaran');
            $table->string('jenis_pembayaran');
            $table->string('bukti_pembayaran')->nullable();
            $table->decimal('nominal', 12, 2);
            $table->enum('status_pembayaran', ['pending', 'verified', 'rejected'])->default('pending')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('tiket', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained('bookings')->cascadeOnDelete();
            $table->string('nomor_tiket')->unique();
            $table->string('qr_code')->nullable();
            $table->string('barcode')->nullable();
            $table->boolean('status_checkin')->default(false);
            $table->boolean('status_checkout')->default(false);
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });

        Schema::create('booking_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('status_lama')->nullable();
            $table->string('status_baru');
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('berita', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('ringkasan')->nullable();
            $table->longText('konten');
            $table->string('gambar')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('foto');
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('konten');
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('syarat', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi');
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('denda', function (Blueprint $table) {
            $table->id();
            $table->string('nama_denda');
            $table->text('deskripsi')->nullable();
            $table->decimal('nominal', 12, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('kontak', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->nullable();
            $table->string('telepon', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('jenis')->default('office');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string');
            $table->string('group')->default('general')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('kontak');
        Schema::dropIfExists('denda');
        Schema::dropIfExists('syarat');
        Schema::dropIfExists('pengumuman');
        Schema::dropIfExists('galeri');
        Schema::dropIfExists('berita');
        Schema::dropIfExists('booking_status_histories');
        Schema::dropIfExists('tiket');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('anggota_pendaki');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('jalur_pendakian');
    }
};
