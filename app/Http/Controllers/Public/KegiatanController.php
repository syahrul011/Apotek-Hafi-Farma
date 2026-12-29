<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Promo;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index()
    {
        return view('public.kegiatan.index', [
            'beritas' => Berita::latest('tanggal')->take(3)->get(),
            'promos' => Promo::latest('tgl_mulai')->take(3)->get(),
            'galeris' => Galeri::latest('tanggal')->take(6)->get(),
        ]);
    }

    public function berita(Request $request)
    {
        $query = Berita::query();
        if ($request->search) {
            $query->where('judul', 'like', '%'.$request->search.'%');
        }

        return view('public.kegiatan.berita', [
            'beritas' => $query->latest('tanggal')->paginate(9)->withQueryString(),
        ]);
    }

    public function beritaShow($id)
    {
        $berita = Berita::findOrFail($id);
        $related = Berita::where('id', '!=', $id)->latest('tanggal')->take(3)->get();

        return view('public.kegiatan.berita-show', compact('berita', 'related'));
    }

    public function promo()
    {
        return view('public.kegiatan.promo', [
            'promos' => Promo::latest('tgl_mulai')->paginate(9)->withQueryString(),
        ]);
    }

    public function galeri()
    {
        return view('public.kegiatan.galeri', [
            'galeris' => Galeri::latest('tanggal')->paginate(20)->withQueryString(),
        ]);
    }
}
