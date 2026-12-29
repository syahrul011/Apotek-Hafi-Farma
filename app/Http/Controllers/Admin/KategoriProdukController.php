<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use Illuminate\Http\Request;

class KategoriProdukController extends Controller
{
    public function index()
    {
        $kategoris = KategoriProduk::withCount('produks')->orderBy('nama_kategori')->get();

        return view('admin.kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori_produks,nama_kategori'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Kategori dengan nama tersebut sudah ada.',
        ]);

        KategoriProduk::create($request->only('nama_kategori'));

        return back()->with('success', 'Kategori "'.$request->nama_kategori.'" berhasil ditambahkan.');
    }

    public function update(Request $request, KategoriProduk $kategoriProduk)
    {
        $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori_produks,nama_kategori,'.$kategoriProduk->id],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Kategori dengan nama tersebut sudah ada.',
        ]);

        $kategoriProduk->update($request->only('nama_kategori'));

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriProduk $kategoriProduk)
    {
        if ($kategoriProduk->produks()->exists()) {
            return back()->with('error', 'Kategori "'.$kategoriProduk->nama_kategori.'" tidak dapat dihapus karena masih memiliki '.$kategoriProduk->produks()->count().' produk terdaftar.');
        }

        $kategoriProduk->delete();

        return back()->with('success', 'Kategori "'.$kategoriProduk->nama_kategori.'" berhasil dihapus.');
    }
}
