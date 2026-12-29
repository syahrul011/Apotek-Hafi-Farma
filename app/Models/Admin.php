<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $fillable = ['nama', 'username', 'password'];
    protected $hidden = ['password'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function produks() { return $this->hasMany(Produk::class, 'admin_id'); }
    public function artikels() { return $this->hasMany(Artikel::class, 'admin_id'); }
    public function faqs() { return $this->hasMany(Faq::class, 'admin_id'); }
    public function beritas() { return $this->hasMany(Berita::class, 'admin_id'); }
    public function promos() { return $this->hasMany(Promo::class, 'admin_id'); }
    public function galeris() { return $this->hasMany(Galeri::class, 'admin_id'); }
}