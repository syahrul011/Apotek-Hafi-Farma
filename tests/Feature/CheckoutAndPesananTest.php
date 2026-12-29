<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Admin;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\KategoriProduk;
use App\Models\Order;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CheckoutAndPesananTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Produk $produk;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'no_wa' => '081234567890',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
            'aktif' => true,
            'setuju_privasi' => true,
        ]);

        $kategori = KategoriProduk::create(['nama_kategori' => 'Obat Bebas']);

        $this->produk = Produk::create([
            'kategori_produk_id' => $kategori->id,
            'nama_produk' => 'Paracetamol 500 mg Strip 10 Kaplet',
            'deskripsi' => 'Meredakan demam dan nyeri ringan hingga sedang.',
            'harga' => 6500,
            'tersedia' => true,
            'stok' => 50,
            'kemasan' => 'Strip 10 Kaplet',
        ]);
    }

    public function test_tamu_tidak_bisa_mengakses_checkout_harus_login()
    {
        $response = $this->get(route('checkout'));
        $response->assertRedirect(route('login'));
    }

    public function test_user_dengan_keranjang_kosong_dialihkan_ke_cart()
    {
        $this->actingAs($this->user);

        $response = $this->get(route('checkout'));
        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('error');
    }

    public function test_user_dapat_melihat_halaman_checkout_jika_memiliki_item_keranjang()
    {
        $this->actingAs($this->user);

        $cart = Cart::create(['user_id' => $this->user->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'produk_id' => $this->produk->id,
            'qty' => 2,
            'harga_saat_ditambah' => $this->produk->harga,
        ]);

        $response = $this->get(route('checkout'));
        $response->assertOk();
        $response->assertSee('Checkout & Konfirmasi Pesanan', false);
        $response->assertSee('Paracetamol 500 mg Strip 10 Kaplet');
    }

    public function test_user_berhasil_membuat_pesanan_checkout_stok_berkurang_keranjang_bersih()
    {
        $this->actingAs($this->user);

        $cart = Cart::create(['user_id' => $this->user->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'produk_id' => $this->produk->id,
            'qty' => 3,
            'harga_saat_ditambah' => $this->produk->harga,
        ]);

        $initialStock = $this->produk->stok;

        $response = $this->post(route('checkout.store'), [
            'nama_penerima' => 'Budi Santoso',
            'no_wa' => '081234567890',
            'metode_pengiriman' => 'instan',
            'alamat_pengiriman' => 'Jl. Mawar No. 10, RT 01/RW 02, Jakarta Selatan',
            'metode_pembayaran' => 'qris',
            'catatan' => 'Titip di pos security',
            'simpan_alamat' => '1',
        ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $this->user->id,
            'nama_penerima' => 'Budi Santoso',
            'metode_pengiriman' => 'instan',
            'ongkir' => 15000,
            'subtotal' => 19500, // 3 x 6500
            'total_bayar' => 34500, // 19500 + 15000
            'metode_pembayaran' => 'qris',
            'status_pembayaran' => 'menunggu_pembayaran',
        ]);

        $order = Order::where('user_id', $this->user->id)->first();
        $this->assertNotNull($order);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'produk_id' => $this->produk->id,
            'qty' => 3,
        ]);

        // Verifikasi stok berkurang
        $this->assertEquals($initialStock - 3, $this->produk->fresh()->stok);

        // Verifikasi keranjang kosong
        $this->assertEquals(0, $cart->items()->count());

        // Verifikasi redirect ke tracking
        $response->assertRedirect(route('tracking.show', $order->kode_order));
    }

    public function test_pelanggan_dapat_melacak_pesanan_dan_konfirmasi_pembayaran()
    {
        $this->actingAs($this->user);

        $order = Order::create([
            'kode_order' => 'HF-123456',
            'user_id' => $this->user->id,
            'nama_penerima' => 'Budi Santoso',
            'no_wa' => '081234567890',
            'alamat_pengiriman' => 'Jl. Melati No. 5',
            'metode_pengiriman' => 'instan',
            'ongkir' => 15000,
            'subtotal' => 6500,
            'total_bayar' => 21500,
            'metode_pembayaran' => 'qris',
            'status_pembayaran' => 'menunggu_pembayaran',
            'status' => 'menunggu_pembayaran',
        ]);

        $response = $this->get(route('tracking.show', $order->kode_order));
        $response->assertOk();
        $response->assertSee('HF-123456');
        $response->assertSee('Selesaikan Pembayaran');

        // Simulasi bayar
        $payResponse = $this->post(route('tracking.bayar', $order->kode_order));
        $payResponse->assertSessionHas('success');

        $this->assertEquals('lunas', $order->fresh()->status_pembayaran);
        $this->assertEquals('verifikasi_apoteker', $order->fresh()->status);
    }

    public function test_pelanggan_dapat_melihat_riwayat_pesanan_di_akun()
    {
        $this->actingAs($this->user);

        Order::create([
            'kode_order' => 'HF-998877',
            'user_id' => $this->user->id,
            'nama_penerima' => 'Budi Santoso',
            'no_wa' => '081234567890',
            'alamat_pengiriman' => 'Ambil Mandiri',
            'metode_pengiriman' => 'pickup',
            'ongkir' => 0,
            'subtotal' => 13000,
            'total_bayar' => 13000,
            'metode_pembayaran' => 'cod',
            'status_pembayaran' => 'menunggu_pembayaran',
            'status' => 'verifikasi_apoteker',
        ]);

        $response = $this->get(route('pesanan.index'));
        $response->assertOk();
        $response->assertSee('HF-998877');
        $response->assertSee('Riwayat Pesanan Saya');
    }

    public function test_pelanggan_dapat_membatalkan_pesanan_yang_belum_diproses_dan_stok_kembali()
    {
        $this->actingAs($this->user);

        $order = Order::create([
            'kode_order' => 'HF-CANCEL1',
            'user_id' => $this->user->id,
            'nama_penerima' => 'Budi',
            'no_wa' => '081234567890',
            'alamat_pengiriman' => 'Jl. Tes',
            'metode_pengiriman' => 'instan',
            'ongkir' => 15000,
            'subtotal' => 6500,
            'total_bayar' => 21500,
            'metode_pembayaran' => 'qris',
            'status_pembayaran' => 'menunggu_pembayaran',
            'status' => 'menunggu_pembayaran',
        ]);

        $order->items()->create([
            'produk_id' => $this->produk->id,
            'nama_produk' => $this->produk->nama_produk,
            'harga' => 6500,
            'qty' => 5,
            'subtotal' => 32500,
        ]);

        $currentStock = $this->produk->stok;

        $response = $this->post(route('pesanan.batalkan', $order->kode_order));
        $response->assertSessionHas('success');

        $this->assertEquals('dibatalkan', $order->fresh()->status);
        $this->assertEquals($currentStock + 5, $this->produk->fresh()->stok);
    }
}
