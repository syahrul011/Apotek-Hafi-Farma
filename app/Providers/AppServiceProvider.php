<?php

namespace App\Providers;

use App\Support\ApotekInfo;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Satu sumber data apotek (config/apotek.php + override database admin)
        // dibagikan ke SEMUA view publik sebagai $apotek. Semua link WhatsApp
        // memakai $apotek['wa_link'] agar tidak hardcoded dan tidak ganda.
        // Variabel lama ($waLink, $waNumber, $profilGlobal, $jamGlobal)
        // dipertahankan sebagai alias agar view lama tidak error.
        try {
            $apotek = ApotekInfo::get();
        } catch (\Throwable) {
            $apotek = config('apotek');
            $apotek['wa_link'] = 'https://wa.me/' . ($apotek['wa_nomor'] ?? '62812XXXXXXXX');
            $apotek['is_buka'] = false;
            $apotek['status_label'] = 'Tutup';
            $apotek['status_info'] = '';
        }

        View::share('apotek', $apotek);
        View::share('waLink', $apotek['wa_link'] ?? '#');
        View::share('waNumber', $apotek['wa_tampil'] ?? '');
        View::share('profilGlobal', null);
        View::share('jamGlobal', collect($apotek['jam'] ?? []));
    }
}
