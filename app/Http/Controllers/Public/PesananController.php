<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    /**
     * Tampilkan riwayat pesanan milik pelanggan.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $status = $request->input('status', 'semua');

        $query = $user->orders()->with(['items.produk']);

        if ($status === 'menunggu_pembayaran') {
            $query->where('status', 'menunggu_pembayaran');
        } elseif ($status === 'diproses') {
            $query->whereIn('status', ['verifikasi_apoteker', 'sedang_dikemas']);
        } elseif ($status === 'dikirim') {
            $query->whereIn('status', ['sedang_dikirim', 'siap_diambil']);
        } elseif ($status === 'selesai') {
            $query->where('status', 'selesai');
        } elseif ($status === 'dibatalkan') {
            $query->where('status', 'dibatalkan');
        }

        $orders = $query->paginate(8)->withQueryString();

        $counts = [
            'semua' => $user->orders()->count(),
            'menunggu_pembayaran' => $user->orders()->where('status', 'menunggu_pembayaran')->count(),
            'diproses' => $user->orders()->whereIn('status', ['verifikasi_apoteker', 'sedang_dikemas'])->count(),
            'dikirim' => $user->orders()->whereIn('status', ['sedang_dikirim', 'siap_diambil'])->count(),
            'selesai' => $user->orders()->where('status', 'selesai')->count(),
        ];

        return view('public.pesanan.index', compact('user', 'orders', 'counts', 'status'));
    }

    /**
     * Batalkan pesanan jika belum dikemas/dikirim.
     */
    public function batalkan($kode)
    {
        $order = Auth::user()->orders()->where('kode_order', $kode)->firstOrFail();

        if (! $order->canBeCancelled()) {
            return back()->with('error', 'Pesanan ini sudah diproses dan tidak dapat dibatalkan.');
        }

        // Kembalikan stok produk
        foreach ($order->items as $item) {
            if ($item->produk) {
                $item->produk->increment('stok', $item->qty);
            }
        }

        $order->update([
            'status' => 'dibatalkan',
            'status_pembayaran' => 'dibatalkan',
        ]);

        return back()->with('success', 'Pesanan '.$order->kode_order.' berhasil dibatalkan.');
    }
}
