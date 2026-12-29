<?php

namespace App\Support;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class CartService
{
    public const MAX_QTY_PER_ITEM = 10;

    /**
     * Dapatkan atau buat keranjang belanja untuk user.
     */
    public function getCart(User $user): Cart
    {
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    /**
     * Tambahkan produk ke dalam keranjang belanja.
     */
    public function addItem(User $user, int $produkId, int $qty = 1): CartItem
    {
        $produk = Produk::with('kategori')->findOrFail($produkId);

        // 1. Validasi Kategori: Obat keras TIDAK BOLEH masuk keranjang
        if (!$produk->isBolehDijualOnline()) {
            throw ValidationException::withMessages([
                'produk' => 'Obat keras/resep dokter tidak dapat dibeli melalui keranjang belanja. Silakan gunakan menu "Tebus Resep" untuk diverifikasi apoteker.',
            ]);
        }

        // 2. Validasi Ketersediaan dan Stok
        if ($produk->isStokHabis()) {
            throw ValidationException::withMessages([
                'stok' => 'Maaf, stok produk "' . $produk->nama_produk . '" saat ini sedang habis.',
            ]);
        }

        $qty = max(1, $qty);
        $cart = $this->getCart($user);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('produk_id', $produk->id)
            ->first();

        $currentQty = $item ? $item->qty : 0;
        $newQty = $currentQty + $qty;

        // Batas wajar per item
        $maxBatas = min(self::MAX_QTY_PER_ITEM, $produk->stok);

        if ($newQty > $maxBatas) {
            $newQty = $maxBatas;
        }

        if ($item) {
            $item->update([
                'qty' => $newQty,
                'harga_saat_ditambah' => $produk->harga,
            ]);
        } else {
            $item = CartItem::create([
                'cart_id' => $cart->id,
                'produk_id' => $produk->id,
                'qty' => $newQty,
                'harga_saat_ditambah' => $produk->harga,
            ]);
        }

        return $item;
    }

    /**
     * Update kuantitas item dalam keranjang.
     */
    public function updateQty(User $user, int $itemId, int $qty): CartItem
    {
        $cart = $this->getCart($user);
        $item = CartItem::where('cart_id', $cart->id)->findOrFail($itemId);
        $produk = $item->produk;

        if (!$produk || !$produk->tersedia) {
            throw ValidationException::withMessages([
                'produk' => 'Produk ini sudah tidak tersedia.',
            ]);
        }

        if ($qty <= 0) {
            $item->delete();
            return $item;
        }

        $maxBatas = min(self::MAX_QTY_PER_ITEM, $produk->stok);
        $finalQty = min($qty, $maxBatas);

        $item->update([
            'qty' => $finalQty,
        ]);

        return $item;
    }

    /**
     * Hapus item dari keranjang.
     */
    public function removeItem(User $user, int $itemId): bool
    {
        $cart = $this->getCart($user);
        return (bool) CartItem::where('cart_id', $cart->id)->where('id', $itemId)->delete();
    }

    /**
     * Kosongkan keranjang.
     */
    public function clearCart(User $user): bool
    {
        $cart = $this->getCart($user);
        $cart->items()->delete();
        return true;
    }
}
