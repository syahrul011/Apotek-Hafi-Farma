@extends('layouts.app')

@section('title', 'Masuk ke Akun - Apotek Hafi Farma')
@section('description', 'Masuk ke akun pelanggan Apotek Hafi Farma untuk memesan obat, suplemen, dan memantau status pesanan.')

@section('content')
<div style="min-height: calc(100vh - 200px); background: #F8FAFC; display: flex; align-items: center; justify-content: center; padding: 3rem 1rem;">
    <div style="width: 100%; max-width: 440px;">

        <!-- Card Auth -->
        <div style="background: #FFFFFF; border-radius: 16px; border: 1px solid #E2E8F0; box-shadow: 0 10px 25px -5px rgba(26, 31, 110, 0.07); padding: 2.25rem 2rem;">
            
            <!-- Header -->
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; border-radius: 50%; background: #EFF6FF; border: 2px solid #DBEAFE; margin-bottom: 1rem;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--navy, #1A1F6E)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
                <h1 style="font-size: 1.5rem; font-weight: 800; color: #0F172A; margin-bottom: 0.375rem; letter-spacing: -0.02em;">
                    Masuk ke Akun
                </h1>
                <p style="font-size: 0.875rem; color: #64748B; margin: 0;">
                    Silakan masuk untuk melanjutkan pemesanan obat
                </p>
            </div>

            <!-- Error Alerts -->
            @if($errors->has('login'))
            <div style="background: #FEF2F2; border: 1px solid #FECACA; border-radius: 10px; padding: 0.875rem 1rem; margin-bottom: 1.25rem; display: flex; align-items: flex-start; gap: 0.75rem; font-size: 0.875rem; color: #991B1B;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; margin-top: 1px;">
                    <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
                </svg>
                <div>{{ $errors->first('login') }}</div>
            </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('login.post') }}" id="customerLoginForm">
                @csrf

                <!-- Input Login: Email / No WA -->
                <div style="margin-bottom: 1.25rem;">
                    <label for="login" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.5rem;">
                        Email atau Nomor WhatsApp <span style="color: #DC2626;">*</span>
                    </label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); color: #94A3B8; pointer-events: none; display: flex;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="16" rx="2"/><polyline points="3 6 12 13 21 6"/>
                            </svg>
                        </span>
                        <input type="text" id="login" name="login"
                            style="width: 100%; padding: 0.75rem 0.875rem 0.75rem 2.75rem; border: 1.5px solid {{ $errors->has('login') ? '#EF4444' : '#CBD5E1' }}; border-radius: 10px; font-size: 0.9375rem; color: #1E293B; background: #FFFFFF; outline: none; transition: border-color 0.2s;"
                            placeholder="nama@email.com atau 08123456789"
                            value="{{ old('login') }}" required autofocus autocomplete="username">
                    </div>
                </div>

                <!-- Input Password -->
                <div style="margin-bottom: 1.25rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <label for="password" style="font-size: 0.8125rem; font-weight: 700; color: #334155; margin: 0;">
                            Password <span style="color: #DC2626;">*</span>
                        </label>
                        <a href="{{ route('password.request') }}" style="font-size: 0.8125rem; color: var(--navy, #1A1F6E); font-weight: 600; text-decoration: none;">
                            Lupa Password?
                        </a>
                    </div>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); color: #94A3B8; pointer-events: none; display: flex;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <input type="password" id="password" name="password"
                            style="width: 100%; padding: 0.75rem 2.75rem 0.75rem 2.75rem; border: 1.5px solid {{ $errors->has('password') ? '#EF4444' : '#CBD5E1' }}; border-radius: 10px; font-size: 0.9375rem; color: #1E293B; background: #FFFFFF; outline: none; transition: border-color 0.2s;"
                            placeholder="Masukkan password Anda"
                            required autocomplete="current-password">
                        <button type="button" id="togglePasswordBtn"
                            style="position: absolute; right: 0.875rem; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #94A3B8; padding: 0; display: flex; align-items: center;"
                            aria-label="Tampilkan atau sembunyikan password">
                            <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                        style="width: 16px; height: 16px; border-radius: 4px; accent-color: var(--navy, #1A1F6E); cursor: pointer;">
                    <label for="remember" style="font-size: 0.8125rem; color: #475569; cursor: pointer; user-select: none;">
                        Ingat saya di perangkat ini
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="btnSubmitLogin"
                    style="width: 100%; padding: 0.875rem 1.5rem; background: var(--navy, #1A1F6E); color: #FFFFFF; font-size: 0.9375rem; font-weight: 700; border: none; border-radius: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 0.625rem; box-shadow: 0 4px 14px rgba(26, 31, 110, 0.3); transition: all 0.2s;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>
                    </svg>
                    <span>Masuk</span>
                </button>
            </form>

            <!-- Separator -->
            <div style="margin: 1.75rem 0; display: flex; align-items: center; gap: 1rem;">
                <div style="flex: 1; height: 1px; background: #E2E8F0;"></div>
                <span style="font-size: 0.75rem; color: #94A3B8; text-transform: uppercase; font-weight: 600;">Belum punya akun?</span>
                <div style="flex: 1; height: 1px; background: #E2E8F0;"></div>
            </div>

            <!-- Register Link Button -->
            <a href="{{ route('register') }}"
                style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; width: 100%; padding: 0.8rem 1.5rem; background: #FFFFFF; color: var(--navy, #1A1F6E); font-size: 0.875rem; font-weight: 700; border: 1.5px solid #CBD5E1; border-radius: 10px; text-decoration: none; transition: all 0.2s;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/>
                </svg>
                <span>Daftar Akun Baru</span>
            </a>

            <!-- Security Badge -->
            <div style="margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: center; gap: 0.5rem; font-size: 0.75rem; color: #64748B;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                <span>Apotek Hafi Farma menjaga kerahasiaan data privasi Anda</span>
            </div>

        </div>

    </div>
</div>

@push('scripts')
<script>
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const pwdField = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    if (toggleBtn && pwdField) {
        toggleBtn.addEventListener('click', function() {
            const isPassword = pwdField.type === 'password';
            pwdField.type = isPassword ? 'text' : 'password';
            eyeIcon.innerHTML = isPassword 
                ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>'
                : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
        });
    }

    const form = document.getElementById('customerLoginForm');
    const btn = document.getElementById('btnSubmitLogin');
    if (form && btn) {
        form.addEventListener('submit', function() {
            btn.disabled = true;
            btn.innerHTML = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="animation: spin 0.8s linear infinite;"><path d="M21 12a9 9 0 1 1-6.219-8.56" stroke-linecap="round"/></svg> Memproses Masuk...`;
        });
    }
</script>
<style>
    @keyframes spin { to { transform: rotate(360deg); } }
</style>
@endpush
@endsection
