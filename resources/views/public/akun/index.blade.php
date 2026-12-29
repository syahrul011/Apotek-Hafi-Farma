@extends('layouts.app')

@section('title', 'Akun Saya - Apotek Hafi Farma')
@section('description', 'Kelola informasi profil, alamat pengiriman, dan akses pesanan serta resep Anda di Apotek Hafi Farma.')

@section('content')
<!-- Header Page -->
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 2.5rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #64748B; margin-bottom: 0.75rem;">
            <a href="{{ route('beranda') }}" style="color: var(--navy, #1A1F6E); text-decoration: none;">Beranda</a>
            <span>/</span>
            <span style="color: #0F172A; font-weight: 600;">Akun Saya</span>
        </div>
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; align-items: center; gap: 1.25rem;">
                <div style="width: 64px; height: 64px; border-radius: 50%; background: linear-gradient(135deg, var(--navy, #1A1F6E), #2563EB); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 800; border: 3px solid #FFFFFF; box-shadow: 0 4px 12px rgba(26, 31, 110, 0.15);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h1 style="font-size: 1.5rem; font-weight: 800; color: #0F172A; margin: 0; line-height: 1.2;">
                        {{ $user->name }}
                    </h1>
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-top: 0.25rem; font-size: 0.875rem; color: #64748B;">
                        <span>{{ $user->email }}</span>
                        <span>•</span>
                        <span>{{ \App\Support\PhoneNumberHelper::formatDisplay($user->no_wa) }}</span>
                    </div>
                </div>
            </div>
            
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" style="padding: 0.625rem 1.25rem; background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; border-radius: 8px; font-size: 0.875rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; transition: background 0.2s;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Content Grid -->
<section style="padding: 3rem 0; background: #F8FAFC;">
    <div class="container">
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
            
            <!-- Card 1: Data Diri & Profil -->
            <div style="background: #FFFFFF; border-radius: 14px; border: 1px solid #E2E8F0; padding: 1.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.03); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                        <div style="width: 44px; height: 44px; border-radius: 10px; background: #EFF6FF; color: var(--navy, #1A1F6E); display: flex; align-items: center; justify-content: center;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                        <div>
                            <h2 style="font-size: 1.0625rem; font-weight: 700; color: #0F172A; margin: 0;">Profil & Keamanan</h2>
                            <p style="font-size: 0.8125rem; color: #64748B; margin: 0;">Ubah identitas dan kata sandi</p>
                        </div>
                    </div>
                    <div style="font-size: 0.875rem; color: #334155; line-height: 1.7; margin-bottom: 1.5rem;">
                        <div><b>Nama:</b> {{ $user->name }}</div>
                        <div><b>Email:</b> {{ $user->email }}</div>
                        <div><b>WhatsApp:</b> {{ \App\Support\PhoneNumberHelper::formatDisplay($user->no_wa) }}</div>
                    </div>
                </div>
                <a href="{{ route('akun.profil') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.75rem 1rem; background: #F1F5F9; color: var(--navy, #1A1F6E); border-radius: 8px; font-size: 0.875rem; font-weight: 600; text-decoration: none;">
                    <span>Kelola Profil & Password</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>

            <!-- Card 2: Alamat Pengiriman -->
            <div style="background: #FFFFFF; border-radius: 14px; border: 1px solid #E2E8F0; padding: 1.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.03); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                        <div style="width: 44px; height: 44px; border-radius: 10px; background: #ECFDF5; color: #059669; display: flex; align-items: center; justify-content: center;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <div>
                            <h2 style="font-size: 1.0625rem; font-weight: 700; color: #0F172A; margin: 0;">Alamat Pengiriman</h2>
                            <p style="font-size: 0.8125rem; color: #64748B; margin: 0;">{{ $user->addresses->count() }} Alamat tersimpan</p>
                        </div>
                    </div>

                    @php $utama = $user->addresses->firstWhere('is_utama', true) ?? $user->addresses->first(); @endphp
                    @if($utama)
                    <div style="font-size: 0.875rem; color: #334155; line-height: 1.6; margin-bottom: 1.5rem; background: #F8FAFC; padding: 0.875rem; border-radius: 8px; border: 1px dashed #CBD5E1;">
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                            <span style="font-weight: 700; color: #0F172A;">{{ $utama->label }}</span>
                            <span style="background: #DCFCE7; color: #166534; font-size: 0.6875rem; font-weight: 700; padding: 0.15rem 0.5rem; border-radius: 4px;">Alamat Utama</span>
                        </div>
                        <div style="font-size: 0.8125rem; color: #475569;">Penerima: {{ $utama->nama_penerima }} ({{ $utama->no_wa }})</div>
                        <div style="font-size: 0.8125rem; color: #64748B; margin-top: 0.25rem;">{{ Str::limit($utama->alamat_lengkap, 70) }}</div>
                    </div>
                    @else
                    <div style="font-size: 0.875rem; color: #64748B; margin-bottom: 1.5rem;">
                        Belum ada alamat pengiriman yang disimpan. Tambahkan alamat untuk memudahkan checkout pesanan Anda.
                    </div>
                    @endif
                </div>
                <a href="{{ route('akun.alamat') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.75rem 1rem; background: #F1F5F9; color: var(--navy, #1A1F6E); border-radius: 8px; font-size: 0.875rem; font-weight: 600; text-decoration: none;">
                    <span>Kelola Alamat Pengiriman</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>

            <!-- Card 3: Pesanan Saya -->
            <div style="background: #FFFFFF; border-radius: 14px; border: 1px solid #E2E8F0; padding: 1.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.03); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                        <div style="width: 44px; height: 44px; border-radius: 10px; background: #FEF3C7; color: #D97706; display: flex; align-items: center; justify-content: center;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                        </div>
                        <div>
                            <h2 style="font-size: 1.0625rem; font-weight: 700; color: #0F172A; margin: 0;">Pesanan Saya</h2>
                            <p style="font-size: 0.8125rem; color: #64748B; margin: 0;">Riwayat pembelian obat & produk</p>
                        </div>
                    </div>
                    <p style="font-size: 0.875rem; color: #64748B; line-height: 1.6; margin-bottom: 1.5rem;">
                        Pantau status pemrosesan pesanan, resi pengiriman, serta konfirmasi pengambilan di Apotek Hafi Farma.
                    </p>
                </div>
                <a href="{{ route('pesanan.index') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.75rem 1rem; background: #F1F5F9; color: var(--navy, #1A1F6E); border-radius: 8px; font-size: 0.875rem; font-weight: 600; text-decoration: none;">
                    <span>Lihat Riwayat Pesanan</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>

            <!-- Card 4: Upload Resep -->
            <div style="background: #FFFFFF; border-radius: 14px; border: 1px solid #E2E8F0; padding: 1.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.03); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                        <div style="width: 44px; height: 44px; border-radius: 10px; background: #F3E8FF; color: #9333EA; display: flex; align-items: center; justify-content: center;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/>
                            </svg>
                        </div>
                        <div>
                            <h2 style="font-size: 1.0625rem; font-weight: 700; color: #0F172A; margin: 0;">Upload Resep Dokter</h2>
                            <p style="font-size: 0.8125rem; color: #64748B; margin: 0;">Tebus obat resep resmi</p>
                        </div>
                    </div>
                    <p style="font-size: 0.875rem; color: #64748B; line-height: 1.6; margin-bottom: 1.5rem;">
                        Unggah foto resep dokter untuk ditelaah dan diverifikasi langsung oleh apoteker kami sebelum disiapkan.
                    </p>
                </div>
                <a href="{{ route('resep.index') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.75rem 1rem; background: var(--navy, #1A1F6E); color: #FFFFFF; border-radius: 8px; font-size: 0.875rem; font-weight: 600; text-decoration: none;">
                    <span>Tebus Resep Dokter</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>

        </div>

    </div>
</section>
@endsection
