<?php
namespace Database\Factories;use App\Enums\BookingStatus;use App\Models\{JalurPendakian,User};use Illuminate\Database\Eloquent\Factories\Factory;
class BookingFactory extends Factory{public function definition():array{return ['kode_booking'=>'TST-'.$this->faker->unique()->numerify('######'),'user_id'=>User::factory(),'jalur_id'=>JalurPendakian::factory(),'booking_type'=>'online','tanggal_booking'=>today(),'tanggal_naik'=>today()->addDays(2),'tanggal_turun'=>today()->addDays(4),'jumlah_pendaki'=>2,'total_pembayaran'=>100000,'status_booking'=>BookingStatus::Pending];}}
