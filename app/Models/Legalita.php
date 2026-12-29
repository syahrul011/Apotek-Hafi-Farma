<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Legalita extends Model
{
    protected $table = 'legalitas';
    protected $fillable = ['profil_apotek_id', 'nama_dokumen', 'nomor', 'file_dokumen'];
    public function profil() { return $this->belongsTo(ProfilApotek::class, 'profil_apotek_id'); }
}