<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\JamOperasional;
use App\Models\Kontak;
use App\Models\ProfilApotek;

class KontakController extends Controller
{
    public function index()
    {
        $profil = ProfilApotek::first();

        return view('public.kontak', [
            'profil' => $profil,
            'kontaks' => $profil ? Kontak::where('profil_apotek_id', $profil->id)->get() : collect(),
            'jadwal' => $profil ? JamOperasional::where('profil_apotek_id', $profil->id)->orderBy('id')->get() : collect(),
        ]);
    }
}
