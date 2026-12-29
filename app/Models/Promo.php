<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $table = 'promos';

    protected $fillable = [
        'admin_id',
        'judul',
        'kode_promo',
        'deskripsi',
        'diskon_nominal',
        'diskon_persen',
        'min_belanja',
        'aktif',
        'tgl_mulai',
        'tgl_selesai',
        'gambar',
    ];

    protected $casts = [
        'tgl_mulai' => 'date',
        'tgl_selesai' => 'date',
        'diskon_nominal' => 'decimal:2',
        'diskon_persen' => 'integer',
        'min_belanja' => 'decimal:2',
        'aktif' => 'boolean',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    /**
     * Hitung nilai potongan diskon dari subtotal belanja.
     */
    public function hitungDiskon(float $subtotal): float
    {
        if (! $this->aktif) {
            return 0.0;
        }

        if ($this->min_belanja > 0 && $subtotal < $this->min_belanja) {
            return 0.0;
        }

        if ($this->tgl_mulai && today()->lt($this->tgl_mulai)) {
            return 0.0;
        }

        if ($this->tgl_selesai && today()->gt($this->tgl_selesai)) {
            return 0.0;
        }

        if ($this->diskon_persen > 0) {
            return round(($this->diskon_persen / 100) * $subtotal, 2);
        }

        return min((float) $this->diskon_nominal, $subtotal);
    }
}
