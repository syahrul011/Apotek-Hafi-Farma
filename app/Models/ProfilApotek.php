<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilApotek extends Model
{
    protected $table = 'profil_apoteks';

    protected $fillable = ['nama_apotek', 'pemilik_apotek', 'profil', 'visi', 'misi', 'alamat', 'link_maps', 'logo'];

    public function timApotekers()
    {
        return $this->hasMany(TimApoteker::class, 'profil_apotek_id');
    }

    public function legalitas()
    {
        return $this->hasMany(Legalita::class, 'profil_apotek_id');
    }

    public function jamOperasionals()
    {
        return $this->hasMany(JamOperasional::class, 'profil_apotek_id');
    }

    public function kontaks()
    {
        return $this->hasMany(Kontak::class, 'profil_apotek_id');
    }
}
