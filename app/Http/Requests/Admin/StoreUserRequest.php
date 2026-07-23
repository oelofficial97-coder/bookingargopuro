<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return ['name' => 'required|string|max:100', 'email' => 'required|email|max:150|unique:users,email', 'phone' => 'nullable|string|max:20', 'nik' => 'nullable|string|max:20|unique:users,nik', 'address' => 'nullable|string|max:1000', 'birth_date' => 'nullable|date|before:today', 'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', 'role' => 'required|in:ADMIN,USER', 'status' => 'required|in:active,inactive', 'password' => ['required', 'confirmed', Password::min(8)]];
    }
}
