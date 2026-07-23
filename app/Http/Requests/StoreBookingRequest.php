<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'jalur_id' => ['required', 'integer', Rule::exists('jalur_pendakian', 'id')->where('status', 'active')],
            'tanggal_naik' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_turun' => ['required', 'date', 'after_or_equal:tanggal_naik'],
            'jumlah_pendaki' => ['required', 'integer', 'min:1', 'max:100'],
            'persetujuan_syarat' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return ['persetujuan_syarat.accepted' => 'Anda harus menyetujui syarat pendakian.', 'jalur_id.exists' => 'Jalur tidak tersedia atau sedang ditutup.'];
    }
}
