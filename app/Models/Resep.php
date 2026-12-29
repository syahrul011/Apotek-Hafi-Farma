<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    use HasFactory;

    protected $table = 'reseps';

    protected $fillable = [
        'kode_resep',
        'nama_pasien',
        'no_whatsapp',
        'usia',
        'alamat',
        'catatan',
        'foto_resep',
        'status',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'Menunggu Verifikasi',
            'disetujui' => 'Disetujui Apoteker',
            'ditolak' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'adm-badge-yellow',
            'disetujui' => 'adm-badge-green',
            'ditolak' => 'adm-badge-red',
            default => 'adm-badge-blue',
        };
    }
}
