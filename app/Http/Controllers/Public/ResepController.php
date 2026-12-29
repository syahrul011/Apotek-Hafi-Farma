<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use App\Models\Resep;
use Illuminate\Http\Request;

class ResepController extends Controller
{
    public function index()
    {
        return view('public.resep.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'no_whatsapp' => 'required|string|max:20',
            'foto_resep' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'nama_pasien.required' => 'Nama pasien wajib diisi.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'foto_resep.max' => 'Ukuran file resep maksimal 5MB.',
        ]);

        $kodeResep = 'RSP-'.strtoupper(substr(md5(time()), 0, 6));

        // Simpan foto resep jika ada
        $fotoPath = null;
        if ($request->hasFile('foto_resep')) {
            $fotoPath = $request->file('foto_resep')->store('resep', 'public');
        }

        // Simpan ke database
        Resep::create([
            'kode_resep' => $kodeResep,
            'nama_pasien' => $request->nama_pasien,
            'no_whatsapp' => $request->no_whatsapp,
            'usia' => $request->usia,
            'alamat' => $request->alamat,
            'catatan' => $request->catatan,
            'foto_resep' => $fotoPath,
        ]);

        // Ambil nomor WA apotek dari database (bukan hardcoded)
        $waNumber = $this->getApotekWaNumber();

        // Format WhatsApp message
        $waMessage = "Halo Apoteker Hafi Farma, saya ingin tebus resep dokter:\n\n"
            ."• Kode Resep: {$kodeResep}\n"
            ."• Nama Pasien: {$request->nama_pasien}\n"
            .'• Usia/Tgl Lahir: '.($request->usia ?? '-')."\n"
            ."• No. WA: {$request->no_whatsapp}\n"
            .'• Catatan/Alergi: '.($request->catatan ?? 'Tidak ada')."\n\n"
            .'Mohon dikonfirmasi ketersediaan dan rincian harga obatnya. Terima kasih.';

        $waUrl = "https://wa.me/{$waNumber}?text=".urlencode($waMessage);

        return redirect()->away($waUrl);
    }

    /**
     * Ambil nomor WhatsApp apotek dari database.
     */
    protected function getApotekWaNumber(): string
    {
        $wa = Kontak::where('jenis', 'WhatsApp')->first();

        if ($wa && $wa->url) {
            return preg_replace('/[^0-9]/', '', str_replace('https://wa.me/', '', $wa->url));
        }

        if ($wa && $wa->nilai) {
            $nomor = preg_replace('/[^0-9]/', '', $wa->nilai);

            return str_starts_with($nomor, '0') ? '62'.substr($nomor, 1) : $nomor;
        }

        return '628990168264';
    }
}
