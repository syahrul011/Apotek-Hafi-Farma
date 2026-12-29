<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Produk extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'produks';

    protected $fillable = [
        'kategori_produk_id',
        'admin_id',
        'nama_produk',
        'slug',
        'deskripsi',
        'harga',
        'gambar',
        'image_path',
        'image_alt',
        'image_source_url',
        'tersedia',
        'stok',
        'kemasan',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($produk) {
            if (empty($produk->slug) && ! empty($produk->nama_produk)) {
                $baseSlug = Str::slug($produk->nama_produk);
                $slug = $baseSlug;
                $count = 1;
                while (static::where('slug', $slug)->where('id', '!=', $produk->id ?? 0)->exists()) {
                    $slug = $baseSlug.'-'.$count++;
                }
                $produk->slug = $slug;
            }
        });
    }

    public function getGambarAttribute($value): ?string
    {
        return $value ?: ($this->attributes['image_path'] ?? null);
    }

    public function getImagePathAttribute($value): ?string
    {
        return $value ?: ($this->attributes['gambar'] ?? null);
    }

    public function getImageAltAttribute($value): string
    {
        return $value ?: ($this->attributes['nama_produk'] ?? 'Foto Produk Apotek Hafi Farma');
    }

    protected $casts = [
        'tersedia' => 'boolean',
        'harga' => 'decimal:2',
        'stok' => 'integer',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_produk_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getRataRataRatingAttribute(): float
    {
        return (float) round($this->reviews()->avg('rating') ?? 5.0, 1);
    }

    /**
     * Cek apakah produk boleh dibeli langsung melalui keranjang belanja online.
     * Obat Keras / Resep Dokter DILARANG dijual melalui keranjang.
     */
    public function isBolehDijualOnline(): bool
    {
        if (! $this->kategori) {
            $this->load('kategori');
        }

        if (! $this->kategori) {
            return false;
        }

        $namaKategori = strtolower($this->kategori->nama_kategori);

        if (str_contains($namaKategori, 'keras') || str_contains($namaKategori, 'resep')) {
            return false;
        }

        return true;
    }

    /**
     * Cek apakah stok produk habis atau tidak tersedia.
     */
    public function isStokHabis(): bool
    {
        return ! $this->tersedia || $this->stok <= 0;
    }
}
