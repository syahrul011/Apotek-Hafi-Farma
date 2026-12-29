<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi Tunggal Apotek Hafi Farma
|--------------------------------------------------------------------------
|
| SATU-SATUNYA tempat mengedit data apotek. Nilai di sini menjadi default
| dan otomatis ditimpa (override) oleh data dari database (tabel
| profil_apoteks, jam_operasionals, kontaks, tim_apotekers, legalitas)
| bila sudah diisi melalui dashboard admin.
|
| Nilai yang belum diketahui aslinya WAJIB memakai placeholder jelas
| bertanda [ISI ...], jangan membuat data palsu.
|
*/

return [

    'nama' => 'Apotek Hafi Farma Kembaran',
    'pemilik_apotek' => 'apt. Haidar',
    'tagline' => 'Apotek & Pelayanan Kefarmasian',

    // Alamat singkat untuk bar atas + footer. Alamat lengkap di bawah.
    'alamat_singkat' => 'Jl. KH. Ahmad Dahlan, Karangsari, Kembaran, Banyumas',
    'alamat' => 'Jl. KH. Ahmad Dahlan, Dusun II, Karangsari, Kec. Kembaran, Kabupaten Banyumas, Jawa Tengah 53182',
    'link_maps' => 'https://maps.google.com/maps?q=-7.404284,109.2801116',
    // Ganti dengan URL embed "Bagikan > Sematkan peta" dari Google Maps.
    'maps_embed' => 'https://www.google.com/maps?q=-7.404284,109.2801116&output=embed',

    // Nomor WhatsApp format internasional TANPA tanda +, spasi, atau strip.
    'wa_nomor' => '628990168264',
    // Tampilan nomor yang ramah dibaca manusia.
    'wa_tampil' => '+62 899-0168-264',

    'telepon' => '0899-0168-264',
    'email' => '[ISI EMAIL APOTEK]',

    'instagram' => 'https://instagram.com/[ISI_AKUN_INSTAGRAM]',
    'facebook' => 'https://facebook.com/[ISI_AKUN_FACEBOOK]',
    'tiktok' => 'https://tiktok.com/@[ISI_AKUN_TIKTOK]',

    // Legalitas. Jangan menulis "BPOM" sebagai izin apotek.
    'sia' => '[ISI NOMOR SIA ASLI]',
    'apoteker_nama' => '[ISI NAMA APOTEKER PENANGGUNG JAWAB, contoh: apt. Nama Lengkap, S.Farm.]',
    'apoteker_jabatan' => 'Apoteker Penanggung Jawab (APA)',
    'apoteker_sipa' => '[ISI NOMOR SIPA APOTEKER]',

    /*
    | Jam operasional per hari. Format 24 jam "HH:MM".
    | 'tutup' => true berarti apotek libur pada hari itu.
    */
    'jam' => [
        'Senin' => ['buka' => '07:00', 'tutup' => '22:00', 'libur' => false],
        'Selasa' => ['buka' => '07:00', 'tutup' => '22:00', 'libur' => false],
        'Rabu' => ['buka' => '07:00', 'tutup' => '22:00', 'libur' => false],
        'Kamis' => ['buka' => '07:00', 'tutup' => '22:00', 'libur' => false],
        'Jumat' => ['buka' => '07:00', 'tutup' => '22:00', 'libur' => false],
        'Sabtu' => ['buka' => '07:00', 'tutup' => '22:00', 'libur' => false],
        'Minggu' => ['buka' => '07:00', 'tutup' => '22:00', 'libur' => false],
    ],
    // Ringkasan jam untuk bar atas / footer.
    'jam_ringkas' => 'Setiap Hari 07.00–22.00 WIB',

    // Kategori yang BOLEH tampil di situs publik. "Obat Keras (Resep)"
    // sengaja TIDAK dicantumkan dan tidak dipromosikan.
    'kategori_publik' => [
        'Obat Bebas',
        'Suplemen & Vitamin',
        'Alat Kesehatan',
        'Produk Bayi & Anak',
        'Perawatan Pribadi',
    ],

    'disclaimer' => 'Informasi di website ini tidak menggantikan konsultasi dengan tenaga kesehatan.',
];
