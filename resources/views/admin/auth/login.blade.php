<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Apotek Hafi Farma</title>
    <meta name="description" content="Portal Administrasi Apotek Hafi Farma">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            font-family: 'Inter', sans-serif;
            min-height: 100%;
            height: 100%;
        }
        body {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
            background: #0B0F2E;
            overflow-x: hidden;
        }

        /* ---- LEFT PANEL ---- */
        .left-panel {
            display: none;
            flex: 1;
            background: linear-gradient(135deg, #0B0F2E 0%, #1A1F6E 50%, #0B0F2E 100%);
            position: relative;
            overflow: hidden;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 3rem;
        }
        @media (min-width: 900px) { .left-panel { display: flex; } }

        .left-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 30% 30%, rgba(230,57,70,0.18) 0%, transparent 55%),
                radial-gradient(circle at 75% 70%, rgba(37,99,235,0.2) 0%, transparent 50%);
            pointer-events: none;
        }
        .left-panel-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
        }

        .float-icon {
            position: absolute;
            opacity: 0.07;
            animation: floatAnim var(--dur, 8s) ease-in-out infinite;
            animation-delay: var(--delay, 0s);
        }
        @keyframes floatAnim {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-18px) rotate(6deg); }
        }

        .left-content { position: relative; z-index: 1; text-align: center; max-width: 380px; }

        .left-logo-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 118px;
            height: 118px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            border: 2px solid rgba(230,57,70,0.4);
            box-shadow: 0 0 60px rgba(230,57,70,0.22), 0 0 30px rgba(26,31,110,0.4);
            margin-bottom: 1.75rem;
            backdrop-filter: blur(10px);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }
        .left-logo-wrap:hover {
            transform: scale(1.05);
            box-shadow: 0 0 80px rgba(230,57,70,0.35), 0 0 40px rgba(26,31,110,0.5);
        }
        .left-logo-wrap img { width: 96px; height: 96px; border-radius: 50%; object-fit: cover; }

        .left-title { font-size: 2.1rem; font-weight: 900; color: #FFFFFF; letter-spacing: -0.03em; line-height: 1.2; margin-bottom: 0.75rem; }
        .left-title span { background: linear-gradient(90deg, #E63946, #FF6B7A); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .left-subtitle { font-size: 0.9375rem; color: #8892B0; line-height: 1.65; margin-bottom: 2rem; }

        .feature-list { display: flex; flex-direction: column; gap: 0.875rem; text-align: left; }
        .feature-item { display: flex; align-items: center; gap: 0.75rem; color: #B8BCDF; font-size: 0.875rem; }
        .feature-icon {
            width: 32px; height: 32px; border-radius: 8px;
            background: rgba(230,57,70,0.15);
            border: 1px solid rgba(230,57,70,0.25);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }

        .left-badge {
            display: inline-flex; align-items: center; gap: 0.375rem;
            background: rgba(230,57,70,0.1); border: 1px solid rgba(230,57,70,0.3);
            color: #FF8A93; font-size: 0.75rem; font-weight: 600;
            padding: 0.375rem 0.875rem; border-radius: 100px; margin-top: 2rem;
            letter-spacing: 0.04em; text-transform: uppercase;
        }
        .left-badge-dot { width: 6px; height: 6px; border-radius: 50%; background: #E63946; animation: blink 2s infinite; }
        @keyframes blink { 0%,100%{opacity:1;transform:scale(1);} 50%{opacity:0.5;transform:scale(0.8);} }

        /* ---- RIGHT PANEL ---- */
        .right-panel {
            width: 100%; max-width: 100%;
            display: flex; align-items: center; justify-content: center;
            padding: 2.5rem 1.5rem;
            background: #F8FAFC;
            position: relative; overflow-y: auto;
            min-height: 100vh;
        }
        @media (min-width: 900px) {
            .right-panel { width: 490px; flex-shrink: 0; max-width: 490px; min-height: 100vh; }
        }

        .right-panel::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 4px;
            background: linear-gradient(90deg, #E63946, #1A1F6E, #E63946);
            background-size: 200% 100%;
            animation: shimmer 3s linear infinite;
        }
        @keyframes shimmer { 0%{background-position:-200% 0;} 100%{background-position:200% 0;} }

        .login-box { width: 100%; max-width: 390px; animation: slideUp 0.5s cubic-bezier(0.22,1,0.36,1) both; }
        @keyframes slideUp { from{opacity:0;transform:translateY(24px);} to{opacity:1;transform:translateY(0);} }

        .mobile-header { display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: 2rem; }
        @media (min-width: 900px) { .mobile-header { display: none; } }
        .mobile-logo-wrap { width: 80px; height: 80px; border-radius: 50%; border: 2.5px solid rgba(230,57,70,0.45); box-shadow: 0 8px 24px rgba(26,31,110,0.18); overflow: hidden; margin-bottom: 1rem; background: #0B0F2E; }
        .mobile-logo-wrap img { width: 100%; height: 100%; object-fit: cover; }

        .login-heading { font-size: 1.75rem; font-weight: 800; color: #0B0F2E; letter-spacing: -0.03em; margin-bottom: 0.375rem; }
        .login-subheading { font-size: 0.875rem; color: #64748B; margin-bottom: 2rem; }

        .alert { padding: 0.875rem 1rem; border-radius: 0.625rem; font-size: 0.875rem; margin-bottom: 1.25rem; display: flex; align-items: flex-start; gap: 0.625rem; }
        .alert-success { background: #DCFCE7; border: 1px solid #86EFAC; color: #166534; }
        .alert-error { background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; }
        .alert svg { flex-shrink: 0; margin-top: 1px; }

        .form-group { margin-bottom: 1.25rem; }
        .lbl { display: block; font-size: 0.8125rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem; letter-spacing: 0.01em; }

        .input-wrapper { position: relative; }
        .input-icon { position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); color: #94A3B8; pointer-events: none; transition: color 0.2s; display: flex; }
        .input-wrapper:focus-within .input-icon { color: #1A1F6E; }

        .form-ctrl {
            width: 100%;
            padding: 0.75rem 0.875rem 0.75rem 2.75rem;
            border: 1.5px solid #E2E8F0;
            border-radius: 0.625rem;
            font-size: 0.875rem;
            font-family: 'Inter', sans-serif;
            color: #1E293B;
            background: #FFFFFF;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .form-ctrl:hover { border-color: #CBD5E1; background: #FAFBFF; }
        .form-ctrl:focus { border-color: #1A1F6E; box-shadow: 0 0 0 3px rgba(26,31,110,0.1); background: #FFFFFF; }
        .form-ctrl.has-error { border-color: #EF4444; box-shadow: 0 0 0 3px rgba(239,68,68,0.1); }

        .pw-toggle { position: absolute; right: 0.875rem; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #94A3B8; padding: 0; display: flex; align-items: center; transition: color 0.2s; }
        .pw-toggle:hover { color: #1A1F6E; }

        .field-err { color: #EF4444; font-size: 0.75rem; margin-top: 0.375rem; display: flex; align-items: center; gap: 0.25rem; }

        .btn-submit {
            width: 100%; padding: 0.9rem 1.5rem;
            background: linear-gradient(135deg, #1A1F6E 0%, #0B0F2E 100%);
            color: white; font-family: 'Inter', sans-serif; font-size: 0.9375rem; font-weight: 700;
            border: none; border-radius: 0.625rem; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 0.625rem;
            position: relative; overflow: hidden;
            transition: transform 0.15s ease, box-shadow 0.2s ease;
            box-shadow: 0 4px 16px rgba(26,31,110,0.4);
        }
        .btn-submit::after { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(230,57,70,0.15) 0%, transparent 60%); opacity: 0; transition: opacity 0.3s; }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(26,31,110,0.48); }
        .btn-submit:hover::after { opacity: 1; }
        .btn-submit:active { transform: translateY(0); }
        .btn-submit:disabled { opacity: 0.8; cursor: not-allowed; transform: none; }

        .divider { display: flex; align-items: center; gap: 1rem; margin: 1.5rem 0; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #E2E8F0; }
        .divider span { font-size: 0.75rem; color: #94A3B8; }

        .back-link {
            display: inline-flex; align-items: center; gap: 0.5rem;
            color: #64748B; font-size: 0.8125rem; font-weight: 500; text-decoration: none;
            padding: 0.625rem 1rem; border-radius: 0.5rem; width: 100%; justify-content: center;
            border: 1.5px solid #E2E8F0;
            transition: background 0.2s, color 0.2s, border-color 0.2s;
        }
        .back-link:hover { background: #F1F5F9; color: #1A1F6E; border-color: #CBD5E1; }

        .sec-badge { display: flex; align-items: center; justify-content: center; gap: 0.375rem; color: #94A3B8; font-size: 0.75rem; margin-top: 1.5rem; }

        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="left-panel-grid"></div>

        <svg class="float-icon" style="top:8%;left:10%;--dur:9s;--delay:0s;" width="70" height="70" viewBox="0 0 24 24" fill="white"><path d="M19.5 3.5L18 2l-1.5 1.5L15 2l-1.5 1.5L12 2l-1.5 1.5L9 2 7.5 3.5 6 2 4.5 3.5 3 2v20l1.5-1.5L6 22l1.5-1.5L9 22l1.5-1.5L12 22l1.5-1.5L15 22l1.5-1.5L18 22l1.5-1.5L21 22V2l-1.5 1.5z"/></svg>
        <svg class="float-icon" style="bottom:10%;right:8%;--dur:11s;--delay:2s;" width="55" height="55" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        <svg class="float-icon" style="top:55%;left:5%;--dur:7s;--delay:3.5s;" width="44" height="44" viewBox="0 0 24 24" fill="white"><path d="M12 2a5 5 0 1 0 0 10A5 5 0 0 0 12 2zm0 12c-5.33 0-8 2.67-8 4v2h16v-2c0-1.33-2.67-4-8-4z"/></svg>
        <svg class="float-icon" style="top:20%;right:5%;--dur:10s;--delay:1s;" width="48" height="48" viewBox="0 0 24 24" fill="white"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/></svg>

        <div class="left-content">
            <div class="left-logo-wrap">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Apotek Hafi Farma">
            </div>

            <h1 class="left-title">Apotek<br><span>Hafi Farma</span></h1>
            <p class="left-subtitle">Portal Administrasi Website resmi Apotek Hafi Farma. Kelola konten, produk, dan layanan kesehatan.</p>

            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#E63946" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </div>
                    <span>Manajemen Profil & Informasi Apotek</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#E63946" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 16.3c2.2 0 4-1.83 4-4.05 0-1.16-.57-2.26-1.71-3.19S7.29 6.75 7 5.3c-.29 1.45-1.14 2.84-2.29 3.76S3 11.1 3 12.25c0 2.22 1.8 4.05 4 4.05z"/><path d="M12.56 6.6A10.97 10.97 0 0 0 14 3.02c.5 2.5 2 4.9 4 6.5s3 3.5 3 5.5a6.98 6.98 0 0 1-11.91 4.97"/></svg>
                    </div>
                    <span>Kelola Produk & Stok Obat</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#E63946" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    </div>
                    <span>Edukasi & Artikel Kesehatan</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#E63946" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <span>Jadwal & Kegiatan Apotek</span>
                </div>
            </div>

            <div class="left-badge">
                <div class="left-badge-dot"></div>
                Sistem Aktif & Aman
            </div>
        </div>
    </div>

    <!-- RIGHT PANEL (Login Form) -->
    <div class="right-panel">
        <div class="login-box">

            <!-- Mobile logo -->
            <div class="mobile-header">
                <div class="mobile-logo-wrap">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Apotek Hafi Farma">
                </div>
                <div style="font-size:1.05rem;font-weight:800;color:#0B0F2E;letter-spacing:-0.02em;">Apotek Hafi Farma</div>
                <div style="font-size:0.75rem;color:#64748B;margin-top:0.25rem;">Portal Administrasi</div>
            </div>

            <h1 class="login-heading">Selamat Datang 👋</h1>
            <p class="login-subheading">Masuk ke dashboard admin untuk mengelola website Anda.</p>

            @if(session('success'))
            <div class="alert alert-success">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-error">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @if($errors->has('login'))
            <div class="alert alert-error">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                <span>{{ $errors->first('login') }}</span>
            </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" id="loginForm">
                @csrf

                <div class="form-group">
                    <label class="lbl" for="username">Username</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </span>
                        <input type="text" id="username" name="username"
                            class="form-ctrl {{ $errors->has('username') ? 'has-error' : '' }}"
                            value="{{ old('username') }}"
                            required autofocus autocomplete="username"
                            placeholder="Masukkan username">
                    </div>
                    @error('username')
                    <p class="field-err">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom:1.75rem;">
                    <label class="lbl" for="password">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input type="password" id="password" name="password"
                            class="form-ctrl {{ $errors->has('password') ? 'has-error' : '' }}"
                            required autocomplete="current-password"
                            placeholder="Masukkan password">
                        <button type="button" class="pw-toggle" id="togglePw" aria-label="Tampilkan password">
                            <svg id="eyeIco" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password')
                    <p class="field-err">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="divider"><span>atau</span></div>

            <a href="{{ route('beranda') }}" class="back-link" id="backBtn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><polyline points="12 19 5 12 12 5"/></svg>
                Kembali ke Beranda Website
            </a>

            <div class="sec-badge">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Koneksi terenkripsi &amp; aman
            </div>
        </div>
    </div>

    <script>
        // Password visibility toggle
        const togglePw = document.getElementById('togglePw');
        const pwInput  = document.getElementById('password');
        const eyeIco   = document.getElementById('eyeIco');
        const EYE_OPEN   = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
        const EYE_CLOSED = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>`;
        if (togglePw) {
            togglePw.addEventListener('click', function () {
                const show = pwInput.type === 'password';
                pwInput.type = show ? 'text' : 'password';
                eyeIco.innerHTML = show ? EYE_CLOSED : EYE_OPEN;
            });
        }

        // Submit loading state
        const form      = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        if (form && submitBtn) {
            form.addEventListener('submit', function () {
                submitBtn.innerHTML = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="animation:spin 0.8s linear infinite;"><path d="M21 12a9 9 0 1 1-6.219-8.56" stroke-linecap="round"/></svg> Memproses...`;
                submitBtn.disabled = true;
            });
        }
    </script>
</body>
</html>
