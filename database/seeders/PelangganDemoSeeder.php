<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PelangganDemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'pelanggan@haffifarma.com'],
            [
                'name' => 'Budi Santoso',
                'no_wa' => '6281234567890',
                'password' => Hash::make('password123'),
                'role' => 'pelanggan',
                'aktif' => true,
                'setuju_privasi' => true,
                'email_verified_at' => now(),
            ]
        );

        // Alamat utama: Rumah
        Address::updateOrCreate(
            [
                'user_id' => $user->id,
                'label' => 'Rumah',
            ],
            [
                'nama_penerima' => 'Budi Santoso',
                'no_wa' => '6281234567890',
                'alamat_lengkap' => 'Jl. Gerilya No. 45 RT 02/RW 04, Kelurahan Tanjung, Kec. Purwokerto Selatan, Kab. Banyumas, Jawa Tengah 53144',
                'catatan' => 'Rumah cat putih pagar hitam, sebelah minimarket',
                'is_utama' => true,
            ]
        );

        // Alamat kedua: Kantor
        Address::updateOrCreate(
            [
                'user_id' => $user->id,
                'label' => 'Kantor',
            ],
            [
                'nama_penerima' => 'Budi Santoso (Divisi Logistik)',
                'no_wa' => '6281234567890',
                'alamat_lengkap' => 'Komplek Perkantoran Graha Sudirman Blok B-3, Jl. Jend. Sudirman No. 12, Purwokerto Lor, Kec. Purwokerto Timur, Kab. Banyumas 53114',
                'catatan' => 'Titipkan di meja resepsionis lobi depan',
                'is_utama' => false,
            ]
        );
    }
}
