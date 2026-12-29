<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'kode_order',
        'user_id',
        'nama_penerima',
        'no_wa',
        'alamat_pengiriman',
        'catatan',
        'kode_promo',
        'metode_pengiriman',
        'ongkir',
        'metode_pembayaran',
        'status_pembayaran',
        'status',
        'subtotal',
        'diskon',
        'total_bayar',
        'bukti_pembayaran',
        'catatan_apoteker',
        'paid_at',
    ];

    protected $casts = [
        'ongkir' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'diskon' => 'decimal:2',
        'total_bayar' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getMetodePengirimanLabelAttribute(): string
    {
        return match ($this->metode_pengiriman) {
            'instan' => 'Kurir Instan Farmasi (1-2 Jam)',
            'pickup' => 'Ambil Mandiri di Apotek',
            default => ucfirst($this->metode_pengiriman),
        };
    }

    public function getMetodePembayaranLabelAttribute(): string
    {
        return match ($this->metode_pembayaran) {
            'qris' => 'QRIS Instant',
            'va' => 'Transfer Virtual Account (BCA/Mandiri/BRI)',
            'cod' => 'Bayar di Tempat (COD / Kasir Apotek)',
            default => strtoupper($this->metode_pembayaran),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'verifikasi_apoteker' => 'Verifikasi Apoteker',
            'sedang_dikemas' => 'Sedang Dikemas Higienis',
            'sedang_dikirim' => 'Dalam Pengiriman Kurir',
            'siap_diambil' => 'Siap Diambil di Apotek',
            'selesai' => 'Pesanan Selesai',
            'dibatalkan' => 'Pesanan Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'menunggu_pembayaran' => 'badge-warning',
            'verifikasi_apoteker' => 'badge-info',
            'sedang_dikemas' => 'badge-primary',
            'sedang_dikirim' => 'badge-cyan',
            'siap_diambil' => 'badge-teal',
            'selesai' => 'badge-success',
            'dibatalkan' => 'badge-danger',
            default => 'badge-secondary',
        };
    }

    public function getStatusStepIndexAttribute(): int
    {
        // 1: Dibuat, 2: Pembayaran/Verifikasi, 3: Peracikan & Pengemasan, 4: Pengiriman/Pengambilan, 5: Selesai
        return match ($this->status) {
            'menunggu_pembayaran' => 1,
            'verifikasi_apoteker' => 2,
            'sedang_dikemas' => 3,
            'sedang_dikirim', 'siap_diambil' => 4,
            'selesai' => 5,
            'dibatalkan' => 0,
            default => 1,
        };
    }

    public function isPaid(): bool
    {
        return $this->status_pembayaran === 'lunas';
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['menunggu_pembayaran', 'verifikasi_apoteker']);
    }
}
