<?php
namespace Database\Seeders;
use App\Models\KategoriProduk;
use Illuminate\Database\Seeder;

class KategoriProdukSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = ['Obat Bebas', 'Obat Keras', 'Alat Kesehatan', 'Suplemen & Vitamin', 'Produk Bayi', 'Perawatan Pribadi'];
        foreach ($kategoris as $k) {
            KategoriProduk::firstOrCreate(['nama_kategori' => $k]);
        }
    }
}