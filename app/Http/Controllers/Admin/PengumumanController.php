<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Pengumuman::class, 'pengumuman');
    }

    public function index(Request $request): View
    {
        $items = Pengumuman::when($request->search, fn ($q, $v) => $q->where('judul', 'like', "%$v%"))->latest()->paginate(10)->withQueryString();

        return view('admin.pengumuman.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.pengumuman.form', ['pengumuman' => new Pengumuman]);
    }

    public function store(Request $request): RedirectResponse
    {
        Pengumuman::create($this->validateData($request));

        return to_route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function edit(Pengumuman $pengumuman): View
    {
        return view('admin.pengumuman.form', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->update($this->validateData($request));

        return to_route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate(['judul' => 'required|string|max:200', 'konten' => 'required|string', 'tanggal_mulai' => 'required|date', 'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai', 'is_active' => 'nullable|boolean']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
