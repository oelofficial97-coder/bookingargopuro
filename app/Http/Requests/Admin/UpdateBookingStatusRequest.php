<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookingStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected', 'cancelled'])],
            'catatan' => ['nullable', 'string', 'max:1000', Rule::requiredIf($this->input('status') === 'rejected')],
        ];
    }

    public function messages(): array
    {
        return ['catatan.required' => 'Catatan wajib diisi ketika booking ditolak.'];
    }
}
