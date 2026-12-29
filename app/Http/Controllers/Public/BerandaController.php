<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Berita;
use App\Models\KategoriProduk;
use App\Models\Produk;

class BerandaController extends Controller
{
    /**
     * Kategori yang boleh tampil di situs publik.
     * "Obat Keras (Resep)" sengaja dikecualikan dan tidak dipromosikan.
     */
    public const KATEGORI_PUBLIK = [
        'Obat Bebas' => ['deskripsi' => 'Demam, flu, maag', 'warna' => '#166534', 'warna_bg' => '#DCFCE7'],
        'Suplemen & Vitamin' => ['deskripsi' => 'Daya tahan tubuh', 'warna' => '#B45309', 'warna_bg' => '#FEF3C7'],
        'Alat Kesehatan' => ['deskripsi' => 'Tensi, termometer', 'warna' => '#4338CA', 'warna_bg' => '#E0E7FF'],
        'Produk Bayi & Anak' => ['deskripsi' => 'Perawatan bayi', 'warna' => '#BE185D', 'warna_bg' => '#FCE7F3'],
        'Perawatan Pribadi' => ['deskripsi' => 'Kebersihan diri', 'warna' => '#0F766E', 'warna_bg' => '#CCFBF1'],
    ];

    public function index()
    {
        // Satu contoh produk obat bebas/bebas terbatas (bukan obat keras).
        $contohProduk = Produk::with('kategori')
            ->where('tersedia', true)
            ->whereHas('kategori', fn ($q) => $q->where('nama_kategori', 'like', '%bebas%'))
            ->latest()
            ->first()
            ?? Produk::with('kategori')
                ->where('tersedia', true)
                ->whereDoesntHave('kategori', fn ($q) => $q->where('nama_kategori', 'like', '%keras%'))
                ->latest()
                ->first();

        $kategoriList = KategoriProduk::all()
            ->filter(fn ($k) => $this->isPublik($k->nama_kategori))
            ->map(function ($k) {
                $meta = $this->metaUntuk($k->nama_kategori);
                $k->deskripsi = $meta['deskripsi'];
                $k->warna = $meta['warna'];
                $k->warna_bg = $meta['warna_bg'];
                $k->ikon = $this->ikonUntuk($k->nama_kategori);

                return $k;
            })
            ->values();

        return view('public.beranda', [
            'contohProduk' => $contohProduk,
            'kategoriList' => $kategoriList,
            'artikelList' => Artikel::latest('tanggal')->take(2)->get(),
            'kegiatanList' => Berita::latest('tanggal')->take(1)->get(),
        ]);
    }

    protected function isPublik(string $nama): bool
    {
        if (str_contains(strtolower($nama), 'keras')) {
            return false;
        }
        foreach (array_keys(self::KATEGORI_PUBLIK) as $boleh) {
            $kata = explode(' ', str_replace(['&', '/'], ' ', $boleh));
            foreach ($kata as $k) {
                if (strlen($k) > 3 && str_contains(strtolower($nama), strtolower($k))) {
                    return true;
                }
            }
        }

        return false;
    }

    protected function metaUntuk(string $nama): array
    {
        $n = strtolower($nama);
        if (str_contains($n, 'bebas')) {
            return self::KATEGORI_PUBLIK['Obat Bebas'];
        }
        if (str_contains($n, 'suplemen') || str_contains($n, 'vitamin')) {
            return self::KATEGORI_PUBLIK['Suplemen & Vitamin'];
        }
        if (str_contains($n, 'alat')) {
            return self::KATEGORI_PUBLIK['Alat Kesehatan'];
        }
        if (str_contains($n, 'bayi') || str_contains($n, 'anak')) {
            return self::KATEGORI_PUBLIK['Produk Bayi & Anak'];
        }

        return self::KATEGORI_PUBLIK['Perawatan Pribadi'];
    }

    protected function ikonUntuk(string $nama): string
    {
        $n = strtolower($nama);
        if (str_contains($n, 'bebas')) {
            return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg>';
        }
        if (str_contains($n, 'suplemen') || str_contains($n, 'vitamin')) {
            return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 16.3c2.2 0 4-1.83 4-4.05 0-1.16-.57-2.26-1.71-3.19S7.29 6.75 7 5.3c-.29 1.45-1.14 2.84-2.29 3.76S3 11.1 3 12.25c0 2.22 1.8 4.05 4 4.05z"/><path d="M12.56 6.6A10.97 10.97 0 0 0 14 3.02c.5 2.5 2 4.9 4 6.5s3 3.5 3 5.5a6.98 6.98 0 0 1-11.91 4.97"/></svg>';
        }
        if (str_contains($n, 'alat')) {
            return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"/></svg>';
        }
        if (str_contains($n, 'bayi') || str_contains($n, 'anak')) {
            return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12h.01"/><path d="M15 12h.01"/><path d="M10 16c.5.3 1.2.5 2 .5s1.5-.2 2-.5"/><path d="M19 6.3a9 9 0 0 1 1.8 3.9 2 2 0 0 1 0 3.6 9 9 0 0 1-17.6 0 2 2 0 0 1 0-3.6A9 9 0 0 1 12 3c2 0 3.5 1.1 3.5 2.5s-.9 2.5-2 2.5c-.8 0-1.5-.4-1.5-1"/></svg>';
        }

        return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275Z"/></svg>';
    }
}
