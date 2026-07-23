<?php

namespace App\Services;

use App\Models\JalurPendakian;

class BookingPriceService
{
    public function calculate(JalurPendakian $jalur, int $jumlahPendaki): int
    {
        return $jalur->harga * $jumlahPendaki;
    }
}
