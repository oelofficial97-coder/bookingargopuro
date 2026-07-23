<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    private array $keys = ['site_name', 'address', 'phone', 'email', 'emergency_contact', 'bank_account'];

    public function edit(): View
    {
        $this->authorize('manage-settings');
        $settings = Setting::pluck('value', 'key');

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorize('manage-settings');
        $data = $request->validate(['site_name' => 'required|string|max:150', 'address' => 'nullable|string|max:1000', 'phone' => 'nullable|string|max:30', 'email' => 'nullable|email|max:150', 'emergency_contact' => 'nullable|string|max:100', 'bank_account' => 'nullable|string|max:255', 'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', 'qris' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096']);
        foreach ($this->keys as $key) {
            Setting::updateOrCreate(['key' => $key], ['value' => $data[$key] ?? null, 'group' => 'general']);
        }foreach (['logo', 'qris'] as $key) {
            if ($request->hasFile($key)) {
                if ($old = Setting::where('key', $key)->value('value')) {
                    Storage::disk('public')->delete($old);
                }$path = $request->file($key)->store('settings', 'public');
                Setting::updateOrCreate(['key' => $key], ['value' => $path, 'type' => 'image', 'group' => 'general']);
            }
        }

return back()->with('success', 'Setting sistem berhasil diperbarui.');
    }
}
