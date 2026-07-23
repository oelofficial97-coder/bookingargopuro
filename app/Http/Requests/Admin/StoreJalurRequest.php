<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreJalurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return ['nama_jalur' => 'required|string|max:150', 'lokasi' => 'required|string|max:255', 'ketinggian' => 'nullable|integer|min:0|max:10000', 'deskripsi' => 'required|string', 'estimasi_waktu' => 'required|string|max:100', 'kuota' => 'required|integer|min:0|max:10000', 'harga' => 'required|numeric|min:0', 'status' => 'required|in:active,inactive', 'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096'];
    }
}
