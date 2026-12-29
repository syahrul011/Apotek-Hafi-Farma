@extends('layouts.app')

@section('title', 'Ubah Profil & Password - Apotek Hafi Farma')
@section('description', 'Perbarui data diri, nomor kontak WhatsApp, dan kata sandi akun pelanggan Apotek Hafi Farma.')

@section('content')
<!-- Header Page -->
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 2.25rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #64748B; margin-bottom: 0.75rem;">
            <a href="{{ route('beranda') }}" style="color: var(--navy, #1A1F6E); text-decoration: none;">Beranda</a>
            <span>/</span>
            <a href="{{ route('akun.index') }}" style="color: var(--navy, #1A1F6E); text-decoration: none;">Akun Saya</a>
            <span>/</span>
            <span style="color: #0F172A; font-weight: 600;">Profil & Password</span>
        </div>
        <h1 style="font-size: 1.75rem; font-weight: 800; color: #0F172A; margin: 0;">Pengaturan Akun</h1>
    </div>
</section>

<section style="padding: 3rem 0; background: #F8FAFC;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem; align-items: start;">

            <!-- Form Ubah Data Profil -->
            <div style="background: #FFFFFF; border-radius: 14px; border: 1px solid #E2E8F0; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #F1F5F9;">
                    <div style="width: 40px; height: 40px; border-radius: 8px; background: #EFF6FF; color: var(--navy, #1A1F6E); display: flex; align-items: center; justify-content: center;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>
                    <div>
                        <h2 style="font-size: 1.125rem; font-weight: 700; color: #0F172A; margin: 0;">Data Profil</h2>
                        <p style="font-size: 0.8125rem; color: #64748B; margin: 0;">Perbarui nama, nomor WA, dan alamat email Anda</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('akun.profil.update') }}">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom: 1.25rem;">
                        <label for="name" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                            Nama Lengkap <span style="color: #DC2626;">*</span>
                        </label>
                        <input type="text" id="name" name="name"
                            style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid {{ $errors->has('name') ? '#EF4444' : '#CBD5E1' }}; border-radius: 8px; font-size: 0.9375rem; color: #1E293B; outline: none;"
                            value="{{ old('name', $user->name) }}" required>
                        @error('name')
                        <div style="color: #DC2626; font-size: 0.75rem; margin-top: 0.375rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div style="margin-bottom: 1.25rem;">
                        <label for="no_wa" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                            Nomor WhatsApp <span style="color: #DC2626;">*</span>
                        </label>
                        <input type="tel" id="no_wa" name="no_wa"
                            style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid {{ $errors->has('no_wa') ? '#EF4444' : '#CBD5E1' }}; border-radius: 8px; font-size: 0.9375rem; color: #1E293B; outline: none;"
                            value="{{ old('no_wa', $user->no_wa) }}" required>
                        <div style="font-size: 0.75rem; color: #64748B; margin-top: 0.25rem;">
                            Format Indonesia: 08xx atau 628xx
                        </div>
                        @error('no_wa')
                        <div style="color: #DC2626; font-size: 0.75rem; margin-top: 0.375rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label for="email" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                            Alamat Email <span style="color: #DC2626;">*</span>
                        </label>
                        <input type="email" id="email" name="email"
                            style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid {{ $errors->has('email') ? '#EF4444' : '#CBD5E1' }}; border-radius: 8px; font-size: 0.9375rem; color: #1E293B; outline: none;"
                            value="{{ old('email', $user->email) }}" required>
                        @error('email')
                        <div style="color: #DC2626; font-size: 0.75rem; margin-top: 0.375rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit"
                        style="padding: 0.75rem 1.5rem; background: var(--navy, #1A1F6E); color: #FFFFFF; font-size: 0.875rem; font-weight: 700; border: none; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                        </svg>
                        <span>Simpan Perubahan Profil</span>
                    </button>
                </form>
            </div>

            <!-- Form Ubah Password -->
            <div style="background: #FFFFFF; border-radius: 14px; border: 1px solid #E2E8F0; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #F1F5F9;">
                    <div style="width: 40px; height: 40px; border-radius: 8px; background: #FEF3C7; color: #D97706; display: flex; align-items: center; justify-content: center;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </div>
                    <div>
                        <h2 style="font-size: 1.125rem; font-weight: 700; color: #0F172A; margin: 0;">Ganti Password</h2>
                        <p style="font-size: 0.8125rem; color: #64748B; margin: 0;">Pastikan akun Anda menggunakan kata sandi yang kuat</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('akun.password.update') }}">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom: 1.25rem;">
                        <label for="current_password" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                            Password Saat Ini <span style="color: #DC2626;">*</span>
                        </label>
                        <input type="password" id="current_password" name="current_password"
                            style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid {{ $errors->has('current_password') ? '#EF4444' : '#CBD5E1' }}; border-radius: 8px; font-size: 0.9375rem; color: #1E293B; outline: none;"
                            placeholder="Masukkan password saat ini" required>
                        @error('current_password')
                        <div style="color: #DC2626; font-size: 0.75rem; margin-top: 0.375rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div style="margin-bottom: 1.25rem;">
                        <label for="new_password" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                            Password Baru (Min. 8 Karakter) <span style="color: #DC2626;">*</span>
                        </label>
                        <input type="password" id="new_password" name="password"
                            style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid {{ $errors->has('password') ? '#EF4444' : '#CBD5E1' }}; border-radius: 8px; font-size: 0.9375rem; color: #1E293B; outline: none;"
                            placeholder="Minimal 8 karakter" required>
                        @error('password')
                        <div style="color: #DC2626; font-size: 0.75rem; margin-top: 0.375rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label for="password_confirmation" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                            Ulangi Password Baru <span style="color: #DC2626;">*</span>
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 0.9375rem; color: #1E293B; outline: none;"
                            placeholder="Ketik ulang password baru" required>
                    </div>

                    <button type="submit"
                        style="padding: 0.75rem 1.5rem; background: #0F172A; color: #FFFFFF; font-size: 0.875rem; font-weight: 700; border: none; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <span>Perbarui Kata Sandi</span>
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>
@endsection
