<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreJalurRequest;
use App\Http\Requests\Admin\UpdateJalurRequest;
use App\Models\JalurPendakian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class JalurPendakianController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(JalurPendakian::class, 'jalur');
    }

    public function index(Request $request): View
    {
        $items = JalurPendakian::query()->when($request->search, fn ($q, $v) => $q->where(fn ($x) => $x->where('nama_jalur', 'like', "%$v%")->orWhere('lokasi', 'like', "%$v%")))->latest()->paginate(10)->withQueryString();

        return view('admin.jalur.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.jalur.form', ['jalur' => new JalurPendakian]);
    }

    public function store(StoreJalurRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('foto');
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('jalur', 'public');
        } JalurPendakian::create($data);

        return to_route('admin.jalur.index')->with('success', 'Jalur berhasil ditambahkan.');
    }

    public function edit(JalurPendakian $jalur): View
    {
        return view('admin.jalur.form', compact('jalur'));
    }

    public function update(UpdateJalurRequest $request, JalurPendakian $jalur): RedirectResponse
    {
        $data = $request->safe()->except('foto');
        if ($request->hasFile('foto')) {
            if ($jalur->foto) {
                Storage::disk('public')->delete($jalur->foto);
            }$data['foto'] = $request->file('foto')->store('jalur', 'public');
        }$jalur->update($data);

        return to_route('admin.jalur.index')->with('success', 'Jalur berhasil diperbarui.');
    }

    public function destroy(JalurPendakian $jalur): RedirectResponse
    {
        if ($jalur->foto) {
            Storage::disk('public')->delete($jalur->foto);
        }$jalur->delete();

        return to_route('admin.jalur.index')->with('success','Jalur berhasil dihapus.');
    }
}
