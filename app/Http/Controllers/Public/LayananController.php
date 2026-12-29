<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use App\Models\ProfilApotek;

class LayananController extends Controller
{
    public function index()
    {
        $profil = ProfilApotek::first();
        $wa = $profil ? Kontak::where('profil_apotek_id', $profil->id)->where('jenis', 'WhatsApp')->first() : null;

        return view('public.layanan', compact('wa', 'profil'));
    }
}
