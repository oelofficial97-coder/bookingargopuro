<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $guarded = ['id'];

    protected $casts = ['tanggal_booking' => 'date', 'tanggal_naik' => 'date', 'tanggal_turun' => 'date', 'total_pembayaran' => 'integer', 'status_booking' => BookingStatus::class];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jalur()
    {
        return $this->belongsTo(JalurPendakian::class, 'jalur_id');
    }

    public function anggota()
    {
        return $this->hasMany(AnggotaPendaki::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function tiket()
    {
        return $this->hasOne(Tiket::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(BookingStatusHistory::class);
    }
}
