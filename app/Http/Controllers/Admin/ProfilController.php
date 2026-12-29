<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilApotek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        $profil = ProfilApotek::firstOrCreate([], ['nama_apotek' => 'Apotek Hafi Farma']);

        return view('admin.profil.index', compact('profil'));
    }

    public function update(Request $request, $id)
    {
        $profil = ProfilApotek::findOrFail($id);
        $data = $request->validate([
            'nama_apotek' => 'required|string|max:255',
            'pemilik_apotek' => 'nullable|string|max:255',
            'profil' => 'nullable|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'alamat' => 'nullable|string',
            'link_maps' => 'nullable|url',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:1024',
        ], ['nama_apotek.required' => 'Nama apotek wajib diisi.']);
        if ($request->hasFile('logo')) {
            if ($profil->logo) {
                Storage::disk('public')->delete($profil->logo);
            }
            $data['logo'] = $request->file('logo')->store('profil', 'public');
        }
        $profil->update($data);

        return redirect()->route('admin.profil.index')->with('success', 'Profil apotek berhasil diperbarui.');
    }
}
