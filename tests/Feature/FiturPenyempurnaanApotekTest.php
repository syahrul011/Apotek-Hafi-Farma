<?php

namespace Tests\Feature;

use App\Mail\PesananDibuatMail;
use App\Models\Admin;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\KategoriProduk;
use App\Models\Kontak;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Produk;
use App\Models\ProfilApotek;
use App\Models\Promo;
use App\Models\Resep;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FiturPenyempurnaanApotekTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'nama' => 'Apoteker Pengelola',
            'username' => 'admin_apoteker',
            'password' => Hash::make('password_admin'),
        ]);

        $this->user = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@example.com',
            'no_wa' => '089876543210',
            'password' => Hash::make('secret123'),
            'role' => 'pelanggan',
            'aktif' => true,
            'setuju_privasi' => true,
        ]);

        $profil = ProfilApotek::create([
            'nama_apotek' => 'Apotek Hafi Farma',
            'slug' => 'apotek-hafi-farma',
            'slogan' => 'Melayani dengan Hati',
        ]);

        Kontak::create([
            'profil_apotek_id' => $profil->id,
            'jenis' => 'WhatsApp',
            'nilai' => '08990168264',
            'url' => 'https://wa.me/628990168264',
        ]);
    }

    public function test_resep_dokter_tersimpan_di_database_dan_redirect_whatsapp()
    {
        Storage::fake('public');

        $response = $this->post(route('resep.store'), [
            'nama_pasien' => 'Ahmad Dahlan',
            'no_whatsapp' => '081234567890',
            'usia' => '40 Tahun',
            'alamat' => 'Jl. Merdeka No. 10',
            'catatan' => 'Tidak ada alergi penisilin',
            'foto_resep' => UploadedFile::fake()->image('resep_dokter.jpg'),
        ]);

        $this->assertDatabaseHas('reseps', [
            'nama_pasien' => 'Ahmad Dahlan',
            'no_whatsapp' => '081234567890',
            'status' => 'menunggu',
        ]);

        $response->assertRedirect();
        $this->assertStringContainsString('wa.me/628990168264', $response->headers->get('Location'));
    }

    public function test_admin_dapat_melihat_daftar_dan_update_status_resep()
    {
        $resep = Resep::create([
            'kode_resep' => 'RSP-998877',
            'nama_pasien' => 'Budi Gunawan',
            'no_whatsapp' => '081211122233',
            'status' => 'menunggu',
        ]);

        $response = $this->withSession(['admin_id' => $this->admin->id])
            ->get(route('admin.resep.index'));
        $response->assertStatus(200);
        $response->assertSee('RSP-998877');

        $updateResponse = $this->withSession(['admin_id' => $this->admin->id])
            ->put(route('admin.resep.status', $resep), [
                'status' => 'disetujui',
            ]);

        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('reseps', [
            'id' => $resep->id,
            'status' => 'disetujui',
        ]);
    }

    public function test_admin_dapat_mengelola_kategori_produk()
    {
        $response = $this->withSession(['admin_id' => $this->admin->id])
            ->post(route('admin.kategori.store'), [
                'nama_kategori' => 'Suplemen Anak',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('kategori_produks', [
            'nama_kategori' => 'Suplemen Anak',
        ]);

        $kategori = KategoriProduk::where('nama_kategori', 'Suplemen Anak')->first();

        // Update
        $this->withSession(['admin_id' => $this->admin->id])
            ->put(route('admin.kategori.update', $kategori), [
                'nama_kategori' => 'Suplemen & Vitamin Anak',
            ]);

        $this->assertDatabaseHas('kategori_produks', [
            'id' => $kategori->id,
            'nama_kategori' => 'Suplemen & Vitamin Anak',
        ]);

        // Hapus
        $this->withSession(['admin_id' => $this->admin->id])
            ->delete(route('admin.kategori.destroy', $kategori));

        $this->assertDatabaseMissing('kategori_produks', [
            'id' => $kategori->id,
        ]);
    }

    public function test_admin_batalkan_pesanan_mengembalikan_stok_produk()
    {
        $kategori = KategoriProduk::create(['nama_kategori' => 'Obat Bebas']);
        $produk = Produk::create([
            'kategori_produk_id' => $kategori->id,
            'nama_produk' => 'Amoxicillin Sirup',
            'harga' => 15000,
            'stok' => 20,
            'tersedia' => true,
        ]);

        $order = Order::create([
            'kode_order' => 'HF-TEST01',
            'user_id' => $this->user->id,
            'nama_penerima' => 'Siti Rahma',
            'no_wa' => '089876543210',
            'alamat_pengiriman' => 'Jl. Kesehatan No. 5',
            'metode_pengiriman' => 'pickup',
            'metode_pembayaran' => 'qris',
            'status_pembayaran' => 'menunggu_pembayaran',
            'status' => 'menunggu_pembayaran',
            'subtotal' => 30000,
            'total_bayar' => 30000,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'produk_id' => $produk->id,
            'nama_produk' => $produk->nama_produk,
            'harga' => 15000,
            'qty' => 3,
            'subtotal' => 45000,
        ]);

        // Stok produk awalnya 20, saat order dibatalkan oleh admin, harus kembali 20 + 3 = 23
        $response = $this->withSession(['admin_id' => $this->admin->id])
            ->put(route('admin.pesanan.status', $order->id), [
                'status' => 'dibatalkan',
                'status_pembayaran' => 'dibatalkan',
            ]);

        $response->assertRedirect();
        $this->assertEquals(23, $produk->fresh()->stok);
        $this->assertEquals('dibatalkan', $order->fresh()->status);
    }

    public function test_pelanggan_dapat_mengunggah_bukti_pembayaran_di_tracking()
    {
        Storage::fake('public');

        $order = Order::create([
            'kode_order' => 'HF-BUKTI01',
            'user_id' => $this->user->id,
            'nama_penerima' => 'Siti Rahma',
            'no_wa' => '089876543210',
            'alamat_pengiriman' => 'Jl. Mawar 12',
            'metode_pengiriman' => 'pickup',
            'metode_pembayaran' => 'va',
            'status_pembayaran' => 'menunggu_pembayaran',
            'status' => 'menunggu_pembayaran',
            'subtotal' => 50000,
            'total_bayar' => 50000,
        ]);

        $response = $this->post(route('tracking.upload_bukti', $order->kode_order), [
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti_transfer.png'),
        ]);

        $response->assertRedirect();
        $order->refresh();
        $this->assertNotNull($order->bukti_pembayaran);
        $this->assertEquals('verifikasi_apoteker', $order->status);
    }

    public function test_admin_dapat_export_csv_pesanan()
    {
        Order::create([
            'kode_order' => 'HF-CSV01',
            'user_id' => $this->user->id,
            'nama_penerima' => 'Budi',
            'no_wa' => '08123456789',
            'alamat_pengiriman' => 'Alamat Budi',
            'metode_pengiriman' => 'pickup',
            'metode_pembayaran' => 'cod',
            'status_pembayaran' => 'menunggu_pembayaran',
            'status' => 'verifikasi_apoteker',
            'subtotal' => 20000,
            'total_bayar' => 20000,
        ]);

        $response = $this->withSession(['admin_id' => $this->admin->id])
            ->get(route('admin.pesanan.export'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_katalog_produk_dapat_difilter_berdasarkan_harga_dan_diurutkan()
    {
        $kategori = KategoriProduk::create(['nama_kategori' => 'Alat Kesehatan']);

        Produk::create([
            'kategori_produk_id' => $kategori->id,
            'nama_produk' => 'Termometer Digital',
            'harga' => 35000,
            'stok' => 10,
            'tersedia' => true,
        ]);

        Produk::create([
            'kategori_produk_id' => $kategori->id,
            'nama_produk' => 'Tensimeter Digital',
            'harga' => 250000,
            'stok' => 5,
            'tersedia' => true,
        ]);

        // Filter harga di bawah 50.000
        $response = $this->get(route('produk.index', [
            'harga_max' => 50000,
            'sort' => 'harga_asc',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Termometer Digital');
        $response->assertDontSee('Tensimeter Digital');
    }

    public function test_pelanggan_dapat_memberikan_ulasan_dan_rating_produk()
    {
        $kategori = KategoriProduk::create(['nama_kategori' => 'Vitamin']);
        $produk = Produk::create([
            'kategori_produk_id' => $kategori->id,
            'nama_produk' => 'Vitamin C 500mg',
            'harga' => 12000,
            'stok' => 15,
            'tersedia' => true,
        ]);

        $this->actingAs($this->user);

        $response = $this->post(route('produk.review', $produk->id), [
            'rating' => 5,
            'komentar' => 'Sangat membantu menjaga daya tahan tubuh, pengemasan apotek sangat rapi!',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reviews', [
            'produk_id' => $produk->id,
            'user_id' => $this->user->id,
            'rating' => 5,
        ]);

        $this->assertEquals(5.0, $produk->fresh()->rata_rata_rating);
    }

    public function test_checkout_memotong_diskon_jika_memasukkan_kode_promo()
    {
        Mail::fake();

        $kategori = KategoriProduk::create(['nama_kategori' => 'Obat Bebas']);
        $produk = Produk::create([
            'kategori_produk_id' => $kategori->id,
            'nama_produk' => 'Minyak Kayu Putih 60ml',
            'harga' => 25000,
            'stok' => 10,
            'tersedia' => true,
        ]);

        // Buat promo diskon 5.000
        Promo::create([
            'judul' => 'Promo Sehat',
            'kode_promo' => 'SEHAT5K',
            'diskon_nominal' => 5000,
            'min_belanja' => 20000,
            'aktif' => true,
        ]);

        // Isi cart
        $cart = Cart::create(['user_id' => $this->user->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'produk_id' => $produk->id,
            'qty' => 1,
        ]);

        $this->actingAs($this->user);

        $response = $this->post(route('checkout.store'), [
            'nama_penerima' => 'Siti Rahma',
            'no_wa' => '089876543210',
            'metode_pengiriman' => 'pickup',
            'metode_pembayaran' => 'cod',
            'kode_promo' => 'SEHAT5K',
        ]);

        $response->assertRedirect();

        $order = Order::latest()->first();
        $this->assertEquals('SEHAT5K', $order->kode_promo);
        $this->assertEquals(5000, (int) $order->diskon);
        $this->assertEquals(20000, (int) $order->total_bayar); // 25.000 - 5.000 = 20.000

        Mail::assertSent(PesananDibuatMail::class);
    }

    public function test_produk_menggunakan_soft_delete()
    {
        $kategori = KategoriProduk::create(['nama_kategori' => 'Obat Bebas']);
        $produk = Produk::create([
            'kategori_produk_id' => $kategori->id,
            'nama_produk' => 'Obat Batuk Hitam',
            'harga' => 18000,
            'stok' => 5,
            'tersedia' => true,
        ]);

        $produk->delete();

        // Tidak ada di query normal
        $this->assertNull(Produk::find($produk->id));
        // Ada di trashed
        $this->assertNotNull(Produk::withTrashed()->find($produk->id));
    }

    public function test_halaman_tentang_menampilkan_pemilik_apotek_dan_admin_dapat_memperbarui(): void
    {
        $profil = ProfilApotek::first();
        $profil->update(['pemilik_apotek' => 'apt. Haidar']);

        $response = $this->actingAs($this->user)->get(route('tentang'));
        $response->assertStatus(200);
        $response->assertSee('Pemilik Apotek:');
        $response->assertSee('apt. Haidar');

        $updateResponse = $this->withSession(['admin_id' => $this->admin->id])
            ->put(route('admin.profil.update', $profil->id), [
                'nama_apotek' => 'Apotek Hafi Farma Kembaran',
                'pemilik_apotek' => 'apt. Haidar Baru',
            ]);

        $updateResponse->assertRedirect(route('admin.profil.index'));
        $this->assertDatabaseHas('profil_apoteks', [
            'id' => $profil->id,
            'pemilik_apotek' => 'apt. Haidar Baru',
        ]);
    }
}
