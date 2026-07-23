<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBeritaRequest;
use App\Models\Berita;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Berita::class, 'berita');
    }

    public function index(Request $request): View
    {
        $items = Berita::when($request->search, fn ($q, $v) => $q->where('judul', 'like', "%$v%"))->latest()->paginate(10)->withQueryString();

        return view('admin.berita.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.berita.form', ['berita' => new Berita]);
    }

    public function store(StoreBeritaRequest $request): RedirectResponse
    {
        $data = $this->data($request);
        Berita::create($data);

        return to_route('admin.berita.index')->with('success', 'Berita berhasil dibuat.');
    }

    public function edit(Berita $berita): View
    {
        return view('admin.berita.form', compact('berita'));
    }

    public function update(StoreBeritaRequest $request, Berita $berita): RedirectResponse
    {
        $data = $this->data($request, $berita);
        $berita->update($data);

        return to_route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita): RedirectResponse
    {
        if ($berita->gambar) {
            Storage::disk('public')->delete($berita->gambar);
        }$berita->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }

    private function data(StoreBeritaRequest $request, ?Berita $berita = null): array
    {
        $data = $request->safe()->except('gambar');
        $data['slug'] = $this->slug($request->judul, $berita?->id);
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['is_published'] ? ($berita?->published_at ?? now()) : null;
        $data['author_id'] = $request->user()->id;
        if ($request->hasFile('gambar')) {
            if ($berita?->gambar) {
                Storage::disk('public')->delete($berita->gambar);
            }$data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

return $data;
    }

    private function slug(string $title, ?int $ignore = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 2;
        while (Berita::where('slug', $slug)->when($ignore, fn ($q) => $q->whereKeyNot($ignore))->exists()) {
            $slug = $base.'-'.$i++;
        }

return $slug;
    }
}
