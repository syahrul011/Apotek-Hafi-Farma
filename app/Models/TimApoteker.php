<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TimApoteker extends Model
{
    protected $table = 'tim_apotekers';
    protected $fillable = ['profil_apotek_id', 'nama', 'jabatan', 'no_sipa', 'foto'];
    public function profil() { return $this->belongsTo(ProfilApotek::class, 'profil_apotek_id'); }
}