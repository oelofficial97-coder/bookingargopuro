<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Syarat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SyaratController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Syarat::class, 'syarat');
    }

    public function index(Request $request): View
    {
        $items = Syarat::when($request->search, fn ($q, $v) => $q->where('judul', 'like', "%$v%"))->orderBy('urutan')->paginate(10)->withQueryString();

        return view('admin.syarat.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.syarat.form', ['syarat' => new Syarat]);
    }

    public function store(Request $request): RedirectResponse
    {
        Syarat::create($this->data($request));

        return to_route('admin.syarat.index')->with('success', 'Syarat berhasil dibuat.');
    }

    public function edit(Syarat $syarat): View
    {
        return view('admin.syarat.form', compact('syarat'));
    }

    public function update(Request $request, Syarat $syarat): RedirectResponse
    {
        $syarat->update($this->data($request));

        return to_route('admin.syarat.index')->with('success', 'Syarat berhasil diperbarui.');
    }

    public function destroy(Syarat $syarat): RedirectResponse
    {
        $syarat->delete();

        return back()->with('success', 'Syarat berhasil dihapus.');
    }

    private function data(Request $request): array
    {
        $data = $request->validate(['judul' => 'required|string|max:200', 'deskripsi' => 'required|string', 'urutan' => 'nullable|integer|min:0', 'is_active' => 'nullable|boolean']);
        $data['is_active'] = $request->boolean('is_active');
        $data['urutan'] = $data['urutan'] ?? 0;

        return $data;
    }
}
