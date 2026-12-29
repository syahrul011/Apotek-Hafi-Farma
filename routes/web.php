<?php

use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\JamOperasionalController;
use App\Http\Controllers\Admin\KategoriProdukController;
use App\Http\Controllers\Admin\KontakController as AdminKontakController;
use App\Http\Controllers\Admin\LegalitasController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\ResepController as AdminResepController;
use App\Http\Controllers\Admin\TimController;
use App\Http\Controllers\Public\AkunController;
use App\Http\Controllers\Public\Auth\ForgotPasswordController;
use App\Http\Controllers\Public\Auth\LoginController;
use App\Http\Controllers\Public\Auth\RegisterController;
use App\Http\Controllers\Public\Auth\ResetPasswordController;
use App\Http\Controllers\Public\BerandaController;
use App\Http\Controllers\Public\CartController;
use App\Http\Controllers\Public\CheckoutController;
use App\Http\Controllers\Public\EdukasiController;
use App\Http\Controllers\Public\KegiatanController;
use App\Http\Controllers\Public\KontakController;
use App\Http\Controllers\Public\LayananController;
use App\Http\Controllers\Public\OperasionalController;
use App\Http\Controllers\Public\PesananController;
use App\Http\Controllers\Public\ProdukController;
use App\Http\Controllers\Public\ResepController;
use App\Http\Controllers\Public\TentangController;
use App\Http\Controllers\Public\TrackingController;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\PelangganAuth;
use Illuminate\Support\Facades\Route;

// ==================== PUBLIC ROUTES ====================
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');
Route::post('/produk/{id}/review', [ProdukController::class, 'storeReview'])->name('produk.review')->middleware('throttle:10,1');
Route::get('/resep', [ResepController::class, 'index'])->name('resep.index');
Route::post('/resep', [ResepController::class, 'store'])->name('resep.store')->middleware('throttle:5,1');

// ==================== KERANJANG BELANJA ====================
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// ==================== CHECKOUT & PEMESANAN ====================
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// ==================== TRACKING STATUS PESANAN ====================
Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');
Route::get('/tracking/{kode}', [TrackingController::class, 'show'])->name('tracking.show');
Route::post('/tracking/{kode}/bayar', [TrackingController::class, 'bayar'])->name('tracking.bayar');
Route::post('/tracking/{kode}/upload-bukti', [TrackingController::class, 'uploadBukti'])->name('tracking.upload_bukti');

Route::get('/edukasi', [EdukasiController::class, 'index'])->name('edukasi.index');
Route::get('/edukasi/artikel', [EdukasiController::class, 'artikel'])->name('edukasi.artikel');
Route::get('/edukasi/artikel/{id}', [EdukasiController::class, 'artikelShow'])->name('edukasi.artikel.show');
Route::get('/edukasi/faq', [EdukasiController::class, 'faq'])->name('edukasi.faq');
Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
Route::get('/kegiatan/berita', [KegiatanController::class, 'berita'])->name('kegiatan.berita');
Route::get('/kegiatan/berita/{id}', [KegiatanController::class, 'beritaShow'])->name('kegiatan.berita.show');
Route::get('/kegiatan/promo', [KegiatanController::class, 'promo'])->name('kegiatan.promo');
Route::get('/kegiatan/galeri', [KegiatanController::class, 'galeri'])->name('kegiatan.galeri');
Route::get('/operasional', [OperasionalController::class, 'index'])->name('operasional');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

// ==================== PELANGGAN AUTH ====================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post')->middleware('throttle:6,1');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post')->middleware('throttle:5,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('throttle:3,1');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// ==================== PELANGGAN PROTECTED (AKUN & PESANAN) ====================
Route::middleware(PelangganAuth::class)->group(function () {
    Route::get('/akun', [AkunController::class, 'index'])->name('akun.index');
    Route::get('/akun/profil', [AkunController::class, 'profil'])->name('akun.profil');
    Route::put('/akun/profil', [AkunController::class, 'updateProfil'])->name('akun.profil.update');
    Route::put('/akun/password', [AkunController::class, 'updatePassword'])->name('akun.password.update');

    Route::get('/akun/alamat', [AkunController::class, 'alamat'])->name('akun.alamat');
    Route::post('/akun/alamat', [AkunController::class, 'storeAlamat'])->name('akun.alamat.store');
    Route::put('/akun/alamat/{id}', [AkunController::class, 'updateAlamat'])->name('akun.alamat.update');
    Route::delete('/akun/alamat/{id}', [AkunController::class, 'destroyAlamat'])->name('akun.alamat.destroy');
    Route::post('/akun/alamat/{id}/utama', [AkunController::class, 'setAlamatUtama'])->name('akun.alamat.utama');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::post('/pesanan/{kode}/batalkan', [PesananController::class, 'batalkan'])->name('pesanan.batalkan');
});

// ==================== ADMIN AUTH ====================
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post')->middleware('throttle:5,1');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// ==================== ADMIN PROTECTED ROUTES ====================
Route::prefix('admin')->name('admin.')->middleware(AdminAuth::class)->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Produk
    Route::get('/produk', [AdminProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/create', [AdminProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk', [AdminProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}/edit', [AdminProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{id}', [AdminProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [AdminProdukController::class, 'destroy'])->name('produk.destroy');

    // Kategori Produk
    Route::get('/kategori-produk', [KategoriProdukController::class, 'index'])->name('kategori.index');
    Route::post('/kategori-produk', [KategoriProdukController::class, 'store'])->name('kategori.store');
    Route::put('/kategori-produk/{kategoriProduk}', [KategoriProdukController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori-produk/{kategoriProduk}', [KategoriProdukController::class, 'destroy'])->name('kategori.destroy');

    // Artikel
    Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
    Route::get('/artikel/create', [ArtikelController::class, 'create'])->name('artikel.create');
    Route::post('/artikel', [ArtikelController::class, 'store'])->name('artikel.store');
    Route::get('/artikel/{id}/edit', [ArtikelController::class, 'edit'])->name('artikel.edit');
    Route::put('/artikel/{id}', [ArtikelController::class, 'update'])->name('artikel.update');
    Route::delete('/artikel/{id}', [ArtikelController::class, 'destroy'])->name('artikel.destroy');

    // FAQ
    Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');
    Route::get('/faq/create', [FaqController::class, 'create'])->name('faq.create');
    Route::post('/faq', [FaqController::class, 'store'])->name('faq.store');
    Route::get('/faq/{id}/edit', [FaqController::class, 'edit'])->name('faq.edit');
    Route::put('/faq/{id}', [FaqController::class, 'update'])->name('faq.update');
    Route::delete('/faq/{id}', [FaqController::class, 'destroy'])->name('faq.destroy');

    // Berita
    Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
    Route::get('/berita/create', [BeritaController::class, 'create'])->name('berita.create');
    Route::post('/berita', [BeritaController::class, 'store'])->name('berita.store');
    Route::get('/berita/{id}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/berita/{id}', [BeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{id}', [BeritaController::class, 'destroy'])->name('berita.destroy');

    // Promo
    Route::get('/promo', [PromoController::class, 'index'])->name('promo.index');
    Route::get('/promo/create', [PromoController::class, 'create'])->name('promo.create');
    Route::post('/promo', [PromoController::class, 'store'])->name('promo.store');
    Route::get('/promo/{id}/edit', [PromoController::class, 'edit'])->name('promo.edit');
    Route::put('/promo/{id}', [PromoController::class, 'update'])->name('promo.update');
    Route::delete('/promo/{id}', [PromoController::class, 'destroy'])->name('promo.destroy');

    // Galeri
    Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
    Route::get('/galeri/create', [GaleriController::class, 'create'])->name('galeri.create');
    Route::post('/galeri', [GaleriController::class, 'store'])->name('galeri.store');
    Route::get('/galeri/{id}/edit', [GaleriController::class, 'edit'])->name('galeri.edit');
    Route::put('/galeri/{id}', [GaleriController::class, 'update'])->name('galeri.update');
    Route::delete('/galeri/{id}', [GaleriController::class, 'destroy'])->name('galeri.destroy');

    // Profil
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil/{id}', [ProfilController::class, 'update'])->name('profil.update');

    // Tim Apoteker
    Route::get('/tim', [TimController::class, 'index'])->name('tim.index');
    Route::get('/tim/create', [TimController::class, 'create'])->name('tim.create');
    Route::post('/tim', [TimController::class, 'store'])->name('tim.store');
    Route::get('/tim/{id}/edit', [TimController::class, 'edit'])->name('tim.edit');
    Route::put('/tim/{id}', [TimController::class, 'update'])->name('tim.update');
    Route::delete('/tim/{id}', [TimController::class, 'destroy'])->name('tim.destroy');

    // Legalitas
    Route::get('/legalitas', [LegalitasController::class, 'index'])->name('legalitas.index');
    Route::get('/legalitas/create', [LegalitasController::class, 'create'])->name('legalitas.create');
    Route::post('/legalitas', [LegalitasController::class, 'store'])->name('legalitas.store');
    Route::get('/legalitas/{id}/edit', [LegalitasController::class, 'edit'])->name('legalitas.edit');
    Route::put('/legalitas/{id}', [LegalitasController::class, 'update'])->name('legalitas.update');
    Route::delete('/legalitas/{id}', [LegalitasController::class, 'destroy'])->name('legalitas.destroy');

    // Jam Operasional
    Route::get('/jam-operasional', [JamOperasionalController::class, 'index'])->name('jam.index');
    Route::get('/jam-operasional/{id}/edit', [JamOperasionalController::class, 'edit'])->name('jam.edit');
    Route::put('/jam-operasional/{id}', [JamOperasionalController::class, 'update'])->name('jam.update');

    // Kontak
    Route::get('/kontak', [AdminKontakController::class, 'index'])->name('kontak.index');
    Route::get('/kontak/create', [AdminKontakController::class, 'create'])->name('kontak.create');
    Route::post('/kontak', [AdminKontakController::class, 'store'])->name('kontak.store');
    Route::get('/kontak/{id}/edit', [AdminKontakController::class, 'edit'])->name('kontak.edit');
    Route::put('/kontak/{id}', [AdminKontakController::class, 'update'])->name('kontak.update');
    Route::delete('/kontak/{id}', [AdminKontakController::class, 'destroy'])->name('kontak.destroy');

    // Resep Dokter
    Route::get('/resep', [AdminResepController::class, 'index'])->name('resep.index');
    Route::get('/resep/{resep}', [AdminResepController::class, 'show'])->name('resep.show');
    Route::put('/resep/{resep}/status', [AdminResepController::class, 'updateStatus'])->name('resep.status');

    // Pesanan Masuk
    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/export', [AdminPesananController::class, 'exportCsv'])->name('pesanan.export');
    Route::get('/pesanan/{id}', [AdminPesananController::class, 'show'])->name('pesanan.show');
    Route::put('/pesanan/{id}/status', [AdminPesananController::class, 'updateStatus'])->name('pesanan.status');
});
