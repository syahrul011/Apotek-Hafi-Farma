<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\KategoriProduk;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KeranjangBelanjaTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected KategoriProduk $katBebas;
    protected KategoriProduk $katKeras;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Pelanggan Cart',
            'email' => 'cart@example.com',
            'no_wa' => '6281200000001',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
            'aktif' => true,
            'setuju_privasi' => true,
        ]);

        $this->katBebas = KategoriProduk::create(['nama_kategori' => 'Obat Bebas']);
        $this->katKeras = KategoriProduk::create(['nama_kategori' => 'Obat Keras']);
    }

    public function test_pelanggan_dapat_menambahkan_produk_obat_bebas_ke_keranjang()
    {
        $produk = Produk::create([
            'kategori_produk_id' => $this->katBebas->id,
            'nama_produk' => 'Paracetamol 500mg',
            'deskripsi' => 'Obat pereda demam dan nyeri.',
            'harga' => 6500,
            'tersedia' => true,
            'stok' => 20,
        ]);

        $this->actingAs($this->user);

        $response = $this->post(route('cart.add'), [
            'produk_id' => $produk->id,
            'qty' => 2,
        ]);

        $response->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('cart_items', [
            'produk_id' => $produk->id,
            'qty' => 2,
        ]);
    }

    public function test_obat_keras_tidak_bisa_dimasukkan_ke_keranjang()
    {
        $obatKeras = Produk::create([
            'kategori_produk_id' => $this->katKeras->id,
            'nama_produk' => 'Amoxicillin 500mg Kaplet',
            'deskripsi' => 'Antibiotik resep dokter.',
            'harga' => 12000,
            'tersedia' => true,
            'stok' => 25,
        ]);

        $this->actingAs($this->user);

        // Percobaan tambah produk obat keras lewat request POST
        $response = $this->post(route('cart.add'), [
            'produk_id' => $obatKeras->id,
            'qty' => 1,
        ]);

        $response->assertSessionHas('error');
        $this->assertStringContainsString('Obat keras/resep dokter tidak dapat dibeli', session('error'));

        // Pastikan tidak ada di cart_items
        $this->assertDatabaseMissing('cart_items', [
            'produk_id' => $obatKeras->id,
        ]);
    }

    public function test_produk_stok_habis_tidak_bisa_dimasukkan_ke_keranjang()
    {
        $produkHabis = Produk::create([
            'kategori_produk_id' => $this->katBebas->id,
            'nama_produk' => 'Vitamin C 500mg',
            'harga' => 15000,
            'tersedia' => true,
            'stok' => 0, // Habis
        ]);

        $this->actingAs($this->user);

        $response = $this->post(route('cart.add'), [
            'produk_id' => $produkHabis->id,
            'qty' => 1,
        ]);

        $response->assertSessionHas('error');
        $this->assertStringContainsString('stok', strtolower(session('error')));

        $this->assertDatabaseMissing('cart_items', [
            'produk_id' => $produkHabis->id,
        ]);
    }

    public function test_pengunjung_belum_login_diarahkan_ke_login_saat_tambah_ke_keranjang()
    {
        $produk = Produk::create([
            'kategori_produk_id' => $this->katBebas->id,
            'nama_produk' => 'Antasida Doen',
            'harga' => 5000,
            'tersedia' => true,
            'stok' => 15,
        ]);

        $response = $this->post(route('cart.add'), [
            'produk_id' => $produk->id,
            'qty' => 1,
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseMissing('cart_items', [
            'produk_id' => $produk->id,
        ]);
    }

    public function test_pelanggan_dapat_mengubah_kuantitas_item_di_keranjang()
    {
        $produk = Produk::create([
            'kategori_produk_id' => $this->katBebas->id,
            'nama_produk' => 'Promag Tablet',
            'harga' => 10000,
            'tersedia' => true,
            'stok' => 30,
        ]);

        $this->actingAs($this->user);

        $cart = Cart::create(['user_id' => $this->user->id]);
        $item = CartItem::create([
            'cart_id' => $cart->id,
            'produk_id' => $produk->id,
            'qty' => 1,
            'harga_saat_ditambah' => 10000,
        ]);

        $response = $this->put(route('cart.update', $item->id), [
            'qty' => 4,
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('cart_items', [
            'id' => $item->id,
            'qty' => 4,
        ]);
    }

    public function test_pelanggan_dapat_menghapus_item_dari_keranjang()
    {
        $produk = Produk::create([
            'kategori_produk_id' => $this->katBebas->id,
            'nama_produk' => 'Bodrex Flu',
            'harga' => 4500,
            'tersedia' => true,
            'stok' => 20,
        ]);

        $this->actingAs($this->user);

        $cart = Cart::create(['user_id' => $this->user->id]);
        $item = CartItem::create([
            'cart_id' => $cart->id,
            'produk_id' => $produk->id,
            'qty' => 2,
            'harga_saat_ditambah' => 4500,
        ]);

        $response = $this->delete(route('cart.remove', $item->id));

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('cart_items', [
            'id' => $item->id,
        ]);
    }

    public function test_pelanggan_dapat_mengosongkan_seluruh_keranjang()
    {
        $produk1 = Produk::create([
            'kategori_produk_id' => $this->katBebas->id,
            'nama_produk' => 'Produk A',
            'harga' => 1000,
            'tersedia' => true,
            'stok' => 10,
        ]);
        $produk2 = Produk::create([
            'kategori_produk_id' => $this->katBebas->id,
            'nama_produk' => 'Produk B',
            'harga' => 2000,
            'tersedia' => true,
            'stok' => 10,
        ]);

        $this->actingAs($this->user);

        $cart = Cart::create(['user_id' => $this->user->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'produk_id' => $produk1->id,
            'qty' => 1,
        ]);
        CartItem::create([
            'cart_id' => $cart->id,
            'produk_id' => $produk2->id,
            'qty' => 1,
        ]);

        $response = $this->post(route('cart.clear'));

        $response->assertSessionHas('success');
        $this->assertEquals(0, CartItem::where('cart_id', $cart->id)->count());
    }

    public function test_deteksi_perubahan_harga_pada_keranjang()
    {
        $produk = Produk::create([
            'kategori_produk_id' => $this->katBebas->id,
            'nama_produk' => 'Minyak Kayu Putih 60ml',
            'harga' => 22000, // Harga awal saat ditambah
            'tersedia' => true,
            'stok' => 15,
        ]);

        $this->actingAs($this->user);

        $cart = Cart::create(['user_id' => $this->user->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'produk_id' => $produk->id,
            'qty' => 1,
            'harga_saat_ditambah' => 22000,
        ]);

        // Harga produk berubah di toko/database menjadi 25000
        $produk->update(['harga' => 25000]);

        $response = $this->get(route('cart.index'));
        $response->assertOk();
        $response->assertSee('Pemberitahuan Perubahan Produk');
        $response->assertSee('25.000');
    }
}
