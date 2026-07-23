<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreOfflineBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'ketua_nama' => ['required', 'string', 'max:100'],
            'ketua_nik' => ['required', 'digits_between:12,20'],
            'ketua_nomor_hp' => ['required', 'string', 'max:20'],
            'ketua_email' => ['nullable', 'email', 'max:150'],
            'ketua_alamat' => ['required', 'string', 'max:1000'],
            'ketua_tanggal_lahir' => ['required', 'date', 'before:today'],
            'ketua_jenis_kelamin' => ['required', 'in:L,P'],
            'ketua_kontak_darurat' => ['required', 'string', 'max:100'],
            'jalur_id' => ['required', 'integer', Rule::exists('jalur_pendakian', 'id')->where('status', 'active')],
            'tanggal_naik' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_turun' => ['required', 'date', 'after_or_equal:tanggal_naik'],
            'jumlah_pendaki' => ['required', 'integer', 'min:1', 'max:100'],
            'anggota' => ['nullable', 'array', 'max:99'],
            'anggota.*.nama' => ['required', 'string', 'max:100'],
            'anggota.*.nik' => ['required', 'digits_between:12,20', 'distinct'],
            'anggota.*.tanggal_lahir' => ['required', 'date', 'before:today'],
            'anggota.*.jenis_kelamin' => ['required', 'in:L,P'],
            'anggota.*.alamat' => ['required', 'string', 'max:1000'],
            'anggota.*.nomor_hp' => ['required', 'string', 'max:20'],
            'anggota.*.kontak_darurat' => ['required', 'string', 'max:100'],
            'anggota.*.golongan_darah' => ['nullable', 'in:A,B,AB,O'],
            'anggota.*.riwayat_penyakit' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            $members = $this->input('anggota', []);
            if ((int) $this->input('jumlah_pendaki') !== count($members) + 1) {
                $validator->errors()->add('jumlah_pendaki', 'Jumlah pendaki harus sama dengan ketua ditambah jumlah anggota.');
            }
            if (collect($members)->pluck('nik')->contains($this->input('ketua_nik'))) {
                $validator->errors()->add('anggota', 'NIK ketua tidak boleh digunakan kembali sebagai anggota.');
            }
        }];
    }
}
