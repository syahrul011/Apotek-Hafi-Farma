<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JamOperasional;
use Illuminate\Http\Request;

class JamOperasionalController extends Controller
{
    public function index()
    {
        return view('admin.jam.index', ['jadwal' => JamOperasional::all()]);
    }

    public function edit($id)
    {
        return view('admin.jam.form', ['jam' => JamOperasional::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate(['jam_buka' => 'nullable|string', 'jam_tutup' => 'nullable|string', 'libur' => 'nullable|boolean', 'keterangan' => 'nullable|string|max:255']);
        $data['libur'] = $request->has('libur') ? 1 : 0;
        JamOperasional::findOrFail($id)->update($data);

        return redirect()->route('admin.jam.index')->with('success', 'Jam operasional berhasil diperbarui.');
    }
}
