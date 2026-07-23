<?php
namespace App\Http\Controllers\Api;use App\Http\Controllers\Controller;use App\Models\JalurPendakian;
class JalurController extends Controller{public function index(){return ['success'=>true,'message'=>'Jalur berhasil diambil','data'=>JalurPendakian::where('status','active')->orderBy('nama_jalur')->get()];}public function show(JalurPendakian $jalur){abort_unless($jalur->status==='active',404);return ['success'=>true,'message'=>'Detail jalur berhasil diambil','data'=>$jalur];}}
