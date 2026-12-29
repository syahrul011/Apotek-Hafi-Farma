<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    protected $table = 'kontaks';
    protected $fillable = ['profil_apotek_id', 'jenis', 'nilai', 'url'];
    public function profil() { return $this->belongsTo(ProfilApotek::class, 'profil_apotek_id'); }
}