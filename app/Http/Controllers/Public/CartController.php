<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        if (! Auth::check()) {
            return redirect()->guest(route('login'))->with('error', 'Silakan masuk terlebih dahulu untuk melihat keranjang belanja Anda.');
        }

        $user = Auth::user();
        $cart = $this->cartService->getCart($user)->load(['items.produk.kategori']);

        // Deteksi peringatan stok atau harga
        $warnings = [];
        foreach ($cart->items as $item) {
            if ($item->hasPriceChanged()) {
                $warnings[] = 'Harga produk "'.$item->produk->nama_produk.'" telah diperbarui menjadi Rp '.number_format($item->produk->harga, 0, ',', '.').'.';
                // Perbarui harga saat ditambah agar peringatan tidak berulang
                $item->update(['harga_saat_ditambah' => $item->produk->harga]);
            }
            if ($item->isStockInsufficient()) {
                $warnings[] = 'Stok produk "'.$item->produk->nama_produk.'" tidak mencukupi (tersedia: '.$item->produk->stok.' item).';
            }
        }

        return view('public.cart.index', compact('cart', 'warnings'));
    }

    public function add(Request $request)
    {
        if (! Auth::check()) {
            // Simpan URL produk asal
            return redirect()->guest(route('login'))->with('error', 'Silakan masuk terlebih dahulu untuk menambahkan produk ke keranjang belanja.');
        }

        $request->validate([
            'produk_id' => ['required', 'integer', 'exists:produks,id'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:10'],
        ], [
            'produk_id.required' => 'Produk tidak valid.',
            'qty.min' => 'Jumlah minimal pembelian adalah 1.',
            'qty.max' => 'Batas maksimal pembelian per produk adalah 10.',
        ]);

        $qty = (int) $request->input('qty', 1);

        try {
            $this->cartService->addItem(Auth::user(), (int) $request->produk_id, $qty);
        } catch (ValidationException $e) {
            $msg = collect($e->errors())->flatten()->first();

            return back()->with('error', $msg);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Produk berhasil ditambahkan ke keranjang!',
                'cart_count' => Auth::user()->cart_items_count,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang belanja.');
    }

    public function update(Request $request, $id)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'qty' => ['required', 'integer', 'min:0', 'max:10'],
        ]);

        try {
            $this->cartService->updateQty(Auth::user(), (int) $id, (int) $request->qty);
        } catch (ValidationException $e) {
            $msg = collect($e->errors())->flatten()->first();

            return back()->with('error', $msg);
        }

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function remove($id)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $this->cartService->removeItem(Auth::user(), (int) $id);

        return back()->with('success', 'Produk dihapus dari keranjang belanja.');
    }

    public function clear()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $this->cartService->clearCart(Auth::user());

        return back()->with('success', 'Keranjang belanja berhasil dikosongkan.');
    }
}
