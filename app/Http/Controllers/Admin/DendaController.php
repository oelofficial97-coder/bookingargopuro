<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Denda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DendaController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Denda::class, 'denda');
    }

    public function index(Request $request): View
    {
        $items = Denda::when($request->search, fn ($q, $v) => $q->where('nama_denda', 'like', "%$v%"))->latest()->paginate(10)->withQueryString();

        return view('admin.denda.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.denda.form', ['denda' => new Denda]);
    }

    public function store(Request $request): RedirectResponse
    {
        Denda::create($this->data($request));

        return to_route('admin.denda.index')->with('success', 'Denda berhasil dibuat.');
    }

    public function edit(Denda $denda): View
    {
        return view('admin.denda.form', compact('denda'));
    }

    public function update(Request $request, Denda $denda): RedirectResponse
    {
        $denda->update($this->data($request));

        return to_route('admin.denda.index')->with('success', 'Denda berhasil diperbarui.');
    }

    public function destroy(Denda $denda): RedirectResponse
    {
        $denda->delete();

        return back()->with('success', 'Denda berhasil dihapus.');
    }

    private function data(Request $request): array
    {
        $data = $request->validate(['nama_denda' => 'required|string|max:200', 'nominal' => 'required|string', 'deskripsi' => 'nullable|string', 'is_active' => 'nullable|boolean']);
        $data['nominal'] = (int) preg_replace('/\D/', '', $data['nominal']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
