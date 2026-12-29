<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\PesananStatusUpdatedMail;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $search = $request->input('search');

        $query = Order::with(['user', 'items'])->latest();

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_order', 'like', "%{$search}%")
                    ->orWhere('nama_penerima', 'like', "%{$search}%")
                    ->orWhere('no_wa', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        $counts = [
            'total' => Order::count(),
            'menunggu_pembayaran' => Order::where('status', 'menunggu_pembayaran')->count(),
            'verifikasi_apoteker' => Order::where('status', 'verifikasi_apoteker')->count(),
            'sedang_dikemas' => Order::where('status', 'sedang_dikemas')->count(),
            'sedang_dikirim' => Order::where('status', 'sedang_dikirim')->count(),
            'selesai' => Order::where('status', 'selesai')->count(),
        ];

        return view('admin.pesanan.index', compact('orders', 'counts', 'status', 'search'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'items.produk.kategori'])->findOrFail($id);

        return view('admin.pesanan.show', compact('order'));
    }

    public function exportCsv(Request $request)
    {
        $status = $request->input('status');
        $query = Order::with(['user', 'items'])->latest();

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->get();

        $filename = 'laporan-pesanan-hafi-farma-'.date('Y-m-d-His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM for Microsoft Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, [
                'Kode Order',
                'Tanggal',
                'Nama Penerima',
                'No WhatsApp',
                'Metode Pengiriman',
                'Alamat Pengiriman',
                'Metode Pembayaran',
                'Status Pembayaran',
                'Status Order',
                'Subtotal',
                'Ongkir',
                'Total Bayar',
                'Jumlah Item',
                'Daftar Produk',
            ]);

            foreach ($orders as $order) {
                $itemNames = $order->items->map(function ($item) {
                    return $item->nama_produk.' ('.$item->qty.'x)';
                })->implode(', ');

                fputcsv($file, [
                    $order->kode_order,
                    $order->created_at->format('Y-m-d H:i:s'),
                    $order->nama_penerima,
                    $order->no_wa,
                    $order->metode_pengiriman_label,
                    $order->alamat_pengiriman,
                    $order->metode_pembayaran_label,
                    $order->status_pembayaran,
                    $order->status_label,
                    $order->subtotal,
                    $order->ongkir,
                    $order->total_bayar,
                    $order->items->count(),
                    $itemNames,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status' => ['required', 'in:menunggu_pembayaran,verifikasi_apoteker,sedang_dikemas,sedang_dikirim,siap_diambil,selesai,dibatalkan'],
            'status_pembayaran' => ['required', 'in:menunggu_pembayaran,lunas,dibatalkan'],
            'catatan_apoteker' => ['nullable', 'string', 'max:500'],
        ]);

        // Kembalikan stok jika pesanan dibatalkan
        if ($request->status === 'dibatalkan' && $order->status !== 'dibatalkan') {
            $order->load('items.produk');
            foreach ($order->items as $item) {
                $item->produk?->increment('stok', $item->qty);
            }
        }

        $order->update([
            'status' => $request->status,
            'status_pembayaran' => $request->status_pembayaran,
            'catatan_apoteker' => $request->catatan_apoteker,
            'paid_at' => $request->status_pembayaran === 'lunas' && ! $order->paid_at ? now() : $order->paid_at,
        ]);

        // Kirim email notifikasi perubahan status kepada pembeli
        try {
            $order->load('user');
            $email = $order->user?->email;
            if ($email) {
                Mail::to($email)->send(new PesananStatusUpdatedMail($order));
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email update status: '.$e->getMessage());
        }

        return back()->with('success', 'Status pesanan '.$order->kode_order.' berhasil diperbarui.');
    }
}
