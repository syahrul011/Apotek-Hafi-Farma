<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($apotek['nama'] ?? 'Apotek Hafi Farma')) | Apotek Terpercaya Keluarga Anda</title>
    <meta name="description" content="@yield('description', 'Apotek Hafi Farma - Obat dari distributor (PBF) resmi, konsultasi dengan apoteker, dan layanan tebus resep dokter yang aman.')">
    <meta property="og:title" content="@yield('title', ($apotek['nama'] ?? 'Apotek Hafi Farma'))">
    <meta property="og:description" content="@yield('description', 'Apotek Hafi Farma - Layanan kefarmasian terpercaya berizin resmi.')">
    <meta property="og:type" content="website">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Alpine.js (Lightweight & Reactive) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .btn {
            white-space: nowrap;
        }
        .nav-link {
            white-space: nowrap;
            flex-shrink: 0;
            padding: 0.5rem 0.7rem;
        }
        .nav-link::after {
            left: 0.7rem;
            right: 0.7rem;
        }
        @media (min-width: 1200px) {
            .nav-link {
                padding: 0.5rem 0.875rem;
            }
            .nav-link::after {
                left: 0.875rem;
                right: 0.875rem;
            }
        }
        .product-card-img-wrap {
            width: 100%;
            height: 190px;
            aspect-ratio: auto;
            padding: 2.35rem 1.25rem 0.75rem;
            background: #FFFFFF;
        }
        .product-card-img-wrap img {
            width: auto;
            height: 100%;
            aspect-ratio: 1 / 1;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
    </style>
    @stack('styles')
</head>
<body x-data="{ mobileMenu: false }"
      @keydown.window.escape="mobileMenu = false">

    <!-- ==================== NAVBAR UTAMA ==================== -->
    <nav class="navbar" id="navbar" aria-label="Navigasi utama">
        <div class="navbar-inner">
            <!-- Brand Logo -->
            <a href="{{ route('beranda') }}" class="nav-logo" aria-label="{{ $apotek['nama'] ?? 'Apotek Hafi Farma' }} - Beranda">
                <img src="{{ asset('images/logo.png') }}" alt="{{ $apotek['nama'] ?? 'Apotek Hafi Farma' }}" width="44" height="44" style="border-radius: 50%; object-fit: cover; border: 2px solid var(--border); box-shadow: 0 2px 8px rgba(26,31,110,0.15);">
                <div>
                    <div style="font-size: 1.1875rem; font-weight: 800; color: var(--navy); line-height: 1.15; letter-spacing: -0.02em;">
                        Hafi Farma
                    </div>
                    <div style="font-size: 0.6875rem; font-weight: 700; color: var(--red); text-transform: uppercase; letter-spacing: 0.06em;">
                        Apotek & Pelayanan Medis
                    </div>
                </div>
            </a>

            <!-- Menu desktop -->
            <div class="nav-menu" id="desktopNavMenu">
                <a href="{{ route('beranda') }}" class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('tentang') }}" class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang Kami</a>
                <a href="{{ route('layanan') }}" class="nav-link {{ request()->routeIs('layanan') ? 'active' : '' }}">Layanan</a>
                <a href="{{ route('produk.index') }}" class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}">Produk</a>
                <a href="{{ route('edukasi.index') }}" class="nav-link {{ request()->routeIs('edukasi.*') ? 'active' : '' }}">Edukasi</a>
                <a href="{{ route('kegiatan.index') }}" class="nav-link {{ request()->routeIs('kegiatan.*') ? 'active' : '' }}">Kegiatan</a>
                <a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a>
            </div>

            <div style="display: flex; align-items: center; gap: 0.75rem; flex-shrink: 0;">
                <!-- Tombol Akun / Masuk Pelanggan -->
                @auth
                <!-- Ikon Keranjang Belanja -->
                <a href="{{ route('cart.index') }}" style="position: relative; display: flex; align-items: center; justify-content: center; width: 38px; height: 38px; border-radius: 50%; background: #FFFFFF; border: 1.5px solid #CBD5E1; color: var(--navy, #1A1F6E); text-decoration: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05);" aria-label="Keranjang Belanja" title="Keranjang Belanja">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>
                    @if(auth()->user()->cart_items_count > 0)
                    <span style="position: absolute; top: -4px; right: -4px; background: var(--red, #E63946); color: white; font-size: 0.6875rem; font-weight: 800; min-width: 18px; height: 18px; border-radius: 999px; display: flex; align-items: center; justify-content: center; padding: 0 4px; box-shadow: 0 2px 5px rgba(230,57,70,0.4);">
                        {{ auth()->user()->cart_items_count }}
                    </span>
                    @endif
                </a>

                <div style="position: relative;" x-data="{ userMenu: false }" @click.outside="userMenu = false">
                    <button type="button" @click="userMenu = !userMenu" style="display: flex; align-items: center; gap: 0.5rem; background: #FFFFFF; border: 1.5px solid #CBD5E1; padding: 0.35rem 0.75rem; border-radius: 999px; cursor: pointer; color: #1E293B; font-weight: 600; font-size: 0.8125rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); white-space: nowrap;">
                        <span style="width: 24px; height: 24px; border-radius: 50%; background: var(--navy, #1A1F6E); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span>{{ Str::words(auth()->user()->name, 1, '') }}</span>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div x-show="userMenu" style="display: none; position: absolute; right: 0; top: 120%; width: 190px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); padding: 0.5rem 0; z-index: 1000;">
                        <a href="{{ route('akun.index') }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1rem; color: #1E293B; font-size: 0.8125rem; font-weight: 600; text-decoration: none;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Akun Saya
                        </a>
                        <a href="{{ route('pesanan.index') }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1rem; color: #1E293B; font-size: 0.8125rem; font-weight: 600; text-decoration: none;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            Pesanan Saya
                        </a>
                        <a href="{{ route('akun.alamat') }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1rem; color: #1E293B; font-size: 0.8125rem; font-weight: 600; text-decoration: none;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            Alamat Kirim
                        </a>
                        <div style="height: 1px; background: #F1F5F9; margin: 0.25rem 0;"></div>
                        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                            @csrf
                            <button type="submit" style="width: 100%; text-align: left; background: none; border: none; padding: 0.6rem 1rem; color: #DC2626; font-size: 0.8125rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 0.5rem;">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" class="btn btn-sm" style="background: #FFFFFF; color: var(--navy, #1A1F6E); border: 1.5px solid var(--navy, #1A1F6E); font-weight: 700; text-decoration: none; padding: 0.45rem 0.875rem; border-radius: 8px; font-size: 0.8125rem; display: inline-flex; align-items: center; gap: 0.375rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    Masuk
                </a>
                @endauth

                <!-- Hamburger (mobile) -->
                <button type="button" @click="mobileMenu = !mobileMenu" :aria-expanded="mobileMenu.toString()" aria-label="Buka menu navigasi" id="hamburgerBtn" class="hamburger-btn">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Drawer menu mobile -->
        <div x-show="mobileMenu"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="mobile-drawer"
             id="mobileDrawer"
             style="display: none;">
            <a href="{{ route('beranda') }}" class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('tentang') }}" class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang Kami</a>
            <a href="{{ route('layanan') }}" class="nav-link {{ request()->routeIs('layanan') ? 'active' : '' }}">Layanan</a>
            <a href="{{ route('produk.index') }}" class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}">Produk</a>
            <a href="{{ route('edukasi.index') }}" class="nav-link {{ request()->routeIs('edukasi.*') ? 'active' : '' }}">Edukasi</a>
            <a href="{{ route('kegiatan.index') }}" class="nav-link {{ request()->routeIs('kegiatan.*') ? 'active' : '' }}">Kegiatan</a>
            <a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a>

            @auth
            <div style="border-top: 1px solid #E2E8F0; margin-top: 0.5rem; padding-top: 0.5rem;">
                <div style="font-size: 0.75rem; color: #64748B; padding: 0.25rem 0.5rem; text-transform: uppercase; font-weight: 700;">
                    Akun: {{ auth()->user()->name }}
                </div>
                <a href="{{ route('akun.index') }}" class="nav-link {{ request()->routeIs('akun.*') ? 'active' : '' }}">Akun Saya</a>
                <a href="{{ route('pesanan.index') }}" class="nav-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">Pesanan Saya</a>
                <form method="POST" action="{{ route('logout') }}" style="margin-top: 0.25rem;">
                    @csrf
                    <button type="submit" class="nav-link" style="width: 100%; text-align: left; background: none; border: none; color: #DC2626; font-weight: 600; cursor: pointer;">
                        Keluar
                    </button>
                </form>
            </div>
            @else
            <div style="border-top: 1px solid #E2E8F0; margin-top: 0.5rem; padding-top: 0.5rem; display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="{{ route('login') }}" class="btn" style="background: var(--navy, #1A1F6E); color: white; justify-content: center;">
                    Masuk ke Akun
                </a>
                <a href="{{ route('register') }}" class="btn" style="background: #F1F5F9; color: var(--navy, #1A1F6E); border: 1px solid #CBD5E1; justify-content: center;">
                    Daftar Akun Baru
                </a>
            </div>
            @endauth

            <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo ' . ($apotek['nama'] ?? 'Apotek Hafi Farma') . ', saya ingin bertanya.') }}" target="_blank" rel="noopener" class="btn btn-wa" style="width: 100%; justify-content: center; margin-top: 0.5rem;">
                Chat WhatsApp
            </a>
        </div>
    </nav>

    <!-- ==================== NOTIFIKASI ==================== -->
    @if(session('success'))
    <div class="toast-container" id="toast-container">
        <div class="toast toast-success">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="toast-container" id="toast-container">
        <div class="toast toast-error">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    </div>
    @endif

    <!-- ==================== KONTEN HALAMAN ==================== -->
    <main>
        @yield('content')
    </main>

    <!-- ==================== NAVIGASI BAWAH (MOBILE) ==================== -->
    <nav class="mobile-bottom-nav" aria-label="Navigasi cepat seluler">
        <a href="{{ route('beranda') }}" class="mobile-nav-item {{ request()->routeIs('beranda') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>Beranda</span>
        </a>
        <a href="{{ route('produk.index') }}" class="mobile-nav-item {{ request()->routeIs('produk.*') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 16.3c2.2 0 4-1.83 4-4.05 0-1.16-.57-2.26-1.71-3.19S7.29 6.75 7 5.3c-.29 1.45-1.14 2.84-2.29 3.76S3 11.1 3 12.25c0 2.22 1.8 4.05 4 4.05z"/><path d="M12.56 6.6A10.97 10.97 0 0 0 14 3.02c.5 2.5 2 4.9 4 6.5s3 3.5 3 5.5a6.98 6.98 0 0 1-11.91 4.97"/></svg>
            <span>Produk</span>
        </a>
        <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo ' . ($apotek['nama'] ?? 'Apotek Hafi Farma') . ', saya ingin bertanya.') }}" target="_blank" rel="noopener" class="mobile-nav-item" aria-label="Chat WhatsApp">
            <div class="mobile-nav-item-highlight" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="white" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
            </div>
            <span style="font-weight: 700; color: #25D366; margin-top: 2px;">WhatsApp</span>
        </a>
        <a href="{{ route('edukasi.index') }}" class="mobile-nav-item {{ request()->routeIs('edukasi.*') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            <span>Edukasi</span>
        </a>
        @auth
        <a href="{{ route('akun.index') }}" class="mobile-nav-item {{ request()->routeIs('akun.*') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span>Akun</span>
        </a>
        @else
        <a href="{{ route('login') }}" class="mobile-nav-item {{ request()->routeIs('login') ? 'active' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
            <span>Masuk</span>
        </a>
        @endauth
    </nav>

    <!-- ==================== TOMBOL WHATSAPP MELAYANG ==================== -->
    <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo ' . ($apotek['nama'] ?? 'Apotek Hafi Farma') . ', saya ingin bertanya.') }}"
       target="_blank" rel="noopener" class="wa-float" aria-label="Chat WhatsApp {{ $apotek['nama'] ?? 'Apotek Hafi Farma' }}">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
    </a>

    <!-- ==================== FOOTER ==================== -->
    <footer style="background: linear-gradient(135deg, #0F1450 0%, #1A1F6E 60%, #0F1450 100%); color: #B8BCDF; padding: 4rem 0 2rem; border-top: 3px solid var(--red, #E63946);">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2.5rem; margin-bottom: 3rem;">
                <!-- Brand -->
                <div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" width="40" height="40" style="border-radius: 50%; border: 2px solid rgba(230,57,70,0.5);">
            <span style="color: white; font-weight: 800; font-size: 1.1875rem;">{{ $apotek['nama'] ?? 'Apotek Hafi Farma' }}</span>
                    </div>
                    <p style="font-size: 0.875rem; line-height: 1.7; margin-bottom: 1.25rem;">
                        Obat dari distributor (PBF) resmi, konsultasi dengan apoteker, dan layanan tebus resep dokter yang aman.
                    </p>
                    <div style="background: #1E293B; border-radius: 8px; padding: 0.75rem 1rem; font-size: 0.75rem; line-height: 1.6; border: 1px solid #334155;">
                        <div style="color: #F8FAFC; font-weight: 600; margin-bottom: 0.25rem;">Legalitas:</div>
                        <div>SIA No. {{ $apotek['sia'] ?? '[ISI NOMOR SIA ASLI]' }}</div>
                        <div>{{ $apotek['apoteker_jabatan'] ?? 'Apoteker Penanggung Jawab' }}: {{ $apotek['apoteker_nama'] ?? '' }}</div>
                        <div>SIPA: {{ $apotek['apoteker_sipa'] ?? '[ISI NOMOR SIPA]' }}</div>
                    </div>
                </div>

                <!-- Menu ringkas -->
                <div>
                    <h4 style="color: white; font-weight: 700; margin-bottom: 1.25rem; font-size: 0.9375rem; text-transform: uppercase; letter-spacing: 0.05em;">Menu</h4>
                    <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 0.625rem; font-size: 0.875rem;">
                        <li><a href="{{ route('beranda') }}" class="footer-link">Beranda</a></li>
                        <li><a href="{{ route('tentang') }}" class="footer-link">Tentang Kami</a></li>
                        <li><a href="{{ route('layanan') }}" class="footer-link">Layanan</a></li>
                        <li><a href="{{ route('produk.index') }}" class="footer-link">Produk</a></li>
                        <li><a href="{{ route('edukasi.index') }}" class="footer-link">Edukasi</a></li>
                        <li><a href="{{ route('kegiatan.index') }}" class="footer-link">Kegiatan</a></li>
                        <li><a href="{{ route('kontak') }}" class="footer-link">Kontak</a></li>
                    </ul>
                </div>

                <!-- Jam buka -->
                <div>
                    <h4 style="color: white; font-weight: 700; margin-bottom: 1.25rem; font-size: 0.9375rem; text-transform: uppercase; letter-spacing: 0.05em;">Jam Buka</h4>
                    <div style="font-size: 0.875rem; display: flex; flex-direction: column; gap: 0.5rem;">
                        @foreach(($apotek['jam'] ?? []) as $j)
                        <div style="display: flex; justify-content: space-between; gap: 1rem; border-bottom: 1px dashed #1E293B; padding-bottom: 0.375rem;">
                            <span>{{ $j['hari'] }}</span>
                            @if($j['libur'] ?? false)
                                <span style="color: #FCA5A5; font-weight: 600;">Tutup</span>
                            @else
                                <span style="color: #6EE7B7; font-weight: 600;">{{ substr($j['buka'] ?? '', 0, 5) }}–{{ substr($j['tutup'] ?? '', 0, 5) }}</span>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <p style="margin-top: 1rem; font-size: 0.8125rem;">
                        Status saat ini:
                        <strong style="color: {{ ($apotek['is_buka'] ?? false) ? '#6EE7B7' : '#FCA5A5' }};">{{ $apotek['status_label'] ?? 'Tutup' }}</strong>
                        @if(!empty($apotek['status_info'])) — {{ $apotek['status_info'] }} @endif
                    </p>
                </div>

                <!-- Kontak -->
                <div>
                    <h4 style="color: white; font-weight: 700; margin-bottom: 1.25rem; font-size: 0.9375rem; text-transform: uppercase; letter-spacing: 0.05em;">Kontak</h4>
                    <div style="font-size: 0.875rem; display: flex; flex-direction: column; gap: 0.875rem;">
                        <a href="{{ $apotek['wa_link'] }}" target="_blank" rel="noopener" class="footer-link" style="display: flex; align-items: center; gap: 0.625rem; color: #E2E8F0;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            <span>{{ $apotek['wa_tampil'] ?? '' }}</span>
                        </a>
                        <span style="display: flex; align-items: flex-start; gap: 0.625rem;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="margin-top: 2px; flex-shrink: 0;"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>{{ $apotek['alamat'] ?? '' }}</span>
                        </span>
                        @if(!empty($apotek['telepon']) && !str_contains($apotek['telepon'], '[ISI'))
                        <span>Telp: {{ $apotek['telepon'] }}</span>
                        @endif
                        <span style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                            @if(!empty($apotek['instagram']) && !str_contains($apotek['instagram'], '[ISI'))
                            <a href="{{ $apotek['instagram'] }}" target="_blank" rel="noopener" class="footer-link">Instagram</a>
                            @endif
                            @if(!empty($apotek['facebook']) && !str_contains($apotek['facebook'], '[ISI'))
                            <a href="{{ $apotek['facebook'] }}" target="_blank" rel="noopener" class="footer-link">Facebook</a>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Disclaimer + copyright -->
            <div style="border-top: 1px solid #1E293B; padding-top: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
                <p style="font-size: 0.75rem; color: #94A3B8; line-height: 1.6; margin: 0;">
                    {{ $apotek['disclaimer'] ?? 'Informasi di website ini tidak menggantikan konsultasi dengan tenaga kesehatan.' }}
                </p>
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem; font-size: 0.8125rem;">
                    <p style="margin: 0; color: #94A3B8;">© {{ date('Y') }} {{ $apotek['nama'] ?? 'Apotek Hafi Farma' }}. Hak Cipta Dilindungi Undang-Undang.</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function () {
            const navbar = document.getElementById('navbar');
            if (navbar) {
                if (window.scrollY > 15) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }
        });

        // Tampilkan menu desktop / hamburger sesuai lebar layar
        function updateLayout() {
            const isDesktop = window.innerWidth >= 1024;
            const menu = document.getElementById('desktopNavMenu');
            const hamburger = document.getElementById('hamburgerBtn');
            const drawer = document.getElementById('mobileDrawer');
            if (menu) menu.style.display = isDesktop ? 'flex' : 'none';
            if (hamburger) hamburger.style.display = isDesktop ? 'none' : 'block';
            if (!isDesktop && drawer && drawer.style.display !== 'none') {
                // biarkan Alpine mengatur tampil/sembunyi drawer
            }
        }

        updateLayout();
        window.addEventListener('resize', updateLayout);

        // Auto dismiss toast
        setTimeout(function() {
            const toast = document.getElementById('toast-container');
            if (toast) {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.4s';
                setTimeout(() => toast.remove(), 400);
            }
        }, 4000);
    </script>

    @stack('scripts')
</body>
</html>
