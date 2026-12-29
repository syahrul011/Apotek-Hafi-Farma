<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resep;
use Illuminate\Http\Request;

class ResepController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $query = Resep::latest();

        if ($status) {
            $query->where('status', $status);
        }

        $reseps = $query->paginate(15)->withQueryString();

        $counts = [
            'semua' => Resep::count(),
            'menunggu' => Resep::where('status', 'menunggu')->count(),
            'disetujui' => Resep::where('status', 'disetujui')->count(),
            'ditolak' => Resep::where('status', 'ditolak')->count(),
        ];

        return view('admin.resep.index', compact('reseps', 'counts', 'status'));
    }

    public function show(Resep $resep)
    {
        return view('admin.resep.show', compact('resep'));
    }

    public function updateStatus(Request $request, Resep $resep)
    {
        $request->validate([
            'status' => ['required', 'in:menunggu,disetujui,ditolak'],
        ]);

        $resep->update(['status' => $request->status]);

        return back()->with('success', 'Status resep '.$resep->kode_resep.' berhasil diperbarui.');
    }
}
