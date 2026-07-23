<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('user')->id;

        return ['name' => 'required|string|max:100', 'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($id)], 'phone' => 'nullable|string|max:20', 'nik' => ['nullable', 'string', 'max:20', Rule::unique('users')->ignore($id)], 'address' => 'nullable|string|max:1000', 'birth_date' => 'nullable|date|before:today', 'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', 'role' => 'required|in:ADMIN,USER', 'status' => 'required|in:active,inactive', 'password' => ['nullable', 'confirmed', Password::min(8)]];
    }
}
