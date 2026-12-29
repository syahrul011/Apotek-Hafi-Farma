<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class JamOperasional extends Model
{
    protected $table = 'jam_operasionals';
    protected $fillable = ['profil_apotek_id', 'hari', 'jam_buka', 'jam_tutup', 'libur', 'keterangan'];
    protected $casts = ['libur' => 'boolean'];
    public function profil() { return $this->belongsTo(ProfilApotek::class, 'profil_apotek_id'); }
}