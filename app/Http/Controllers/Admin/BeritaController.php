<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::query();
        if ($request->search) {
            $query->where('judul', 'like', '%'.$request->search.'%');
        }

        return view('admin.berita.index', ['beritas' => $query->latest('tanggal')->paginate(10)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.berita.form', ['berita' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['judul' => 'required|string|max:255', 'isi' => 'required|string', 'tanggal' => 'required|date', 'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
        $data['admin_id'] = session('admin_id');
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }
        Berita::create($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin.berita.form', ['berita' => Berita::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);
        $data = $request->validate(['judul' => 'required|string|max:255', 'isi' => 'required|string', 'tanggal' => 'required|date', 'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
        if ($request->hasFile('gambar')) {
            if ($berita->gambar) {
                Storage::disk('public')->delete($berita->gambar);
            } $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }
        $berita->update($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $b = Berita::findOrFail($id);
        if ($b->gambar) {
            Storage::disk('public')->delete($b->gambar);
        } $b->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }
}
