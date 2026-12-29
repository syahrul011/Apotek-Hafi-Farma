@extends('layouts.app')

@section('title', 'Pendaftaran Akun Pelanggan - Apotek Hafi Farma')
@section('description', 'Daftar akun pelanggan Apotek Hafi Farma untuk memesan produk kesehatan, tebus resep, dan konsultasi apoteker.')

@section('content')
<div style="min-height: calc(100vh - 200px); background: #F8FAFC; display: flex; align-items: center; justify-content: center; padding: 3rem 1rem;">
    <div style="width: 100%; max-width: 480px;">

        <!-- Card Auth -->
        <div style="background: #FFFFFF; border-radius: 16px; border: 1px solid #E2E8F0; box-shadow: 0 10px 25px -5px rgba(26, 31, 110, 0.07); padding: 2.25rem 2rem;">
            
            <!-- Header -->
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; border-radius: 50%; background: #EFF6FF; border: 2px solid #DBEAFE; margin-bottom: 1rem;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--navy, #1A1F6E)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/>
                    </svg>
                </div>
                <h1 style="font-size: 1.5rem; font-weight: 800; color: #0F172A; margin-bottom: 0.375rem; letter-spacing: -0.02em;">
                    Daftar Akun Baru
                </h1>
                <p style="font-size: 0.875rem; color: #64748B; margin: 0;">
                    Lengkapi data diri Anda untuk kemudahan pemesanan
                </p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('register.post') }}" id="customerRegisterForm">
                @csrf

                <!-- Nama Lengkap -->
                <div style="margin-bottom: 1.15rem;">
                    <label for="name" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        Nama Lengkap <span style="color: #DC2626;">*</span>
                    </label>
                    <input type="text" id="name" name="name"
                        style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid {{ $errors->has('name') ? '#EF4444' : '#CBD5E1' }}; border-radius: 10px; font-size: 0.9375rem; color: #1E293B; background: #FFFFFF; outline: none; transition: border-color 0.2s;"
                        placeholder="Contoh: Budi Santoso"
                        value="{{ old('name') }}" required autofocus autocomplete="name">
                    @error('name')
                    <div style="color: #DC2626; font-size: 0.75rem; margin-top: 0.375rem;">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Nomor WhatsApp -->
                <div style="margin-bottom: 1.15rem;">
                    <label for="no_wa" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        Nomor WhatsApp <span style="color: #DC2626;">*</span>
                    </label>
                    <div style="position: relative;">
                        <input type="tel" id="no_wa" name="no_wa"
                            style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid {{ $errors->has('no_wa') ? '#EF4444' : '#CBD5E1' }}; border-radius: 10px; font-size: 0.9375rem; color: #1E293B; background: #FFFFFF; outline: none; transition: border-color 0.2s;"
                            placeholder="Contoh: 08123456789 atau 628123456789"
                            value="{{ old('no_wa') }}" required autocomplete="tel">
                    </div>
                    <div style="font-size: 0.75rem; color: #64748B; margin-top: 0.25rem;">
                        Digunakan untuk konfirmasi pesanan dan update pengiriman.
                    </div>
                    @error('no_wa')
                    <div style="color: #DC2626; font-size: 0.75rem; margin-top: 0.375rem;">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div style="margin-bottom: 1.15rem;">
                    <label for="email" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        Alamat Email <span style="color: #DC2626;">*</span>
                    </label>
                    <input type="email" id="email" name="email"
                        style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid {{ $errors->has('email') ? '#EF4444' : '#CBD5E1' }}; border-radius: 10px; font-size: 0.9375rem; color: #1E293B; background: #FFFFFF; outline: none; transition: border-color 0.2s;"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}" required autocomplete="email">
                    @error('email')
                    <div style="color: #DC2626; font-size: 0.75rem; margin-top: 0.375rem;">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div style="margin-bottom: 1.15rem;">
                    <label for="password" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        Password (Min. 8 Karakter) <span style="color: #DC2626;">*</span>
                    </label>
                    <input type="password" id="password" name="password"
                        style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid {{ $errors->has('password') ? '#EF4444' : '#CBD5E1' }}; border-radius: 10px; font-size: 0.9375rem; color: #1E293B; background: #FFFFFF; outline: none; transition: border-color 0.2s;"
                        placeholder="Minimal 8 karakter"
                        required autocomplete="new-password">
                    @error('password')
                    <div style="color: #DC2626; font-size: 0.75rem; margin-top: 0.375rem;">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div style="margin-bottom: 1.25rem;">
                    <label for="password_confirmation" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        Ulangi Password <span style="color: #DC2626;">*</span>
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid #CBD5E1; border-radius: 10px; font-size: 0.9375rem; color: #1E293B; background: #FFFFFF; outline: none; transition: border-color 0.2s;"
                        placeholder="Ketik ulang password"
                        required autocomplete="new-password">
                </div>

                <!-- Checkbox Privasi -->
                <div style="margin-bottom: 1.5rem; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 0.875rem 1rem;">
                    <label style="display: flex; align-items: flex-start; gap: 0.625rem; cursor: pointer; font-size: 0.8125rem; color: #334155; line-height: 1.5;">
                        <input type="checkbox" name="setuju_privasi" value="1" {{ old('setuju_privasi') ? 'checked' : '' }}
                            style="margin-top: 2px; width: 16px; height: 16px; accent-color: var(--navy, #1A1F6E); cursor: pointer;" required>
                        <span>
                            Saya telah membaca dan menyetujui <b style="color: #0F172A;">Kebijakan Privasi</b> serta pengelolaan data informasi kesehatan untuk keperluan pelayanan kefarmasian di Apotek Hafi Farma.
                        </span>
                    </label>
                    @error('setuju_privasi')
                    <div style="color: #DC2626; font-size: 0.75rem; margin-top: 0.375rem;">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" id="btnSubmitRegister"
                    style="width: 100%; padding: 0.875rem 1.5rem; background: var(--navy, #1A1F6E); color: #FFFFFF; font-size: 0.9375rem; font-weight: 700; border: none; border-radius: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 0.625rem; box-shadow: 0 4px 14px rgba(26, 31, 110, 0.3); transition: all 0.2s;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <span>Daftar Sekarang</span>
                </button>
            </form>

            <!-- Separator -->
            <div style="margin: 1.75rem 0; display: flex; align-items: center; gap: 1rem;">
                <div style="flex: 1; height: 1px; background: #E2E8F0;"></div>
                <span style="font-size: 0.75rem; color: #94A3B8; text-transform: uppercase; font-weight: 600;">Sudah punya akun?</span>
                <div style="flex: 1; height: 1px; background: #E2E8F0;"></div>
            </div>

            <!-- Login Link -->
            <a href="{{ route('login') }}"
                style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; width: 100%; padding: 0.8rem 1.5rem; background: #FFFFFF; color: var(--navy, #1A1F6E); font-size: 0.875rem; font-weight: 700; border: 1.5px solid #CBD5E1; border-radius: 10px; text-decoration: none; transition: all 0.2s;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>
                </svg>
                <span>Masuk ke Akun Anda</span>
            </a>

        </div>

    </div>
</div>

@push('scripts')
<script>
    const regForm = document.getElementById('customerRegisterForm');
    const regBtn = document.getElementById('btnSubmitRegister');
    if (regForm && regBtn) {
        regForm.addEventListener('submit', function() {
            regBtn.disabled = true;
            regBtn.innerHTML = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="animation: spin 0.8s linear infinite;"><path d="M21 12a9 9 0 1 1-6.219-8.56" stroke-linecap="round"/></svg> Mendaftarkan...`;
        });
    }
</script>
<style>
    @keyframes spin { to { transform: rotate(360deg); } }
</style>
@endpush
@endsection
