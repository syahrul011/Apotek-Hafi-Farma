<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Mail\PesananDibuatMail;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Promo;
use App\Support\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Tampilkan halaman checkout.
     */
    public function index()
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu untuk melanjutkan proses checkout.');
        }

        $user = Auth::user();
        $cart = $this->cartService->getCart($user)->load(['items.produk.kategori']);

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda masih kosong. Silakan pilih obat atau produk terlebih dahulu.');
        }

        // Validasi stok produk
        foreach ($cart->items as $item) {
            if ($item->isStockInsufficient()) {
                return redirect()->route('cart.index')->with('error', 'Stok produk "'.($item->produk?->nama_produk ?? 'Produk').'" tidak mencukupi untuk dipesan. Silakan sesuaikan jumlah pembelian.');
            }
        }

        $addresses = $user->addresses()->latest()->get();
        $defaultAddress = $user->alamatUtama ?? $addresses->first();

        return view('public.checkout.index', compact('cart', 'user', 'addresses', 'defaultAddress'));
    }

    /**
     * Proses pembuatan pesanan / checkout.
     */
    public function store(Request $request)
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Sesi Anda telah berakhir. Silakan masuk kembali.');
        }

        $user = Auth::user();

        $request->validate([
            'nama_penerima' => ['required', 'string', 'max:100'],
            'no_wa' => ['required', 'string', 'max:25'],
            'metode_pengiriman' => ['required', 'in:instan,pickup'],
            'alamat_pengiriman' => ['nullable', 'string', 'max:500'],
            'metode_pembayaran' => ['required', 'in:qris,va,cod'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'simpan_alamat' => ['nullable', 'boolean'],
        ], [
            'nama_penerima.required' => 'Nama lengkap penerima wajib diisi.',
            'no_wa.required' => 'Nomor WhatsApp / HP wajib diisi untuk konfirmasi apoteker.',
            'metode_pengiriman.required' => 'Silakan pilih metode pengiriman.',
            'metode_pembayaran.required' => 'Silakan pilih metode pembayaran.',
        ]);

        if ($request->metode_pengiriman === 'instan' && empty(trim($request->alamat_pengiriman ?? ''))) {
            return back()->withInput()->withErrors(['alamat_pengiriman' => 'Alamat pengiriman wajib diisi untuk pengiriman kurir instan.']);
        }

        $order = DB::transaction(function () use ($request, $user) {
            $cart = $this->cartService->getCart($user)->load(['items.produk']);

            if ($cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja Anda kosong.',
                ]);
            }

            // Validasi stok ulang saat transaksi
            foreach ($cart->items as $item) {
                if ($item->isStockInsufficient()) {
                    throw ValidationException::withMessages([
                        'stok' => 'Stok produk "'.$item->produk->nama_produk.'" tidak mencukupi (sisa: '.$item->produk->stok.').',
                    ]);
                }
            }

            // Generate kode pesanan unik (contoh: HF-884920)
            do {
                $kodeOrder = 'HF-'.mt_rand(100000, 999999);
            } while (Order::where('kode_order', $kodeOrder)->exists());

            $metodePengiriman = $request->metode_pengiriman;
            $ongkir = $metodePengiriman === 'instan' ? 15000.00 : 0.00;
            $subtotal = $cart->total_harga;

            // Hitung diskon jika ada kode promo
            $diskon = 0.00;
            $kodePromo = null;
            if ($request->filled('kode_promo')) {
                $promo = Promo::where('kode_promo', strtoupper(trim($request->kode_promo)))
                    ->where('aktif', true)
                    ->first();
                if ($promo) {
                    $diskon = $promo->hitungDiskon($subtotal);
                    $kodePromo = $promo->kode_promo;
                }
            }

            $totalBayar = max(0, $subtotal - $diskon) + $ongkir;

            $metodePembayaran = $request->metode_pembayaran;
            $statusPembayaran = 'menunggu_pembayaran';
            $statusOrder = 'menunggu_pembayaran';

            // Jika metode pembayaran COD (Bayar di tempat / Kasir), status langsung masuk ke verifikasi apoteker
            if ($metodePembayaran === 'cod') {
                $statusOrder = 'verifikasi_apoteker';
            }

            $alamatPengiriman = $metodePengiriman === 'pickup'
                ? 'Ambil Langsung di Apotek Hafi Farma (Jl. KH. Agus Salim No. 45)'
                : trim($request->alamat_pengiriman);

            // Buat pesanan baru
            $order = Order::create([
                'kode_order' => $kodeOrder,
                'user_id' => $user->id,
                'nama_penerima' => $request->nama_penerima,
                'no_wa' => $request->no_wa,
                'alamat_pengiriman' => $alamatPengiriman,
                'catatan' => $request->catatan,
                'kode_promo' => $kodePromo,
                'metode_pengiriman' => $metodePengiriman,
                'ongkir' => $ongkir,
                'metode_pembayaran' => $metodePembayaran,
                'status_pembayaran' => $statusPembayaran,
                'status' => $statusOrder,
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'total_bayar' => $totalBayar,
            ]);

            // Salin item keranjang ke item pesanan & kurangi stok
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'produk_id' => $item->produk_id,
                    'nama_produk' => $item->produk->nama_produk,
                    'kemasan' => $item->produk->kemasan,
                    'harga' => $item->produk->harga,
                    'qty' => $item->qty,
                    'subtotal' => $item->subtotal,
                ]);

                // Kurangi stok produk
                $item->produk->decrement('stok', $item->qty);
            }

            // Simpan alamat jika diminta pengguna
            if ($request->boolean('simpan_alamat') && $metodePengiriman === 'instan') {
                $sudahAda = Address::where('user_id', $user->id)
                    ->where('alamat_lengkap', $alamatPengiriman)
                    ->exists();

                if (! $sudahAda) {
                    Address::create([
                        'user_id' => $user->id,
                        'label' => 'Alamat Pesanan',
                        'nama_penerima' => $request->nama_penerima,
                        'no_wa' => $request->no_wa,
                        'alamat_lengkap' => $alamatPengiriman,
                        'is_utama' => $user->addresses()->count() === 0,
                    ]);
                }
            }

            // Kosongkan keranjang belanja
            $this->cartService->clearCart($user);

            return $order;
        });

        // Kirim email konfirmasi pesanan kepada pembeli
        try {
            if ($user->email) {
                Mail::to($user->email)->send(new PesananDibuatMail($order->load('items')));
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email konfirmasi pesanan: '.$e->getMessage());
        }

        return redirect()->route('tracking.show', $order->kode_order)
            ->with('success', 'Pesanan berhasil dibuat! Nomor pesanan Anda: '.$order->kode_order);
    }
}
