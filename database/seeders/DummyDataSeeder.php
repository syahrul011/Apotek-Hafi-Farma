<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;
use App\Models\KategoriProduk;
use App\Models\Artikel;
use App\Models\Faq;
use App\Models\Promo;
use App\Models\Galeri;
use App\Models\ProfilApotek;
use App\Models\TimApoteker;
use App\Models\Legalita;
use App\Models\Admin;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::first();
        $adminId = $admin ? $admin->id : null;
        $profil = ProfilApotek::first();

        // 1. KATEGORI & PRODUK
        $katBebas = KategoriProduk::where('nama_kategori', 'Obat Bebas')->first();
        $katKeras = KategoriProduk::where('nama_kategori', 'Obat Keras')->first();
        $katAlkes = KategoriProduk::where('nama_kategori', 'Alat Kesehatan')->first();
        $katSuplemen = KategoriProduk::where('nama_kategori', 'Suplemen & Vitamin')->first();
        $katBayi = KategoriProduk::where('nama_kategori', 'Produk Bayi')->first();
        $katPerawatan = KategoriProduk::where('nama_kategori', 'Perawatan Pribadi')->first();

        $produkData = [
            // Obat Bebas
            [
                'kategori_produk_id' => $katBebas?->id,
                'nama_produk' => 'Paracetamol 500 mg Strip 10 Kaplet',
                'deskripsi' => 'Meringankan rasa sakit seperti sakit kepala, sakit gigi, dan menurunkan demam pada dewasa maupun anak-anak. Dosis: Dewasa 1-2 kaplet 3-4 kali sehari.',
                'harga' => 6500,
                'tersedia' => true,
            ],
            [
                'kategori_produk_id' => $katBebas?->id,
                'nama_produk' => 'Panadol Extra Paracetamol + Caffeine 10 Kaplet',
                'deskripsi' => 'Efektif meredakan sakit kepala membandel dan sakit gigi. Mengandung Paracetamol 500mg dan Caffeine 65mg untuk efek analgesik yang lebih kuat.',
                'harga' => 15500,
                'tersedia' => true,
            ],
            [
                'kategori_produk_id' => $katBebas?->id,
                'nama_produk' => 'Promag Tablet Kunyah Strip 10 Tablet',
                'deskripsi' => 'Meredakan gejala sakit maag akibat kelebihan asam lambung seperti perih, mual, dan kembung. Mengandung Hydrotalcite dan Magnesium Hydroxide.',
                'harga' => 11000,
                'tersedia' => true,
            ],
            [
                'kategori_produk_id' => $katBebas?->id,
                'nama_produk' => 'Bodrex Flu & Batuk Berdahak PE 4 Kaplet',
                'deskripsi' => 'Meredakan gejala flu seperti demam, hidung tersumbat, dan batuk berdahak dengan formula kerja cepat.',
                'harga' => 4500,
                'tersedia' => true,
            ],

            // Obat Keras (Wajib Resep)
            [
                'kategori_produk_id' => $katKeras?->id,
                'nama_produk' => 'Amoxicillin 500 mg Strip 10 Kaplet (Resep Dokter)',
                'deskripsi' => '[WAJIB RESEP DOKTER] Antibiotik golongan penisilin untuk mengatasi infeksi bakteri pada saluran pernapasan, saluran kemih, dan kulit. Wajib dihabiskan sesuai anjuran.',
                'harga' => 12500,
                'tersedia' => true,
            ],
            [
                'kategori_produk_id' => $katKeras?->id,
                'nama_produk' => 'Asam Mefenamat 500 mg Strip 10 Kaplet (Resep Dokter)',
                'deskripsi' => '[WAJIB RESEP DOKTER] Anti-inflamasi non-steroid (OAINS) untuk meredakan nyeri ringan hingga sedang seperti sakit gigi, dismenore, dan nyeri pasca operasi.',
                'harga' => 8500,
                'tersedia' => true,
            ],
            [
                'kategori_produk_id' => $katKeras?->id,
                'nama_produk' => 'Omeprazole 20 mg Strip 10 Kapsul (Resep Dokter)',
                'deskripsi' => '[WAJIB RESEP DOKTER] Penghambat pompa proton (PPI) untuk mengatasi tukak lambung, penyakit refluks gastroesofagus (GERD), dan sindrom Zollinger-Ellison.',
                'harga' => 14000,
                'tersedia' => true,
            ],
            [
                'kategori_produk_id' => $katKeras?->id,
                'nama_produk' => 'Cataflam Kalium Diklofenak 50 mg Strip 10 Tablet',
                'deskripsi' => '[WAJIB RESEP DOKTER] Pengurang nyeri dan peradangan akut akibat trauma, rematik, gout, serta nyeri sesudah operasi.',
                'harga' => 89000,
                'tersedia' => true,
            ],

            // Suplemen & Vitamin
            [
                'kategori_produk_id' => $katSuplemen?->id,
                'nama_produk' => 'Enervon-C Multivitamin Strip 4 Tablet',
                'deskripsi' => 'Kombinasi Vitamin C 500mg dan Vitamin B Kompleks untuk membantu memelihara daya tahan tubuh serta membantu pemulihan stamina tubuh setelah sakit.',
                'harga' => 8000,
                'tersedia' => true,
            ],
            [
                'kategori_produk_id' => $katSuplemen?->id,
                'nama_produk' => 'CDR Effervescent Jeruk Tube 10 Tablet',
                'deskripsi' => 'Suplemen kalsium, Vitamin D, Vitamin C, dan Vitamin B6 untuk menjaga kesehatan tulang dan gigi serta mencukupi kebutuhan kalsium harian.',
                'harga' => 47000,
                'tersedia' => true,
            ],
            [
                'kategori_produk_id' => $katSuplemen?->id,
                'nama_produk' => 'Imboost Force Strip 10 Kaplet Salut Selaput',
                'deskripsi' => 'Suplemen imunomodulator dengan ekstrak Echinacea purpurea dan Zinc Picolinate untuk memperkuat sistem imun tubuh melawan virus dan bakteri.',
                'harga' => 85000,
                'tersedia' => true,
            ],
            [
                'kategori_produk_id' => $katSuplemen?->id,
                'nama_produk' => 'Blackmores Fish Oil 1000 mg Odourless 30 Kapsul',
                'deskripsi' => 'Sumber alami Omega-3 untuk membantu menjaga kesehatan jantung, fungsi otak, dan kesehatan sendi tanpa bau amis.',
                'harga' => 98000,
                'tersedia' => true,
            ],

            // Alat Kesehatan
            [
                'kategori_produk_id' => $katAlkes?->id,
                'nama_produk' => 'Tensimeter Digital Lengan Omron HEM-7120',
                'deskripsi' => 'Tensimeter digital akurat dan mudah digunakan untuk memantau tekanan darah mandiri di rumah. Dilengkapi indikator hipertensi dan manset nyaman.',
                'harga' => 450000,
                'tersedia' => true,
            ],
            [
                'kategori_produk_id' => $katAlkes?->id,
                'nama_produk' => 'Termometer Digital Fleksibel Onemed',
                'deskripsi' => 'Pengukur suhu tubuh digital cepat dengan ujung lembut fleksibel. Akurasi tinggi ±0.1°C dengan alarm bunyi saat suhu terukur.',
                'harga' => 32000,
                'tersedia' => true,
            ],
            [
                'kategori_produk_id' => $katAlkes?->id,
                'nama_produk' => 'Masker Medis 3-Ply Earloop Box 50 Pcs',
                'deskripsi' => 'Masker bedah 3 lapis berizin Kemenkes RI dengan efisiensi filtrasi bakteri (BFE) 99%, nyaman dipakai bernapas dan lembut di kulit.',
                'harga' => 28000,
                'tersedia' => true,
            ],

            // Produk Bayi & Perawatan
            [
                'kategori_produk_id' => $katBayi?->id,
                'nama_produk' => 'Minyak Telon My Baby Plus Protection 90 ml',
                'deskripsi' => 'Menghangatkan tubuh si kecil dan melindungi dari gigitan nyamuk hingga 8 jam. Mengandung minyak sereh dan chamomile.',
                'harga' => 24500,
                'tersedia' => true,
            ],
            [
                'kategori_produk_id' => $katPerawatan?->id,
                'nama_produk' => 'Betadine Antiseptic Solution 30 ml',
                'deskripsi' => 'Antiseptik luka mengandung Povidone Iodine 10% untuk mencegah infeksi pada luka iris, lecet, dan luka bakar ringan.',
                'harga' => 26000,
                'tersedia' => true,
            ],
            [
                'kategori_produk_id' => $katPerawatan?->id,
                'nama_produk' => 'Hansaplast Plester Kain Elastis 10 Lembar',
                'deskripsi' => 'Plester luka elastis berpori yang melindungi luka dari kotoran dan bakteri, tidak mudah lepas saat bergerak aktif.',
                'harga' => 8500,
                'tersedia' => true,
            ],
        ];

        foreach ($produkData as $p) {
            Produk::updateOrCreate(
                ['nama_produk' => $p['nama_produk']],
                array_merge($p, ['admin_id' => $adminId])
            );
        }

        // 2. ARTIKEL EDUKASI KESEHATAN
        $artikels = [
            [
                'judul' => 'Cara Aman Membaca Aturan Pakai dan Dosis Obat dari Apoteker',
                'isi' => "Memahami aturan pakai obat sangat penting agar pengobatan berjalan efektif dan aman. Perhatikan label obat, apakah diminum sebelum atau sesudah makan. Obat maag umumnya diminum 30 menit sebelum makan, sementara obat anti nyeri sebaiknya diminum setelah makan untuk menghindari iritasi lambung. Jika ada keraguan mengenai dosis, jangan ragu untuk berkonsultasi langsung dengan apoteker kami di Apotek Hafi Farma.",
                'tanggal' => now()->subDays(2)->format('Y-m-d'),
                'admin_id' => $adminId,
            ],
            [
                'judul' => 'Kenali Bahaya Menghentikan Antibiotik Sebelum Waktunya',
                'isi' => "Antibiotik harus dihabiskan sesuai resep dokter meskipun gejala penyakit sudah membaik. Menghentikan konsumsi antibiotik di tengah jalan dapat menyebabkan bakteri menjadi kebal (resistensi antibiotik). Akibatnya, infeksi di masa depan akan lebih sulit diobati dan membutuhkan antibiotik dengan tingkatan yang lebih tinggi.",
                'tanggal' => now()->subDays(5)->format('Y-m-d'),
                'admin_id' => $adminId,
            ],
            [
                'judul' => 'Tips Menyimpan Obat di Rumah agar Tetap Efektif dan Aman',
                'isi' => "Simpanlah obat pada suhu ruangan (15-25°C), jauh dari paparan sinar matahari langsung dan kelembapan tinggi. Hindari menyimpan obat di kamar mandi atau di dalam mobil. Selalu periksa tanggal kedaluwarsa secara berkala dan jauhkan dari jangkauan anak-anak.",
                'tanggal' => now()->subDays(10)->format('Y-m-d'),
                'admin_id' => $adminId,
            ],
        ];

        foreach ($artikels as $art) {
            Artikel::updateOrCreate(['judul' => $art['judul']], $art);
        }

        // 3. FAQS
        $faqs = [
            [
                'pertanyaan' => 'Apakah Apotek Hafi Farma menyediakan layanan tebus resep dokter?',
                'jawaban' => 'Ya, kami melayani penebusan resep dokter resmi baik secara langsung di apotek maupun pemesanan via WhatsApp. Apoteker kami akan memverifikasi keabsahan resep dan ketersediaan obat sebelum disiapkan.',
            ],
            [
                'pertanyaan' => 'Bagaimana cara berkonsultasi mengenai obat dengan apoteker?',
                'jawaban' => 'Anda dapat berkonsultasi secara tatap muka di apotek atau secara online melalui tombol WhatsApp yang tersedia di website kami tanpa dipungut biaya tambahan.',
            ],
            [
                'pertanyaan' => 'Apakah semua produk obat dijamin asli dan terdaftar BPOM?',
                'jawaban' => 'Semua obat, vitamin, dan alat kesehatan di Apotek Hafi Farma 100% asli, diperoleh langsung dari Pedagang Besar Farmasi (PBF) resmi berizin dan telah terdaftar di BPOM serta Kemenkes RI.',
            ],
            [
                'pertanyaan' => 'Bagaimana ketentuan pembelian obat keras dengan tanda lingkaran merah K?',
                'jawaban' => 'Obat dengan tanda lingkaran merah (Keras/Etiket Biru-Merah) hanya dapat dilayani dengan resep dokter yang sah demi keselamatan dan keamanan terapi kesehatan Anda.',
            ],
            [
                'pertanyaan' => 'Apakah tersedia layanan pengantaran obat ke rumah?',
                'jawaban' => 'Kami melayani pengantaran obat di area sekitar apotek menggunakan kurir instan dengan kemasan rapi, tertutup, dan bersegel aman untuk menjaga privasi serta kualitas sediaan obat.',
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['pertanyaan' => $faq['pertanyaan']], array_merge($faq, ['admin_id' => $adminId]));
        }

        // 4. PROMO
        $promos = [
            [
                'judul' => 'Pekan Imunitas Keluarga: Diskon 15% Multivitamin & Imboost',
                'deskripsi' => 'Jaga daya tahan tubuh keluarga Anda dengan suplemen vitamin pilihan. Dapatkan potongan harga spesial hingga akhir bulan.',
                'tgl_mulai' => now()->startOfMonth()->format('Y-m-d'),
                'tgl_selesai' => now()->endOfMonth()->format('Y-m-d'),
                'admin_id' => $adminId,
            ],
            [
                'judul' => 'Gratis Cek Tekanan Darah Setiap Pembelian Produk Kesehatan',
                'deskripsi' => 'Dapatkan layanan cek tensi gratis oleh tenaga kefarmasian kami setiap pembelanjaan minimal Rp 50.000 langsung di apotek.',
                'tgl_mulai' => now()->startOfWeek()->format('Y-m-d'),
                'tgl_selesai' => now()->addMonths(1)->format('Y-m-d'),
                'admin_id' => $adminId,
            ],
        ];

        foreach ($promos as $promo) {
            Promo::updateOrCreate(['judul' => $promo['judul']], $promo);
        }

        // 5. TIM APOTEKER
        if ($profil && TimApoteker::count() === 0) {
            TimApoteker::create([
                'profil_apotek_id' => $profil->id,
                'nama' => 'apt. Hafi Setiawan, S.Farm.',
                'jabatan' => 'Apoteker Pengelola Apotek (APA)',
                'no_sipa' => 'SIPA: 19920815/SIPA_32.73/2023/2041',
            ]);
            TimApoteker::create([
                'profil_apotek_id' => $profil->id,
                'nama' => 'apt. Siti Nurhaliza, S.Farm.',
                'jabatan' => 'Apoteker Pendamping (APING)',
                'no_sipa' => 'SIPA: 19950422/SIPA_32.73/2024/1109',
            ]);
            TimApoteker::create([
                'profil_apotek_id' => $profil->id,
                'nama' => 'Rahmat Hidayat, A.Md.Farm.',
                'jabatan' => 'Tenaga Teknis Kefarmasian (TTK)',
                'no_sipa' => 'STRTTK: 19980110/STRTTK_32.73/2022',
            ]);
        }

        // 6. LEGALITAS
        if ($profil && Legalita::count() === 0) {
            Legalita::create([
                'profil_apotek_id' => $profil->id,
                'nama_dokumen' => 'Surat Izin Apotek (SIA)',
                'nomor' => 'SIA: 503/0142/SIA/DPMPTSP/2023',
            ]);
            Legalita::create([
                'profil_apotek_id' => $profil->id,
                'nama_dokumen' => 'Nomor Induk Berusaha (NIB)',
                'nomor' => 'NIB: 1234000567891',
            ]);
            Legalita::create([
                'profil_apotek_id' => $profil->id,
                'nama_dokumen' => 'Sertifikat Standar Pelayanan Kefarmasian Kemenkes RI',
                'nomor' => 'REG-KEMENKES-AF-2023-88',
            ]);
        }
    }
}
