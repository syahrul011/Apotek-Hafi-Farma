<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Admin Hafi Farma</title>
    <meta name="description" content="Panel Administrasi Apotek Hafi Farma">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="admin-body" style="margin:0; overflow-x:hidden;">

    <!-- Sidebar Overlay (mobile) -->
    <div class="adm-sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- ===== SIDEBAR ===== -->
    <aside class="adm-sidebar" id="admSidebar">

        <!-- Logo -->
        <div class="adm-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="adm-logo-img">
            <div>
                <div class="adm-logo-text-main">Hafi Farma</div>
                <div class="adm-logo-text-sub">Admin Panel</div>
            </div>
        </div>

        <!-- Navigation scroll area -->
        <div class="adm-nav-scroll">

            <span class="adm-nav-label">Menu Utama</span>

            <a href="{{ route('admin.dashboard') }}"
               class="adm-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.pesanan.index') }}"
               class="adm-nav-item {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
                Pesanan Masuk
            </a>

            <a href="{{ route('admin.resep.index') }}"
               class="adm-nav-item {{ request()->routeIs('admin.resep.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
                Resep Dokter
            </a>

            <a href="{{ route('admin.produk.index') }}"
               class="adm-nav-item {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/>
                </svg>
                Produk
            </a>

            <a href="{{ route('admin.kategori.index') }}"
               class="adm-nav-item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 6h16M4 12h8M4 18h4"/>
                </svg>
                Kategori Produk
            </a>

            <a href="{{ route('admin.artikel.index') }}"
               class="adm-nav-item {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
                </svg>
                Artikel
            </a>

            <a href="{{ route('admin.faq.index') }}"
               class="adm-nav-item {{ request()->routeIs('admin.faq.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                FAQ
            </a>

            <a href="{{ route('admin.berita.index') }}"
               class="adm-nav-item {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/>
                    <path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/>
                </svg>
                Berita
            </a>

            <a href="{{ route('admin.promo.index') }}"
               class="adm-nav-item {{ request()->routeIs('admin.promo.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 12 20 22 4 22 4 12"/>
                    <rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/>
                    <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/>
                    <path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>
                </svg>
                Promo
            </a>

            <a href="{{ route('admin.galeri.index') }}"
               class="adm-nav-item {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                    <circle cx="8.5" cy="8.5" r="1.5"/>
                    <polyline points="21 15 16 10 5 21"/>
                </svg>
                Galeri
            </a>

            <span class="adm-nav-label" style="margin-top: 0.25rem;">Pengaturan</span>

            <a href="{{ route('admin.profil.index') }}"
               class="adm-nav-item {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                Profil Apotek
            </a>

            <a href="{{ route('admin.tim.index') }}"
               class="adm-nav-item {{ request()->routeIs('admin.tim.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                Tim Apoteker
            </a>

            <a href="{{ route('admin.legalitas.index') }}"
               class="adm-nav-item {{ request()->routeIs('admin.legalitas.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                    <polyline points="10 9 9 9 8 9"/>
                </svg>
                Legalitas
            </a>

            <a href="{{ route('admin.jam.index') }}"
               class="adm-nav-item {{ request()->routeIs('admin.jam.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
                Jam Operasional
            </a>

            <a href="{{ route('admin.kontak.index') }}"
               class="adm-nav-item {{ request()->routeIs('admin.kontak.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.11 12 19.79 19.79 0 0 1 1 4.35 2 2 0 0 1 2.96 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                </svg>
                Kontak
            </a>

        </div>

        <!-- Bottom actions -->
        <div class="adm-sidebar-bottom">
            <a href="{{ route('beranda') }}" target="_blank" class="adm-nav-item" style="margin-bottom: 2px;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="2" y1="12" x2="22" y2="12"/>
                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                </svg>
                Lihat Website
            </a>
            <form method="POST" action="{{ route('admin.logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="adm-nav-item adm-nav-item-danger" style="font-family: 'Inter', sans-serif;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- ===== MAIN ===== -->
    <div class="adm-main" id="admMain">

        <!-- Topbar -->
        <header class="adm-topbar">
            <div class="adm-topbar-left">
                <button class="adm-hamburger" id="admHamburger" onclick="toggleSidebar()" aria-label="Toggle sidebar">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
                <h1 class="adm-page-title">@yield('page-title', 'Dashboard')</h1>
            </div>

            <div class="adm-topbar-right">
                <div class="adm-admin-info">
                    <div class="adm-admin-name">{{ session('admin_nama', 'Admin') }}</div>
                    <div class="adm-admin-role">Administrator</div>
                </div>
                <div class="adm-avatar">{{ strtoupper(substr(session('admin_nama', 'A'), 0, 1)) }}</div>
            </div>
        </header>

        <!-- Toast Notifications -->
        @if(session('success') || session('error'))
        <div class="adm-toast-wrap" id="admToastWrap">
            @if(session('success'))
            <div class="adm-toast adm-toast-success">
                <svg viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            @endif
            @if(session('error'))
            <div class="adm-toast adm-toast-error">
                <svg viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
            @endif
        </div>
        @endif

        <!-- Page Content -->
        <div class="adm-content">
            @hasSection('breadcrumb')
            <nav class="adm-breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <span class="adm-breadcrumb-sep">/</span>
                @yield('breadcrumb')
            </nav>
            @endif

            @yield('content')
        </div>
    </div>

    @livewireScripts

    <script>
        /* ---- Sidebar toggle ---- */
        let sidebarOpen = window.innerWidth >= 1024;

        function openSidebar() {
            document.getElementById('admSidebar').classList.add('open');
            document.getElementById('sidebarOverlay').classList.add('active');
            sidebarOpen = true;
        }

        function closeSidebar() {
            document.getElementById('admSidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('active');
            sidebarOpen = false;
        }

        function toggleSidebar() {
            if (sidebarOpen) { closeSidebar(); } else { openSidebar(); }
        }

        /* On resize, handle sidebar state */
        function handleResize() {
            if (window.innerWidth >= 1024) {
                document.getElementById('admSidebar').classList.remove('open');
                document.getElementById('sidebarOverlay').classList.remove('active');
                sidebarOpen = true; // sidebar visible via CSS on desktop
            } else {
                sidebarOpen = false;
            }
        }

        window.addEventListener('resize', handleResize);
        handleResize();

        /* ---- Auto-dismiss toast ---- */
        setTimeout(function () {
            var wrap = document.getElementById('admToastWrap');
            if (wrap) {
                wrap.style.transition = 'opacity 0.5s';
                wrap.style.opacity = '0';
                setTimeout(function () { if (wrap) wrap.remove(); }, 500);
            }
        }, 4500);

        /* ---- Delete confirmation ---- */
        function confirmDelete(formId) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini?\nTindakan ini tidak dapat dibatalkan.')) {
                document.getElementById(formId).submit();
            }
        }
    </script>

    @stack('scripts')
</body>
</html>