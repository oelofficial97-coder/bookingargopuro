<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KontakController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Kontak::class, 'kontak');
    }

    public function index(Request $request): View
    {
        $items = Kontak::when($request->search, fn ($q, $v) => $q->where(fn ($x) => $x->where('nama', 'like', "%$v%")->orWhere('email', 'like', "%$v%")))->latest()->paginate(10)->withQueryString();

        return view('admin.kontak.index', compact('items'));
    }

    public function show(Kontak $kontak): View
    {
        if ($kontak->is_active) {
            $kontak->update(['is_active' => false]);
        }

return view('admin.kontak.show', compact('kontak'));
    }

    public function destroy(Kontak $kontak): RedirectResponse
    {
        $kontak->delete();

        return to_route('admin.kontak.index')->with('success', 'Pesan berhasil dihapus.');
    }
}
