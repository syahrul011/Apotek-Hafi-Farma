@extends('layouts.app')

@section('title', 'Setel Ulang Password - Apotek Hafi Farma')
@section('description', 'Masukkan password baru untuk akun pelanggan Apotek Hafi Farma Anda.')

@section('content')
<div style="min-height: calc(100vh - 200px); background: #F8FAFC; display: flex; align-items: center; justify-content: center; padding: 3rem 1rem;">
    <div style="width: 100%; max-width: 440px;">

        <div style="background: #FFFFFF; border-radius: 16px; border: 1px solid #E2E8F0; box-shadow: 0 10px 25px -5px rgba(26, 31, 110, 0.07); padding: 2.25rem 2rem;">
            
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; border-radius: 50%; background: #EFF6FF; border: 2px solid #DBEAFE; margin-bottom: 1rem;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--navy, #1A1F6E)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <h1 style="font-size: 1.5rem; font-weight: 800; color: #0F172A; margin-bottom: 0.375rem; letter-spacing: -0.02em;">
                    Setel Ulang Password
                </h1>
                <p style="font-size: 0.875rem; color: #64748B; margin: 0;">
                    Buat password baru yang aman untuk akun Anda
                </p>
            </div>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div style="margin-bottom: 1.15rem;">
                    <label for="email" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        Alamat Email <span style="color: #DC2626;">*</span>
                    </label>
                    <input type="email" id="email" name="email"
                        style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid {{ $errors->has('email') ? '#EF4444' : '#CBD5E1' }}; border-radius: 10px; font-size: 0.9375rem; color: #1E293B; background: #FFFFFF; outline: none;"
                        value="{{ $email ?? old('email') }}" required autofocus autocomplete="email">
                    @error('email')
                    <div style="color: #DC2626; font-size: 0.75rem; margin-top: 0.375rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 1.15rem;">
                    <label for="password" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        Password Baru (Min. 8 Karakter) <span style="color: #DC2626;">*</span>
                    </label>
                    <input type="password" id="password" name="password"
                        style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid {{ $errors->has('password') ? '#EF4444' : '#CBD5E1' }}; border-radius: 10px; font-size: 0.9375rem; color: #1E293B; background: #FFFFFF; outline: none;"
                        placeholder="Minimal 8 karakter" required autocomplete="new-password">
                    @error('password')
                    <div style="color: #DC2626; font-size: 0.75rem; margin-top: 0.375rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label for="password_confirmation" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        Konfirmasi Password Baru <span style="color: #DC2626;">*</span>
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid #CBD5E1; border-radius: 10px; font-size: 0.9375rem; color: #1E293B; background: #FFFFFF; outline: none;"
                        placeholder="Ulangi password baru" required autocomplete="new-password">
                </div>

                <button type="submit"
                    style="width: 100%; padding: 0.875rem 1.5rem; background: var(--navy, #1A1F6E); color: #FFFFFF; font-size: 0.9375rem; font-weight: 700; border: none; border-radius: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 0.625rem; box-shadow: 0 4px 14px rgba(26, 31, 110, 0.3);">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <span>Simpan Password Baru</span>
                </button>
            </form>

        </div>

    </div>
</div>
@endsection
