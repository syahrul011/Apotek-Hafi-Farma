<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Faq;
use Illuminate\Http\Request;

class EdukasiController extends Controller
{
    public function index()
    {
        return view('public.edukasi.index', [
            'artikels' => Artikel::latest('tanggal')->take(6)->get(),
            'faqs' => Faq::all(),
        ]);
    }

    public function artikel(Request $request)
    {
        $query = Artikel::query();
        if ($request->search) {
            $query->where('judul', 'like', '%'.$request->search.'%');
        }

        return view('public.edukasi.artikel', [
            'artikels' => $query->latest('tanggal')->paginate(9)->withQueryString(),
        ]);
    }

    public function artikelShow($id)
    {
        $artikel = Artikel::findOrFail($id);
        $related = Artikel::where('id', '!=', $id)->latest('tanggal')->take(3)->get();

        return view('public.edukasi.artikel-show', compact('artikel', 'related'));
    }

    public function faq()
    {
        return view('public.edukasi.faq', ['faqs' => Faq::all()]);
    }
}
