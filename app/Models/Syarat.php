<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Syarat extends Model
{
    protected $table = 'syarat';

    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean'];
}
