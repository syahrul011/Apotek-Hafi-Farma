<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    protected $table = 'artikels';
    protected $fillable = ['admin_id', 'judul', 'isi', 'gambar', 'tanggal'];
    protected $casts = ['tanggal' => 'date'];
    public function admin() { return $this->belongsTo(Admin::class, 'admin_id'); }
}