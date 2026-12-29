<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Berita;
use App\Models\Faq;
use App\Models\Galeri;
use App\Models\Order;
use App\Models\Produk;
use App\Models\Promo;
use App\Models\TimApoteker;

class DashboardController extends Controller
{
    public function index()
    {
        // 7 Hari Terakhir untuk Visual Grafik
        $chartDates = collect();
        $chartRevenue = collect();
        $chartOrders = collect();

        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $dateStr = $date->format('Y-m-d');
            $chartDates->push($date->format('d M'));

            $rev = Order::where('status_pembayaran', 'lunas')
                ->whereDate('paid_at', $dateStr)
                ->sum('total_bayar');
            $chartRevenue->push((float) $rev);

            $ord = Order::whereDate('created_at', $dateStr)->count();
            $chartOrders->push($ord);
        }

        return view('admin.dashboard', [
            'totalProduk' => Produk::count(),
            'totalArtikel' => Artikel::count(),
            'totalBerita' => Berita::count(),
            'totalPromo' => Promo::count(),
            'totalGaleri' => Galeri::count(),
            'totalFaq' => Faq::count(),
            'totalTim' => TimApoteker::count(),
            'totalOrder' => Order::count(),
            'orderMenunggu' => Order::where('status', 'menunggu_pembayaran')->count(),
            'orderBaru' => Order::where('status', 'verifikasi_apoteker')->count(),
            'pendapatanHariIni' => Order::where('status_pembayaran', 'lunas')
                ->whereDate('paid_at', today())
                ->sum('total_bayar'),
            'recentOrders' => Order::with('user')->latest()->take(5)->get(),
            'recentArtikel' => Artikel::latest()->take(5)->get(),
            'recentProduks' => Produk::latest()->take(5)->get(),
            'chartDates' => $chartDates,
            'chartRevenue' => $chartRevenue,
            'chartOrders' => $chartOrders,
        ]);
    }
}
