<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    protected $table = 'tiket';

    protected $fillable = [
        'booking_id',
        'nomor_tiket',
        'qr_code',
        'barcode',
        'status_checkin',
        'checkin_at',
        'status_checkout',
        'checkout_at',
        'pdf_path',
    ];

    protected $casts = [
        'status_checkin' => 'boolean',
        'status_checkout' => 'boolean',
        'checkin_at' => 'datetime',
        'checkout_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => $this->status_checkout
            ? 'Selesai'
            : ($this->status_checkin ? 'Sedang Mendaki' : 'Aktif'));
    }
}
