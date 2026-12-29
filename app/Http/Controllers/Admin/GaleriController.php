<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index(Request $request)
    {
        $query = Galeri::query();
        if ($request->search) {
            $query->where('judul', 'like', '%'.$request->search.'%');
        }

        return view('admin.galeri.index', ['galeris' => $query->latest('tanggal')->paginate(12)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.galeri.form', ['galeri' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['judul' => 'required|string|max:255', 'file_foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120', 'tanggal' => 'required|date']);
        $data['admin_id'] = session('admin_id');
        $data['file_foto'] = $request->file('file_foto')->store('galeri', 'public');
        Galeri::create($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin.galeri.form', ['galeri' => Galeri::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);
        $data = $request->validate(['judul' => 'required|string|max:255', 'file_foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', 'tanggal' => 'required|date']);
        if ($request->hasFile('file_foto')) {
            if ($galeri->file_foto) {
                Storage::disk('public')->delete($galeri->file_foto);
            } $data['file_foto'] = $request->file('file_foto')->store('galeri', 'public');
        }
        $galeri->update($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $g = Galeri::findOrFail($id);
        if ($g->file_foto) {
            Storage::disk('public')->delete($g->file_foto);
        } $g->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil dihapus.');
    }
}
