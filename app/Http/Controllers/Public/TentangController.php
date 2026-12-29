<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Legalita;
use App\Models\ProfilApotek;
use App\Models\TimApoteker;

class TentangController extends Controller
{
    public function index()
    {
        $profil = ProfilApotek::first();

        return view('public.tentang', [
            'profil' => $profil,
            'tim' => $profil ? TimApoteker::where('profil_apotek_id', $profil->id)->get() : collect(),
            'legalitas' => $profil ? Legalita::where('profil_apotek_id', $profil->id)->get() : collect(),
        ]);
    }
}
