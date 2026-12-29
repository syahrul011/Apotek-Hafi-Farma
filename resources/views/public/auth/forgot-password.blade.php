@extends('layouts.app')

@section('title', 'Lupa Password - Apotek Hafi Farma')
@section('description', 'Setel ulang kata sandi akun pelanggan Apotek Hafi Farma.')

@section('content')
<div style="min-height: calc(100vh - 200px); background: #F8FAFC; display: flex; align-items: center; justify-content: center; padding: 3rem 1rem;">
    <div style="width: 100%; max-width: 440px;">

        <div style="background: #FFFFFF; border-radius: 16px; border: 1px solid #E2E8F0; box-shadow: 0 10px 25px -5px rgba(26, 31, 110, 0.07); padding: 2.25rem 2rem;">
            
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; border-radius: 50%; background: #EFF6FF; border: 2px solid #DBEAFE; margin-bottom: 1rem;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--navy, #1A1F6E)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </div>
                <h1 style="font-size: 1.5rem; font-weight: 800; color: #0F172A; margin-bottom: 0.375rem; letter-spacing: -0.02em;">
                    Lupa Password?
                </h1>
                <p style="font-size: 0.875rem; color: #64748B; margin: 0;">
                    Masukkan email Anda untuk menerima tautan setel ulang password
                </p>
            </div>

            @if(session('status'))
            <div style="background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 10px; padding: 0.875rem 1rem; margin-bottom: 1.25rem; font-size: 0.875rem; color: #065F46; display: flex; align-items: flex-start; gap: 0.625rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; margin-top: 1px;">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                <div>{{ session('status') }}</div>
            </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div style="margin-bottom: 1.25rem;">
                    <label for="email" style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.5rem;">
                        Alamat Email Terdaftar <span style="color: #DC2626;">*</span>
                    </label>
                    <input type="email" id="email" name="email"
                        style="width: 100%; padding: 0.75rem 0.875rem; border: 1.5px solid {{ $errors->has('email') ? '#EF4444' : '#CBD5E1' }}; border-radius: 10px; font-size: 0.9375rem; color: #1E293B; background: #FFFFFF; outline: none;"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}" required autofocus autocomplete="email">
                    @error('email')
                    <div style="color: #DC2626; font-size: 0.75rem; margin-top: 0.375rem;">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit"
                    style="width: 100%; padding: 0.875rem 1.5rem; background: var(--navy, #1A1F6E); color: #FFFFFF; font-size: 0.9375rem; font-weight: 700; border: none; border-radius: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 0.625rem; box-shadow: 0 4px 14px rgba(26, 31, 110, 0.3);">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
                    </svg>
                    <span>Kirim Tautan Reset</span>
                </button>
            </form>

            <div style="margin-top: 1.75rem; text-align: center;">
                <a href="{{ route('login') }}" style="font-size: 0.875rem; color: var(--navy, #1A1F6E); font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.375rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><polyline points="12 19 5 12 12 5"/></svg>
                    <span>Kembali ke Halaman Masuk</span>
                </a>
            </div>

        </div>

    </div>
</div>
@endsection
