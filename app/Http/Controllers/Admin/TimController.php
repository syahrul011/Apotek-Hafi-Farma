<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilApotek;
use App\Models\TimApoteker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TimController extends Controller
{
    private function getProfilId()
    {
        return ProfilApotek::first()?->id;
    }

    public function index()
    {
        return view('admin.tim.index', ['tim' => TimApoteker::latest()->paginate(10)]);
    }

    public function create()
    {
        return view('admin.tim.form', ['tim' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nama' => 'required|string|max:255', 'jabatan' => 'required|string|max:255', 'no_sipa' => 'nullable|string|max:100', 'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
        $data['profil_apotek_id'] = $this->getProfilId() ?? 1;
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('tim', 'public');
        }
        TimApoteker::create($data);

        return redirect()->route('admin.tim.index')->with('success', 'Tim apoteker berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin.tim.form', ['tim' => TimApoteker::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $tim = TimApoteker::findOrFail($id);
        $data = $request->validate(['nama' => 'required|string|max:255', 'jabatan' => 'required|string|max:255', 'no_sipa' => 'nullable|string|max:100', 'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
        if ($request->hasFile('foto')) {
            if ($tim->foto) {
                Storage::disk('public')->delete($tim->foto);
            } $data['foto'] = $request->file('foto')->store('tim', 'public');
        }
        $tim->update($data);

        return redirect()->route('admin.tim.index')->with('success', 'Tim apoteker berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $t = TimApoteker::findOrFail($id);
        if ($t->foto) {
            Storage::disk('public')->delete($t->foto);
        } $t->delete();

        return redirect()->route('admin.tim.index')->with('success', 'Tim apoteker berhasil dihapus.');
    }
}
