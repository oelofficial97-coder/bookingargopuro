<?php

namespace Database\Factories;

use App\Models\JalurPendakian;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JalurPendakian>
 */
class JalurPendakianFactory extends Factory
{
    protected $model = JalurPendakian::class;

    public function definition(): array
    {
        return [
            'nama_jalur' => 'Jalur '.$this->faker->unique()->city(),
            'lokasi' => $this->faker->city(),
            'ketinggian' => $this->faker->numberBetween(1000, 3500),
            'deskripsi' => $this->faker->paragraph(),
            'estimasi_waktu' => '3 Hari 2 Malam',
            'kuota' => 20,
            'harga' => 150000,
            'status' => 'active',
            'foto' => null,
        ];
    }
}
