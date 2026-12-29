<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductImageTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    private KategoriProduk $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'nama' => 'Administrator',
            'username' => 'admin_test',
            'password' => Hash::make('admin123'),
        ]);

        $this->kategori = KategoriProduk::create([
            'nama_kategori' => 'Obat Bebas',
        ]);
    }

    public function test_unauthenticated_user_cannot_upload_product_photo(): void
    {
        $response = $this->post(route('admin.produk.store'), [
            'nama_produk' => 'Produk Uji',
        ]);

        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_upload_resize_and_convert_product_photo_to_webp(): void
    {
        Storage::fake('public');

        $response = $this->withSession(['admin_id' => $this->admin->id])
            ->post(route('admin.produk.store'), [
                'nama_produk' => 'Vitamin C 500 mg Strip 10',
                'kategori_produk_id' => $this->kategori->id,
                'deskripsi' => 'Suplemen vitamin C harian.',
                'harga' => 12000,
                'tersedia' => '1',
                'gambar' => UploadedFile::fake()->image('vitc.png', 1200, 900),
            ]);

        $response->assertRedirect(route('admin.produk.index'));

        $produk = Produk::where('nama_produk', 'Vitamin C 500 mg Strip 10')->first();
        $this->assertNotNull($produk);
        $this->assertSame('products/vitamin-c-500-mg-strip-10.webp', $produk->image_path);
        $this->assertSame('Vitamin C 500 mg Strip 10', $produk->image_alt);
        Storage::disk('public')->assertExists('products/vitamin-c-500-mg-strip-10.webp');

        $storedBinary = Storage::disk('public')->get('products/vitamin-c-500-mg-strip-10.webp');
        $info = getimagesizefromstring($storedBinary);
        $this->assertNotFalse($info);
        $this->assertLessThanOrEqual(800, max($info[0], $info[1]));
        $this->assertLessThanOrEqual(153600, strlen($storedBinary));
    }

    public function test_admin_upload_rejects_invalid_file_type_or_oversized_image(): void
    {
        Storage::fake('public');

        $invalidType = $this->withSession(['admin_id' => $this->admin->id])
            ->post(route('admin.produk.store'), [
                'nama_produk' => 'Produk Invalid',
                'kategori_produk_id' => $this->kategori->id,
                'harga' => 5000,
                'gambar' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ]);

        $invalidType->assertSessionHasErrors('gambar');
        $this->assertDatabaseMissing('produks', ['nama_produk' => 'Produk Invalid']);

        $oversized = $this->withSession(['admin_id' => $this->admin->id])
            ->post(route('admin.produk.store'), [
                'nama_produk' => 'Produk Terlalu Besar',
                'kategori_produk_id' => $this->kategori->id,
                'harga' => 5000,
                'gambar' => UploadedFile::fake()->image('besar.jpg')->size(2500),
            ]);

        $oversized->assertSessionHasErrors('gambar');
    }

    public function test_admin_can_delete_product_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/obat-uji.webp', 'dummy-webp');

        $produk = Produk::create([
            'kategori_produk_id' => $this->kategori->id,
            'nama_produk' => 'Obat Uji',
            'slug' => 'obat-uji',
            'deskripsi' => 'Deskripsi uji',
            'harga' => 10000,
            'gambar' => 'products/obat-uji.webp',
            'image_path' => 'products/obat-uji.webp',
            'image_alt' => 'Obat Uji',
            'image_source_url' => 'https://example.com/obat-uji',
            'tersedia' => true,
        ]);

        $response = $this->withSession(['admin_id' => $this->admin->id])
            ->put(route('admin.produk.update', $produk->id), [
                'nama_produk' => 'Obat Uji',
                'kategori_produk_id' => $this->kategori->id,
                'deskripsi' => 'Deskripsi uji',
                'harga' => 10000,
                'hapus_gambar' => '1',
                'tersedia' => '1',
            ]);

        $response->assertRedirect(route('admin.produk.index'));
        Storage::disk('public')->assertMissing('products/obat-uji.webp');

        $fresh = $produk->fresh();
        $this->assertNull($fresh->gambar);
        $this->assertNull($fresh->image_path);
        $this->assertNull($fresh->image_source_url);
    }

    public function test_bulk_import_command_matches_slug_and_reports_unmatched_files(): void
    {
        Storage::fake('public');

        $produk = Produk::create([
            'kategori_produk_id' => $this->kategori->id,
            'nama_produk' => 'Obat Demam Anak 60 ml',
            'slug' => 'obat-demam-anak-60-ml',
            'deskripsi' => 'Sirup penurun panas.',
            'harga' => 15000,
            'tersedia' => true,
        ]);

        $tempImportDir = storage_path('framework/testing/import_photos_'.uniqid());
        File::makeDirectory($tempImportDir, 0755, true);

        try {
            $matchedFake = UploadedFile::fake()->image('obat-demam-anak-60-ml.jpg', 700, 700);
            File::copy($matchedFake->getRealPath(), $tempImportDir.'/obat-demam-anak-60-ml.jpg');

            $unmatchedFake = UploadedFile::fake()->image('tidak-ada-produknya.png', 600, 600);
            File::copy($unmatchedFake->getRealPath(), $tempImportDir.'/tidak-ada-produknya.png');

            $this->artisan('produk:impor-foto', ['--folder' => $tempImportDir])
                ->expectsOutputToContain('Total produk berhasil diupdate: 1')
                ->expectsOutputToContain('tidak-ada-produknya.png')
                ->assertSuccessful();

            $fresh = $produk->fresh();
            $this->assertSame('products/obat-demam-anak-60-ml.webp', $fresh->image_path);
            Storage::disk('public')->assertExists('products/obat-demam-anak-60-ml.webp');
        } finally {
            File::deleteDirectory($tempImportDir);
        }
    }

    public function test_public_catalog_and_detail_show_photo_or_placeholder(): void
    {
        $withPhoto = Produk::create([
            'kategori_produk_id' => $this->kategori->id,
            'nama_produk' => 'Produk Berfoto',
            'slug' => 'produk-berfoto',
            'deskripsi' => 'Memiliki foto lokal.',
            'harga' => 20000,
            'gambar' => 'products/produk-berfoto.webp',
            'image_path' => 'products/produk-berfoto.webp',
            'image_alt' => 'Produk Berfoto',
            'tersedia' => true,
        ]);

        $withoutPhoto = Produk::create([
            'kategori_produk_id' => $this->kategori->id,
            'nama_produk' => 'Produk Tanpa Foto',
            'slug' => 'produk-tanpa-foto',
            'deskripsi' => 'Belum ada foto.',
            'harga' => 15000,
            'tersedia' => true,
        ]);

        $catalog = $this->get(route('produk.index'));
        $catalog->assertOk();
        $catalog->assertSee('storage/products/produk-berfoto.webp', false);
        $catalog->assertSee('alt="Produk Berfoto"', false);
        $catalog->assertSee('loading="lazy"', false);
        $catalog->assertSee('Produk Tanpa Foto');

        $detail = $this->get(route('produk.show', $withPhoto->slug));
        $detail->assertOk();
        $detail->assertSee('storage/products/produk-berfoto.webp', false);
        $detail->assertSee('alt="Produk Berfoto"', false);

        $detailEmpty = $this->get(route('produk.show', $withoutPhoto->slug));
        $detailEmpty->assertOk();
        $detailEmpty->assertDontSee('storage/products/produk-tanpa-foto.webp', false);
    }
}
