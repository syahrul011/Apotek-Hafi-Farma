<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromoController extends Controller
{
    public function index(Request $request)
    {
        $query = Promo::query();
        if ($request->search) {
            $query->where('judul', 'like', '%'.$request->search.'%');
        }

        return view('admin.promo.index', ['promos' => $query->latest('tgl_mulai')->paginate(10)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.promo.form', ['promo' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['judul' => 'required|string|max:255', 'deskripsi' => 'nullable|string', 'tgl_mulai' => 'nullable|date', 'tgl_selesai' => 'nullable|date|after_or_equal:tgl_mulai', 'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
        $data['admin_id'] = session('admin_id');
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('promo', 'public');
        }
        Promo::create($data);

        return redirect()->route('admin.promo.index')->with('success', 'Promo berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin.promo.form', ['promo' => Promo::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $promo = Promo::findOrFail($id);
        $data = $request->validate(['judul' => 'required|string|max:255', 'deskripsi' => 'nullable|string', 'tgl_mulai' => 'nullable|date', 'tgl_selesai' => 'nullable|date', 'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
        if ($request->hasFile('gambar')) {
            if ($promo->gambar) {
                Storage::disk('public')->delete($promo->gambar);
            } $data['gambar'] = $request->file('gambar')->store('promo', 'public');
        }
        $promo->update($data);

        return redirect()->route('admin.promo.index')->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $p = Promo::findOrFail($id);
        if ($p->gambar) {
            Storage::disk('public')->delete($p->gambar);
        } $p->delete();

        return redirect()->route('admin.promo.index')->with('success', 'Promo berhasil dihapus.');
    }
}
