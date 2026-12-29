<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use App\Models\Produk;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    /**
     * ID kategori obat keras yang disembunyikan dari situs publik.
     * Obat keras tidak dipromosikan; tebus resep hanya via WhatsApp.
     */
    public static function kategoriKerasIds(): array
    {
        try {
            return KategoriProduk::where('nama_kategori', 'like', '%keras%')
                ->pluck('id')->all();
        } catch (\Throwable) {
            return [];
        }
    }

    public function index(Request $request)
    {
        $kerasIds = self::kategoriKerasIds();

        $query = Produk::with('kategori')
            ->whereNotIn('kategori_produk_id', $kerasIds);

        if ($request->search) {
            $query->where('nama_produk', 'like', '%'.$request->search.'%');
        }
        // Abaikan filter kategori obat keras bila dipaksa lewat URL.
        if ($request->kategori && ! in_array((int) $request->kategori, $kerasIds)) {
            $query->where('kategori_produk_id', $request->kategori);
        }
        if ($request->status === 'tersedia') {
            $query->where('tersedia', true);
        }
        if ($request->filled('harga_min')) {
            $query->where('harga', '>=', (float) $request->harga_min);
        }
        if ($request->filled('harga_max')) {
            $query->where('harga', '<=', (float) $request->harga_max);
        }

        match ($request->sort) {
            'harga_asc' => $query->orderBy('harga', 'asc'),
            'harga_desc' => $query->orderBy('harga', 'desc'),
            'nama_asc' => $query->orderBy('nama_produk', 'asc'),
            default => $query->latest(),
        };

        return view('public.produk.index', [
            'produks' => $query->paginate(12)->withQueryString(),
            'kategoris' => KategoriProduk::whereNotIn('id', $kerasIds)->get(),
        ]);
    }

    public function show($idOrSlug)
    {
        $produk = is_numeric($idOrSlug)
            ? Produk::with(['kategori', 'reviews.user'])->where('id', $idOrSlug)->orWhere('slug', $idOrSlug)->firstOrFail()
            : Produk::with(['kategori', 'reviews.user'])->where('slug', $idOrSlug)->firstOrFail();

        $related = Produk::where('kategori_produk_id', $produk->kategori_produk_id)
            ->where('id', '!=', $produk->id)
            ->whereNotIn('kategori_produk_id', self::kategoriKerasIds())
            ->take(4)->get();

        return view('public.produk.show', compact('produk', 'related'));
    }

    public function storeReview(Request $request, $id)
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu untuk memberikan ulasan obat.');
        }

        $produk = Produk::findOrFail($id);

        $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'max:500'],
        ], [
            'rating.required' => 'Pilih rating bintang 1 sampai 5.',
            'komentar.required' => 'Tuliskan ulasan atau pengalaman Anda menggunakan obat/produk ini.',
        ]);

        Review::updateOrCreate(
            ['produk_id' => $produk->id, 'user_id' => Auth::id()],
            ['rating' => $request->rating, 'komentar' => $request->komentar]
        );

        return back()->with('success', 'Terima kasih! Ulasan obat Anda berhasil disimpan.');
    }
}
