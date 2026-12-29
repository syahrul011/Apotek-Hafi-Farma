<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\JamOperasional;
use App\Models\ProfilApotek;

class OperasionalController extends Controller
{
    public function index()
    {
        $profil = ProfilApotek::first();

        return view('public.operasional', [
            'jadwal' => $profil ? JamOperasional::where('profil_apotek_id', $profil->id)->get() : collect(),
            'profil' => $profil,
        ]);
    }
}
