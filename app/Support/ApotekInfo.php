<?php

namespace App\Support;

use App\Models\JamOperasional;
use App\Models\Kontak;
use App\Models\Legalita;
use App\Models\ProfilApotek;
use App\Models\TimApoteker;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Menyatukan data apotek dari config/apotek.php + database
 * (profil, jam, kontak, tim, legalitas) menjadi satu array $apotek
 * yang dipakai layout & halaman publik. Database menang bila terisi.
 */
class ApotekInfo
{
    public static function get(): array
    {
        $cfg = config('apotek');
        $profil = self::safe(fn () => ProfilApotek::first());
        $jamDb = self::safe(fn () => $profil
            ? JamOperasional::where('profil_apotek_id', $profil->id)->orderBy('id')->get()
            : collect(), collect());

        $kontaks = self::safe(fn () => $profil
            ? Kontak::where('profil_apotek_id', $profil->id)->get()
            : collect(), collect());

        $apa = self::safe(fn () => TimApoteker::query()
            ->where(function ($q) {
                $q->where('jabatan', 'like', '%Penanggung%')
                    ->orWhere('jabatan', 'like', '%Pengelola%')
                    ->orWhere('jabatan', 'like', '%APA%');
            })
            ->first() ?? TimApoteker::first());

        $legalitas = self::safe(fn () => $profil
            ? Legalita::where('profil_apotek_id', $profil->id)->get()
            : collect(), collect());

        $sia = self::pickLegal($legalitas, ['surat izin apotek', 'sia']) ?? $cfg['sia'];

        // Nomor SIA dari DB sering berformat "SIA: 503/..."; rapikan.
        if ($sia && ! str_starts_with($sia, '[ISI')) {
            $sia = trim(preg_replace('/^(SIA\s*:\s*)/i', '', $sia));
        }

        $apotekerNama = ($apa?->nama && ! str_contains($apa->nama, 'belum'))
            ? $apa->nama : $cfg['apoteker_nama'];
        $apotekerSipa = ($apa?->no_sipa)
            ? trim(preg_replace('/^(SIPA\s*:\s*)/i', '', $apa->no_sipa))
            : $cfg['apoteker_sipa'];

        $wa = self::kontak($kontaks, 'WhatsApp');
        $waNomor = self::toWaDigits($wa?->url ?? $wa?->nilai) ?? $cfg['wa_nomor'];
        // Jangan tampilkan nomor DB yang masih placeholder berisi X.
        if ($wa && str_contains($wa->nilai ?? '', 'X')) {
            $waTampil = $cfg['wa_tampil'];
            $waNomor = $cfg['wa_nomor'];
        } else {
            $waTampil = $wa?->nilai ?? $cfg['wa_tampil'];
        }

        $alamat = ($profil?->alamat && ! str_contains($profil->alamat, 'belum diisi'))
            ? $profil->alamat : $cfg['alamat'];
        $linkMaps = ($profil?->link_maps && $profil->link_maps !== 'https://maps.google.com')
            ? $profil->link_maps : $cfg['link_maps'];

        $jamList = self::jamList($jamDb, $cfg);
        $status = self::status($jamList);

        return [
            'nama' => $profil?->nama_apotek ?? $cfg['nama'],
            'pemilik_apotek' => ($profil?->pemilik_apotek ?: ($cfg['pemilik_apotek'] ?? 'apt. Haidar')),
            'tagline' => $cfg['tagline'],
            'profil' => $profil?->profil,
            'alamat' => $alamat,
            'alamat_singkat' => $cfg['alamat_singkat'],
            'link_maps' => $linkMaps,
            'maps_embed' => $cfg['maps_embed'],
            'wa_nomor' => $waNomor,
            'wa_tampil' => $waTampil,
            'wa_link' => 'https://wa.me/'.$waNomor,
            'telepon' => self::kontak($kontaks, 'Telepon')?->nilai ?? $cfg['telepon'],
            'email' => self::kontak($kontaks, 'Email')?->nilai ?? $cfg['email'],
            'instagram' => self::kontak($kontaks, 'Instagram')?->url ?? $cfg['instagram'],
            'facebook' => self::kontak($kontaks, 'Facebook')?->url ?? $cfg['facebook'],
            'tiktok' => $cfg['tiktok'],
            'sia' => $sia,
            'apoteker_nama' => $apotekerNama,
            'apoteker_jabatan' => $apa?->jabatan ?? $cfg['apoteker_jabatan'],
            'apoteker_sipa' => $apotekerSipa,
            'jam' => $jamList,
            'jam_ringkas' => $cfg['jam_ringkas'],
            'is_buka' => $status['buka'],
            'status_label' => $status['buka'] ? 'Buka' : 'Tutup',
            'status_info' => $status['info'],
            'disclaimer' => $cfg['disclaimer'],
            'kategori_publik' => $cfg['kategori_publik'],
        ];
    }

    public static function waLink(string $pesan = ''): string
    {
        $a = self::get();
        $url = 'https://wa.me/'.$a['wa_nomor'];

        return $pesan !== '' ? $url.'?text='.rawurlencode($pesan) : $url;
    }

    /** Daftar jam [{hari, buka, tutup, libur, keterangan}] dari DB, fallback config. */
    protected static function jamList(Collection $jamDb, array $cfg): array
    {
        if ($jamDb->isNotEmpty()) {
            return $jamDb->map(fn ($j) => [
                'hari' => $j->hari,
                'buka' => $j->jam_buka ? Carbon::parse($j->jam_buka)->format('H:i') : null,
                'tutup' => $j->jam_tutup ? Carbon::parse($j->jam_tutup)->format('H:i') : null,
                'libur' => (bool) $j->libur,
                'keterangan' => $j->keterangan,
            ])->values()->all();
        }
        $out = [];
        foreach ($cfg['jam'] as $hari => $j) {
            $out[] = ['hari' => $hari, 'buka' => $j['buka'], 'tutup' => $j['tutup'],
                'libur' => $j['libur'], 'keterangan' => $j['libur'] ? 'Tutup' : null];
        }

        return $out;
    }

    /** Status Buka/Tutup otomatis berdasarkan hari + jam saat ini (WIB). */
    protected static function status(array $jamList): array
    {
        try {
            $now = Carbon::now('Asia/Jakarta');
            // Carbon: 0=Minggu..6=Sabtu; map ke Senin..Minggu ala DB.
            $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][$now->dayOfWeek];
            $hariIni = collect($jamList)->firstWhere('hari', $namaHari);

            if (! $hariIni || ($hariIni['libur'] ?? false) || ! $hariIni['buka']) {
                return ['buka' => false, 'info' => 'Tutup hari ini ('.$namaHari.')'];
            }
            $buka = Carbon::parse($hariIni['buka'], 'Asia/Jakarta');
            $tutup = Carbon::parse($hariIni['tutup'], 'Asia/Jakarta');
            if ($now->between($buka, $tutup)) {
                return ['buka' => true, 'info' => 'Buka hari ini s.d. '.$tutup->format('H:i').' WIB'];
            }
            if ($now->lt($buka)) {
                return ['buka' => false, 'info' => 'Buka pukul '.$buka->format('H:i').' WIB'];
            }

            return ['buka' => false, 'info' => 'Sudah tutup, buka kembali sesuai jadwal'];
        } catch (\Throwable) {
            return ['buka' => false, 'info' => ''];
        }
    }

    protected static function kontak(Collection $kontaks, string $jenis): ?object
    {
        return $kontaks->first(fn ($k) => strtolower(trim($k->jenis)) === strtolower($jenis));
    }

    protected static function pickLegal(Collection $legalitas, array $keywords): ?string
    {
        foreach ($legalitas as $l) {
            foreach ($keywords as $kw) {
                if (str_contains(strtolower($l->nama_dokumen ?? ''), $kw)) {
                    return $l->nomor ?: null;
                }
            }
        }

        return null;
    }

    /** Ubah nilai/no WA apapun menjadi digit internasional (62...). */
    protected static function toWaDigits(?string $raw): ?string
    {
        if (! $raw || str_contains($raw, 'X') || str_contains($raw, '[ISI')) {
            return null;
        }
        if (preg_match('/wa\.me\/(\d+)/', $raw, $m)) {
            return $m[1];
        }
        $d = preg_replace('/\D+/', '', $raw);
        if (! $d) {
            return null;
        }
        if (str_starts_with($d, '08')) {
            return '62'.substr($d, 1);
        }
        if (str_starts_with($d, '8')) {
            return '62'.$d;
        }

        return $d;
    }

    protected static function safe(callable $fn, mixed $fallback = null): mixed
    {
        try {
            return $fn();
        } catch (\Throwable) {
            return $fallback;
        }
    }
}
