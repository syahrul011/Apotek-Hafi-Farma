<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use App\Models\Produk;
use App\Services\ProductImageService;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function __construct(protected ProductImageService $imageService) {}

    public function index(Request $request)
    {
        $query = Produk::with('kategori');
        if ($request->search) {
            $query->where('nama_produk', 'like', '%'.$request->search.'%');
        }
        if ($request->kategori) {
            $query->where('kategori_produk_id', $request->kategori);
        }

        return view('admin.produk.index', [
            'produks' => $query->latest()->paginate(10)->withQueryString(),
            'kategoris' => KategoriProduk::all(),
        ]);
    }

    public function create()
    {
        return view('admin.produk.form', ['kategoris' => KategoriProduk::all(), 'produk' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_produk_id' => 'nullable|exists:kategori_produks,id',
            'deskripsi' => 'nullable|string',
            'harga' => 'nullable|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_alt' => 'nullable|string|max:255',
            'image_source_url' => 'nullable|string|max:1000',
            'tersedia' => 'nullable|boolean',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data['tersedia'] = $request->has('tersedia') ? 1 : 0;
        $data['admin_id'] = session('admin_id');

        if ($request->hasFile('gambar')) {
            $slug = ProductImageService::slugify($data['nama_produk']);
            $savedPath = $this->imageService->processAndSaveImage($request->file('gambar'), $slug, 'products');
            $data['gambar'] = $savedPath;
            $data['image_path'] = $savedPath;
            $data['image_alt'] = $request->input('image_alt') ?: $data['nama_produk'];
            $data['image_source_url'] = $request->input('image_source_url') ?: 'Upload Admin';
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin.produk.form', [
            'produk' => Produk::findOrFail($id),
            'kategoris' => KategoriProduk::all(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_produk_id' => 'nullable|exists:kategori_produks,id',
            'deskripsi' => 'nullable|string',
            'harga' => 'nullable|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_alt' => 'nullable|string|max:255',
            'image_source_url' => 'nullable|string|max:1000',
            'hapus_gambar' => 'nullable|boolean',
            'tersedia' => 'nullable|boolean',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data['tersedia'] = $request->has('tersedia') ? 1 : 0;

        if ($request->boolean('hapus_gambar')) {
            $this->imageService->deleteImage($produk->image_path ?: $produk->gambar);
            $data['gambar'] = null;
            $data['image_path'] = null;
            $data['image_alt'] = null;
            $data['image_source_url'] = null;
        } elseif ($request->hasFile('gambar')) {
            $this->imageService->deleteImage($produk->image_path ?: $produk->gambar);
            $slug = $produk->slug ?: ProductImageService::slugify($data['nama_produk']);
            $savedPath = $this->imageService->processAndSaveImage($request->file('gambar'), $slug, 'products');
            $data['gambar'] = $savedPath;
            $data['image_path'] = $savedPath;
            $data['image_alt'] = $request->input('image_alt') ?: $data['nama_produk'];
            $data['image_source_url'] = $request->input('image_source_url') ?: 'Upload Admin';
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $this->imageService->deleteImage($produk->image_path ?: $produk->gambar);
        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
