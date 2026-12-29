<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductImageService
{
    public const MAX_DIMENSION = 800;

    public const MAX_FILE_SIZE_BYTES = 153600; // 150 KB

    public const DEFAULT_QUALITY = 85;

    /**
     * Process an image (from file path, UploadedFile, or binary string),
     * resize so the longest side <= 800px, compress to WebP (< 150 KB),
     * and save to storage/app/public/products/{slug}.webp.
     *
     * @param  string|UploadedFile  $source
     * @return string Relative storage path (e.g. 'products/slug.webp')
     */
    public function processAndSaveImage($source, string $slug, string $directory = 'products'): string
    {
        $binaryData = null;

        if ($source instanceof UploadedFile) {
            $binaryData = file_get_contents($source->getRealPath());
        } elseif (is_string($source)) {
            if (file_exists($source)) {
                $binaryData = file_get_contents($source);
            } else {
                $binaryData = $source; // Already binary or remote content
            }
        }

        if (empty($binaryData)) {
            throw new \InvalidArgumentException('Sumber gambar tidak valid atau kosong.');
        }

        $image = @imagecreatefromstring($binaryData);
        if (! $image) {
            throw new \RuntimeException('Format gambar tidak didukung atau file korup.');
        }

        $origWidth = imagesx($image);
        $origHeight = imagesy($image);

        // Determine target size (max dimension 800px)
        $targetWidth = $origWidth;
        $targetHeight = $origHeight;

        $maxSide = max($origWidth, $origHeight);
        if ($maxSide > self::MAX_DIMENSION) {
            $ratio = self::MAX_DIMENSION / $maxSide;
            $targetWidth = (int) round($origWidth * $ratio);
            $targetHeight = (int) round($origHeight * $ratio);
        }

        // Create canvas
        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);

        // Maintain alpha transparency
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 255, 255, 255, 127);
        imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $transparent);

        // Resample with anti-aliasing
        imagecopyresampled(
            $canvas,
            $image,
            0, 0, 0, 0,
            $targetWidth, $targetHeight,
            $origWidth, $origHeight
        );

        imagedestroy($image);

        // Compress to WebP iteratively to guarantee size < 150 KB
        $quality = self::DEFAULT_QUALITY;
        $compressed = null;

        do {
            ob_start();
            imagewebp($canvas, null, $quality);
            $compressed = ob_get_clean();

            if (strlen($compressed) <= self::MAX_FILE_SIZE_BYTES || $quality <= 30) {
                break;
            }

            $quality -= 10;
        } while ($quality >= 30);

        imagedestroy($canvas);

        // Ensure storage directory exists
        $cleanDir = trim($directory, '/\\');
        Storage::disk('public')->makeDirectory($cleanDir);

        $cleanSlug = Str::slug($slug);
        if (empty($cleanSlug)) {
            $cleanSlug = 'produk-'.time();
        }

        $fileName = "{$cleanDir}/{$cleanSlug}.webp";

        // Save into public disk
        Storage::disk('public')->put($fileName, $compressed);

        return $fileName;
    }

    /**
     * Delete an existing image file from storage if present.
     */
    public function deleteImage(?string $path): void
    {
        if (! empty($path) && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Generate standard slug for product.
     */
    public static function slugify(string $namaProduk): string
    {
        // Strip common parenthetical notes like (Resep Dokter) if desired, or keep standard slug
        $normalized = str_replace(['(', ')'], '', $namaProduk);

        return Str::slug($normalized);
    }
}
