<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class PelangganAuthAndAkunTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelanggan_dapat_mendaftar_dengan_normalisasi_no_wa()
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'no_wa' => '081298765432', // Diawali 08
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'setuju_privasi' => '1',
        ]);

        $response->assertRedirect(route('akun.index'));
        $this->assertAuthenticated();

        // Cek tersimpan dengan no_wa ternormalisasi ke 6281298765432
        $this->assertDatabaseHas('users', [
            'email' => 'siti@example.com',
            'no_wa' => '6281298765432',
            'role' => 'pelanggan',
            'aktif' => 1,
            'setuju_privasi' => 1,
        ]);
    }

    public function test_pendaftaran_gagal_jika_tidak_menyetujui_kebijakan_privasi()
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Ahmad',
            'email' => 'ahmad@example.com',
            'no_wa' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            // setuju_privasi tidak dicentang
        ]);

        $response->assertSessionHasErrors('setuju_privasi');
        $this->assertGuest();
    }

    public function test_pelanggan_dapat_login_menggunakan_email()
    {
        $user = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'no_wa' => '6281112223334',
            'password' => Hash::make('secret123'),
            'role' => 'pelanggan',
            'aktif' => true,
            'setuju_privasi' => true,
        ]);

        $response = $this->post(route('login.post'), [
            'login' => 'dewi@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('akun.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_pelanggan_dapat_login_menggunakan_nomor_wa_lokal()
    {
        $user = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi2@example.com',
            'no_wa' => '6281112223335',
            'password' => Hash::make('secret123'),
            'role' => 'pelanggan',
            'aktif' => true,
            'setuju_privasi' => true,
        ]);

        // Input memakai format 081112223335 (akan otomatis dinormalisasi)
        $response = $this->post(route('login.post'), [
            'login' => '081112223335',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('akun.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_error_login_generic_tidak_membocorkan_apakah_user_terdaftar()
    {
        $response = $this->post(route('login.post'), [
            'login' => 'tidakada@example.com',
            'password' => 'apapun123',
        ]);

        $response->assertSessionHasErrors(['login']);
        $errors = session('errors')->get('login');
        $this->assertStringContainsString('Email/Nomor WhatsApp atau password yang Anda masukkan salah', $errors[0]);
    }

    public function test_login_terkena_rate_limit_setelah_5_kali_gagal()
    {
        RateLimiter::clear('login:pelanggan:testuser@example.com|127.0.0.1');

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.post'), [
                'login' => 'testuser@example.com',
                'password' => 'passwordsalah',
            ]);
        }

        // Percobaan ke-6 harus ditolak oleh RateLimiter
        $response = $this->post(route('login.post'), [
            'login' => 'testuser@example.com',
            'password' => 'passwordsalah',
        ]);

        $response->assertSessionHasErrors(['login']);
        $errors = session('errors')->get('login');
        $this->assertStringContainsString('Terlalu banyak percobaan masuk gagal', $errors[0]);
    }

    public function test_pelanggan_tidak_bisa_mengakses_halaman_admin()
    {
        $pelanggan = User::create([
            'name' => 'Pelanggan Biasa',
            'email' => 'pelanggan.biasa@example.com',
            'no_wa' => '6281999999999',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
            'aktif' => true,
            'setuju_privasi' => true,
        ]);

        $this->actingAs($pelanggan);

        // Akses dashboard admin
        $response = $this->get('/admin/dashboard');

        // Harus 403 Forbidden
        $response->assertStatus(403);
    }

    public function test_pengunjung_belum_login_diarahkan_ke_halaman_login_saat_akses_akun()
    {
        $response = $this->get(route('akun.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_pelanggan_dapat_mengubah_profil()
    {
        $user = User::create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
            'no_wa' => '6281111111111',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
            'aktif' => true,
            'setuju_privasi' => true,
        ]);

        $this->actingAs($user);

        $response = $this->put(route('akun.profil.update'), [
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
            'no_wa' => '082222222222',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
            'no_wa' => '6282222222222',
        ]);
    }

    public function test_pelanggan_dapat_mengubah_password()
    {
        $user = User::create([
            'name' => 'User Password',
            'email' => 'pwd@example.com',
            'no_wa' => '6283333333333',
            'password' => Hash::make('passwordLama123'),
            'role' => 'pelanggan',
            'aktif' => true,
            'setuju_privasi' => true,
        ]);

        $this->actingAs($user);

        $response = $this->put(route('akun.password.update'), [
            'current_password' => 'passwordLama123',
            'password' => 'passwordBaru456',
            'password_confirmation' => 'passwordBaru456',
        ]);

        $response->assertSessionHas('success');
        $user->refresh();
        $this->assertTrue(Hash::check('passwordBaru456', $user->password));
    }

    public function test_pelanggan_dapat_mengelola_alamat_pengiriman()
    {
        $user = User::create([
            'name' => 'User Alamat',
            'email' => 'alamat@example.com',
            'no_wa' => '6284444444444',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
            'aktif' => true,
            'setuju_privasi' => true,
        ]);

        $this->actingAs($user);

        // Tambah alamat 1 (otomatis jadi utama karena pertama)
        $this->post(route('akun.alamat.store'), [
            'label' => 'Rumah',
            'nama_penerima' => 'User Alamat',
            'no_wa' => '084444444444',
            'alamat_lengkap' => 'Jl. Mawar No. 10',
            'catatan' => 'Pagar putih',
        ]);

        $alamat1 = Address::where('user_id', $user->id)->first();
        $this->assertNotNull($alamat1);
        $this->assertTrue($alamat1->is_utama);

        // Tambah alamat 2 (pilih jadi utama)
        $this->post(route('akun.alamat.store'), [
            'label' => 'Kantor',
            'nama_penerima' => 'User Alamat',
            'no_wa' => '084444444444',
            'alamat_lengkap' => 'Jl. Sudirman No. 50',
            'is_utama' => '1',
        ]);

        $alamat1->refresh();
        $alamat2 = Address::where('user_id', $user->id)->where('label', 'Kantor')->first();

        $this->assertFalse($alamat1->is_utama);
        $this->assertTrue($alamat2->is_utama);

        // Hapus alamat 2, alamat 1 harus otomatis kembali menjadi alamat utama
        $this->delete(route('akun.alamat.destroy', $alamat2->id));
        $alamat1->refresh();
        $this->assertTrue($alamat1->is_utama);
    }
}
