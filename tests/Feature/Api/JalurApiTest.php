<?php
namespace Tests\Feature\Api;
use App\Models\JalurPendakian;use Illuminate\Foundation\Testing\RefreshDatabase;use Tests\TestCase;
class JalurApiTest extends TestCase{use RefreshDatabase;private function jalur():JalurPendakian{return JalurPendakian::create(['nama_jalur'=>'Baderan','lokasi'=>'Situbondo','ketinggian'=>3000,'deskripsi'=>'Test','estimasi_waktu'=>'3 hari','kuota'=>20,'harga'=>100000,'status'=>'active']);}public function test_lists_active_routes():void{$j=$this->jalur();$this->getJson('/api/jalur')->assertOk()->assertJsonPath('success',true)->assertJsonFragment(['id'=>$j->id]);}public function test_shows_route_detail():void{$j=$this->jalur();$this->getJson('/api/jalur/'.$j->id)->assertOk()->assertJsonPath('data.nama_jalur','Baderan');}}
