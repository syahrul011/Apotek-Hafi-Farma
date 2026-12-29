<?php

namespace App\Support;

class PhoneNumberHelper
{
    /**
     * Normalisasi nomor telepon/WhatsApp ke format 628xxxxxxxx.
     */
    public static function normalize(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        // Hapus semua karakter non-angka
        $cleaned = preg_replace('/\D+/', '', $phone);

        if (empty($cleaned)) {
            return null;
        }

        // Jika diawali 08, ubah jadi 628
        if (str_starts_with($cleaned, '08')) {
            $cleaned = '62' . substr($cleaned, 1);
        }
        // Jika diawali 8 (misal 812xxx), tambahkan 62 di depan
        elseif (str_starts_with($cleaned, '8')) {
            $cleaned = '62' . $cleaned;
        }
        // Jika diawali +62 atau sudah 62
        elseif (str_starts_with($cleaned, '62')) {
            // Sudah benar
        }

        return $cleaned;
    }

    /**
     * Cek apakah format nomor WhatsApp valid untuk Indonesia (628xxxxxxxx, 10-15 digit).
     */
    public static function isValid(?string $phone): bool
    {
        $normalized = self::normalize($phone);
        if (!$normalized) {
            return false;
        }

        return (bool) preg_match('/^628[1-9][0-9]{7,11}$/', $normalized);
    }

    /**
     * Format untuk tampilan ramah pembaca, contoh: +62 812-3456-7890
     */
    public static function formatDisplay(?string $phone): string
    {
        $normalized = self::normalize($phone);
        if (!$normalized) {
            return '';
        }

        // Format: +62 8xx-xxxx-xxxx
        if (str_starts_with($normalized, '628')) {
            $local = substr($normalized, 2); // 8xxxxxxxx
            $p1 = substr($local, 0, 3);
            $p2 = substr($local, 3, 4);
            $p3 = substr($local, 7);
            return '+62 ' . trim("$p1-$p2" . ($p3 ? "-$p3" : ''));
        }

        return '+' . $normalized;
    }
}
