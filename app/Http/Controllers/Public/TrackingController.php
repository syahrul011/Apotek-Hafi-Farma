<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrackingController extends Controller
{
    /**
     * Ambil nomor WhatsApp apotek dari database.
     */
    protected function getApotekWaNumber(): string
    {
        $wa = Kontak::where('jenis', 'WhatsApp')->first();

        if ($wa && $wa->url) {
            // Ambil nomor dari URL wa.me/628990168264
            return preg_replace('/[^0-9]/', '', str_replace('https://wa.me/', '', $wa->url));
        }

        if ($wa && $wa->nilai) {
            // Bersihkan nomor telepon: +62 899-0168-264 → 628990168264
            $nomor = preg_replace('/[^0-9]/', '', $wa->nilai);
            if (str_starts_with($nomor, '0')) {
                $nomor = '62'.substr($nomor, 1);
            }

            return $nomor;
        }

        return '628990168264';
    }

    /**
     * Halaman pelacakan pesanan (pencarian kode).
     */
    public function index(Request $request)
    {
        $kode = trim($request->input('kode', ''));
        $apotekWa = $this->getApotekWaNumber();

        if (! empty($kode)) {
            $order = Order::where('kode_order', $kode)
                ->with(['items.produk', 'user'])
                ->first();

            if ($order) {
                return redirect()->route('tracking.show', $order->kode_order);
            }

            return view('public.tracking.index', [
                'order' => null,
                'kodeTracking' => $kode,
                'notFound' => true,
                'apotekWa' => $apotekWa,
            ]);
        }

        // Jika user sedang login dan punya pesanan terbaru, tampilkan pesanan terakhirnya
        if (Auth::check()) {
            $latestOrder = Auth::user()->orders()->with(['items.produk'])->first();
            if ($latestOrder) {
                return redirect()->route('tracking.show', $latestOrder->kode_order);
            }
        }

        return view('public.tracking.index', [
            'order' => null,
            'kodeTracking' => '',
            'notFound' => false,
            'apotekWa' => $apotekWa,
        ]);
    }

    /**
     * Tampilkan detail pelacakan pesanan berdasarkan kode.
     */
    public function show($kode)
    {
        $apotekWa = $this->getApotekWaNumber();

        $order = Order::where('kode_order', $kode)
            ->with(['items.produk', 'user'])
            ->first();

        if (! $order) {
            return view('public.tracking.index', [
                'order' => null,
                'kodeTracking' => $kode,
                'notFound' => true,
                'apotekWa' => $apotekWa,
            ]);
        }

        return view('public.tracking.index', [
            'order' => $order,
            'kodeTracking' => $order->kode_order,
            'notFound' => false,
            'apotekWa' => $apotekWa,
        ]);
    }

    /**
     * Konfirmasi simulasi pembayaran (misal QRIS / VA).
     */
    public function bayar(Request $request, $kode)
    {
        $order = Order::where('kode_order', $kode)->firstOrFail();

        // Hanya pesanan milik user atau siapa saja dengan kode transaksi yang valid
        if ($order->status_pembayaran === 'menunggu_pembayaran') {
            $order->update([
                'status_pembayaran' => 'lunas',
                'status' => 'verifikasi_apoteker',
                'paid_at' => now(),
            ]);

            return back()->with('success', 'Pembayaran sebesar Rp '.number_format($order->total_bayar, 0, ',', '.').' berhasil dikonfirmasi! Pesanan Anda saat ini sedang diverifikasi oleh Apoteker.');
        }

        return back()->with('info', 'Pesanan ini sudah berstatus: '.$order->status_label);
    }

    /**
     * Upload bukti pembayaran transfer oleh pelanggan.
     */
    public function uploadBukti(Request $request, $kode)
    {
        $order = Order::where('kode_order', $kode)->firstOrFail();

        if ($order->status_pembayaran !== 'menunggu_pembayaran') {
            return back()->with('error', 'Bukti pembayaran tidak dapat diunggah untuk pesanan dengan status ini.');
        }

        $request->validate([
            'bukti_pembayaran' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'bukti_pembayaran.required' => 'File bukti pembayaran wajib diunggah.',
            'bukti_pembayaran.mimes' => 'Format file harus JPG, PNG, atau PDF.',
            'bukti_pembayaran.max' => 'Ukuran file maksimal 5MB.',
        ]);

        $path = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

        $order->update([
            'bukti_pembayaran' => $path,
            'status' => 'verifikasi_apoteker',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah! Apoteker akan segera memverifikasi pembayaran Anda.');
    }
}
