<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Legalita;
use App\Models\ProfilApotek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LegalitasController extends Controller
{
    private function getProfilId()
    {
        return ProfilApotek::first()?->id;
    }

    public function index()
    {
        return view('admin.legalitas.index', ['legalitas' => Legalita::latest()->paginate(10)]);
    }

    public function create()
    {
        return view('admin.legalitas.form', ['legalita' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nama_dokumen' => 'required|string|max:255', 'nomor' => 'nullable|string|max:255', 'file_dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120']);
        $data['profil_apotek_id'] = $this->getProfilId() ?? 1;
        if ($request->hasFile('file_dokumen')) {
            $data['file_dokumen'] = $request->file('file_dokumen')->store('legalitas', 'public');
        }
        Legalita::create($data);

        return redirect()->route('admin.legalitas.index')->with('success', 'Dokumen legalitas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin.legalitas.form', ['legalita' => Legalita::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $l = Legalita::findOrFail($id);
        $data = $request->validate(['nama_dokumen' => 'required|string|max:255', 'nomor' => 'nullable|string|max:255', 'file_dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120']);
        if ($request->hasFile('file_dokumen')) {
            if ($l->file_dokumen) {
                Storage::disk('public')->delete($l->file_dokumen);
            } $data['file_dokumen'] = $request->file('file_dokumen')->store('legalitas', 'public');
        }
        $l->update($data);

        return redirect()->route('admin.legalitas.index')->with('success', 'Dokumen legalitas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $l = Legalita::findOrFail($id);
        if ($l->file_dokumen) {
            Storage::disk('public')->delete($l->file_dokumen);
        } $l->delete();

        return redirect()->route('admin.legalitas.index')->with('success', 'Dokumen legalitas berhasil dihapus.');
    }
}
