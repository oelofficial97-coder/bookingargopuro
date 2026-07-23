<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreGaleriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return ['judul' => 'required|string|max:200', 'deskripsi' => 'nullable|string|max:1000', 'foto' => 'required|array|min:1|max:10', 'foto.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096'];
    }
}
