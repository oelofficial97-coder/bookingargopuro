<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;

class BookingStatusHistory extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['status_lama' => BookingStatus::class, 'status_baru' => BookingStatus::class];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
