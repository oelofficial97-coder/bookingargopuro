<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JalurPendakian extends Model
{
    use HasFactory;

    protected $table = 'jalur_pendakian';

    protected $guarded = ['id'];

    protected $casts = ['harga' => 'integer'];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'jalur_id');
    }
}
