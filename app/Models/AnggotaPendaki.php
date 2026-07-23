<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnggotaPendaki extends Model
{
    protected $table = 'anggota_pendaki';

    protected $guarded = ['id'];

    protected $casts = ['tanggal_lahir' => 'date'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
