<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $guarded = ['id'];

    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date', 'is_active' => 'boolean'];
}
