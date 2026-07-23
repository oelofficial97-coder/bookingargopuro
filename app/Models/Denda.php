<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    protected $table = 'denda';

    protected $guarded = ['id'];

    protected $casts = ['nominal' => 'decimal:2', 'is_active' => 'boolean'];
}
