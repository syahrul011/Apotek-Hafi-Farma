<?php

namespace App\Console\Commands;

use App\Models\Produk;
use App\Services\ProductImageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ImportProductPhotos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'produk:impor-foto
                            {--folder= : Folder sumber foto (relatif ke project root atau absolut)}
                            {--force : Timpa foto yang sudah ada di database}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Impor foto produk secara massal berdasarkan nama file yang sesuai dengan slug produk';

    public function __construct(protected ProductImageService $imageService)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $folderOption = $this->option('folder');
        $force = (bool) $this->option('force');

        // Default folder: storage/app/public/products/import
        if ($folderOption) {
            $isAbsolute = str_starts_with($folderOption, '/')
                || str_starts_with($folderOption, '\\')
                || (bool) preg_match('/^[A-Za-z]:[\\\\\/]/', $folderOption);

            $sourceDir = $isAbsolute
                ? $folderOption
                : base_path($folderOption);
        } else {
            $sourceDir = storage_path('app/public/products/import');
        }

        if (! File::isDirectory($sourceDir)) {
            File::makeDirectory($sourceDir, 0755, true, true);
            $this->warn("Folder sumber tidak ditemukan, folder baru dibuat di: {$sourceDir}");
            $this->info('Silakan letakkan file gambar (.jpg, .jpeg, .png, .webp) di folder tersebut dengan nama slug produk, lalu jalankan kembali perintah ini.');

            return Command::SUCCESS;
        }

        $allFiles = File::files($sourceDir);
        $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];

        $imageFiles = array_filter($allFiles, function ($file) use ($allowedExts) {
            return in_array(strtolower($file->getExtension()), $allowedExts);
        });

        if (empty($imageFiles)) {
            $this->warn("Tidak ditemukan file gambar yang valid (.jpg, .jpeg, .png, .webp) di folder: {$sourceDir}");

            return Command::SUCCESS;
        }

        $this->info('Ditemukan '.count($imageFiles).' file gambar di folder sumber.');
        $this->line('Memproses pencocokan dengan produk di database...');

        $produks = Produk::all();
        $matchedCount = 0;
        $unmatchedFiles = [];
        $results = [];

        foreach ($imageFiles as $file) {
            $filenameWithoutExt = pathinfo($file->getFilename(), PATHINFO_FILENAME);
            $fileSlug = Str::slug($filenameWithoutExt);

            // Find matching product: exact slug match first, then substring fallback
            $matchedProduk = $produks->first(function ($p) use ($fileSlug) {
                $slug1 = Str::slug($p->nama_produk);
                $slug2 = ProductImageService::slugify($p->nama_produk);

                return $fileSlug === $p->slug || $fileSlug === $slug1 || $fileSlug === $slug2;
            }) ?? $produks->first(function ($p) use ($fileSlug) {
                $slug1 = Str::slug($p->nama_produk);
                $slug2 = ProductImageService::slugify($p->nama_produk);

                return str_contains($slug1, $fileSlug) || str_contains($fileSlug, $slug2);
            });

            if (! $matchedProduk) {
                $unmatchedFiles[] = $file->getFilename();

                continue;
            }

            if ($matchedProduk->gambar && ! $force) {
                $this->line("[-] Dilewati (sudah punya foto): #{$matchedProduk->id} {$matchedProduk->nama_produk}");

                continue;
            }

            try {
                $cleanSlug = $matchedProduk->slug ?: ProductImageService::slugify($matchedProduk->nama_produk);
                $savedPath = $this->imageService->processAndSaveImage($file->getRealPath(), $cleanSlug, 'products');

                $matchedProduk->update([
                    'gambar' => $savedPath,
                    'image_path' => $savedPath,
                    'image_alt' => $matchedProduk->nama_produk,
                    'image_source_url' => $matchedProduk->image_source_url ?: 'Impor Lokal: '.$file->getFilename(),
                ]);

                $matchedCount++;
                $results[] = [
                    'id' => $matchedProduk->id,
                    'nama' => $matchedProduk->nama_produk,
                    'file' => $file->getFilename(),
                    'path' => $savedPath,
                ];

                $this->info("[+] Berhasil: #{$matchedProduk->id} {$matchedProduk->nama_produk} -> {$savedPath}");
            } catch (\Throwable $e) {
                $this->error("[!] Gagal memproses file {$file->getFilename()}: ".$e->getMessage());
            }
        }

        $this->newLine();
        $this->info('=== RINGKASAN IMPOR FOTO ===');
        $this->info('Total file gambar dipindai : '.count($imageFiles));
        $this->info("Total produk berhasil diupdate: {$matchedCount}");

        if (! empty($unmatchedFiles)) {
            $this->newLine();
            $this->warn('Daftar file yang TIDAK cocok dengan produk mana pun:');
            foreach ($unmatchedFiles as $uf) {
                $this->line("  - {$uf}");
            }
        }

        $tanpaFoto = Produk::where(function ($q) {
            $q->whereNull('image_path')->orWhere('image_path', '');
        })->where(function ($q) {
            $q->whereNull('gambar')->orWhere('gambar', '');
        })->count();
        if ($tanpaFoto > 0) {
            $this->newLine();
            $this->warn("Perhatian: Masih ada {$tanpaFoto} produk yang belum memiliki foto.");
        }

        return Command::SUCCESS;
    }
}
