<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreBeritaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return ['judul' => 'required|string|max:200', 'konten' => 'required|string', 'ringkasan' => 'nullable|string|max:500', 'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096', 'is_published' => 'nullable|boolean'];
    }
}
