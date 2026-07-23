<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGaleriRequest;
use App\Models\Galeri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Galeri::class, 'galeri');
    }

    public function index(Request $request): View
    {
        $items = Galeri::when($request->search, fn ($q, $v) => $q->where('judul', 'like', "%$v%"))->latest()->paginate(12)->withQueryString();

        return view('admin.galeri.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.galeri.form', ['galeri' => new Galeri]);
    }

    public function store(StoreGaleriRequest $request): RedirectResponse
    {
        $paths = [];
        try {
            DB::transaction(function () use ($request, &$paths) {
                foreach ($request->file('foto') as $photo) {
                    $paths[] = $path = $photo->store('galeri', 'public');
                    Galeri::create(['judul' => $request->judul, 'deskripsi' => $request->deskripsi, 'foto' => $path, 'is_published' => true]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($paths as $path) {
                Storage::disk('public')->delete($path);
            }throw $e;
        }

        return to_route('admin.galeri.index')->with('success', count($paths).' foto berhasil diunggah.');
    }

    public function edit(Galeri $galeri): View
    {
        return view('admin.galeri.form', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri): RedirectResponse
    {
        $data = $request->validate(['judul' => 'required|string|max:200', 'deskripsi' => 'nullable|string|max:1000', 'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096']);
        if ($request->hasFile('foto')) {
            Storage::disk('public')->delete($galeri->foto);
            $data['foto'] = $request->file('foto')->store('galeri', 'public');
        }
        $galeri->update($data);

        return to_route('admin.galeri.index')->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri): RedirectResponse
    {
        Storage::disk('public')->delete($galeri->foto);
        $galeri->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}
