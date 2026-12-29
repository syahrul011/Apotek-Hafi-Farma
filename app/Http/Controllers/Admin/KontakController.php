<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use App\Models\ProfilApotek;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    private function getProfilId()
    {
        return ProfilApotek::first()?->id;
    }

    public function index()
    {
        return view('admin.kontak.index', ['kontaks' => Kontak::all()]);
    }

    public function create()
    {
        return view('admin.kontak.form', ['kontak' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['jenis' => 'required|string|max:50', 'nilai' => 'required|string|max:255', 'url' => 'nullable|string|max:500']);
        $data['profil_apotek_id'] = $this->getProfilId() ?? 1;
        Kontak::create($data);

        return redirect()->route('admin.kontak.index')->with('success', 'Kontak berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin.kontak.form', ['kontak' => Kontak::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        Kontak::findOrFail($id)->update($request->validate(['jenis' => 'required|string|max:50', 'nilai' => 'required|string|max:255', 'url' => 'nullable|string|max:500']));

        return redirect()->route('admin.kontak.index')->with('success', 'Kontak berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Kontak::findOrFail($id)->delete();

        return redirect()->route('admin.kontak.index')->with('success', 'Kontak berhasil dihapus.');
    }
}
