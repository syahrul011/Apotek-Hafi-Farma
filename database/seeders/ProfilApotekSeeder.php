<?php

namespace Database\Seeders;

use App\Models\JamOperasional;
use App\Models\Kontak;
use App\Models\ProfilApotek;
use Illuminate\Database\Seeder;

class ProfilApotekSeeder extends Seeder
{
    public function run(): void
    {
        if (ProfilApotek::count() > 0) {
            return;
        }

        $profil = ProfilApotek::create([
            'nama_apotek' => 'Apotek Hafi Farma Kembaran',
            'pemilik_apotek' => 'apt. Haidar',
            'profil' => 'Apotek Hafi Farma adalah apotek modern yang berkomitmen memberikan pelayanan kefarmasian terbaik kepada masyarakat. Didirikan dengan semangat melayani, kami hadir untuk memenuhi kebutuhan kesehatan Anda dan keluarga.',
            'visi' => 'Menjadi apotek pilihan utama masyarakat yang memberikan pelayanan kefarmasian profesional, terpercaya, dan terjangkau.',
            'misi' => "1. Menyediakan produk kesehatan berkualitas dan berlisensi resmi.\n2. Memberikan layanan konsultasi kefarmasian yang profesional.\n3. Menjaga kepercayaan pelanggan dengan integritas tinggi.\n4. Berkontribusi pada peningkatan kesehatan masyarakat sekitar.",
            'alamat' => 'Jl. KH. Ahmad Dahlan, Dusun II, Karangsari, Kec. Kembaran, Kabupaten Banyumas, Jawa Tengah 53182',
            'link_maps' => 'https://maps.google.com/maps?q=-7.404284,109.2801116',
        ]);

        $jadwal = [
            ['hari' => 'Senin', 'jam_buka' => '07:00', 'jam_tutup' => '22:00', 'libur' => false],
            ['hari' => 'Selasa', 'jam_buka' => '07:00', 'jam_tutup' => '22:00', 'libur' => false],
            ['hari' => 'Rabu', 'jam_buka' => '07:00', 'jam_tutup' => '22:00', 'libur' => false],
            ['hari' => 'Kamis', 'jam_buka' => '07:00', 'jam_tutup' => '22:00', 'libur' => false],
            ['hari' => 'Jumat', 'jam_buka' => '07:00', 'jam_tutup' => '22:00', 'libur' => false],
            ['hari' => 'Sabtu', 'jam_buka' => '07:00', 'jam_tutup' => '22:00', 'libur' => false],
            ['hari' => 'Minggu', 'jam_buka' => '07:00', 'jam_tutup' => '22:00', 'libur' => false],
        ];

        foreach ($jadwal as $j) {
            JamOperasional::create(array_merge($j, ['profil_apotek_id' => $profil->id]));
        }

        Kontak::create(['profil_apotek_id' => $profil->id, 'jenis' => 'WhatsApp', 'nilai' => '+62 899-0168-264', 'url' => 'https://wa.me/628990168264']);
        Kontak::create(['profil_apotek_id' => $profil->id, 'jenis' => 'Telepon', 'nilai' => '0899-0168-264', 'url' => 'tel:08990168264']);
        Kontak::create(['profil_apotek_id' => $profil->id, 'jenis' => 'Instagram', 'nilai' => '@apotekhafifarma', 'url' => 'https://instagram.com/apotekhafifarma']);
    }
}
