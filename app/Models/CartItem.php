<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $table = 'cart_items';

    protected $fillable = [
        'cart_id',
        'produk_id',
        'qty',
        'harga_saat_ditambah',
    ];

    protected $casts = [
        'qty' => 'integer',
        'harga_saat_ditambah' => 'decimal:2',
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function getSubtotalAttribute(): float
    {
        $harga = $this->produk ? (float) $this->produk->harga : 0;
        return $harga * $this->qty;
    }

    public function hasPriceChanged(): bool
    {
        if (!$this->produk || $this->harga_saat_ditambah === null) {
            return false;
        }

        return (float) $this->produk->harga !== (float) $this->harga_saat_ditambah;
    }

    public function isStockInsufficient(): bool
    {
        if (!$this->produk || !$this->produk->tersedia) {
            return true;
        }

        return $this->produk->stok < $this->qty;
    }
}
