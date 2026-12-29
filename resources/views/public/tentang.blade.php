@extends('layouts.app')

@section('title', 'Tentang Apotek Hafi Farma - Profil & Tim Apoteker')
@section('description', 'Mengenal Apotek Hafi Farma: visi misi, tim tenaga kefarmasian berlisensi SIPA, dan legalitas izin operasional resmi.')

@section('content')
<!-- Header -->
<section style="background: linear-gradient(135deg, #F5F7FF 0%, #FFFFFF 50%, #FFF5F5 100%); padding: 3.5rem 0; border-bottom: 1px solid var(--border);">
    <div class="container">
        <div style="max-width: 720px;">
            <span class="section-badge">Profil Apotek</span>
            <h1 style="font-size: 2.25rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.75rem; letter-spacing: -0.02em;">
                Pelayanan Kefarmasian Berintegritas & Terpercaya
            </h1>
            <p style="font-size: 1rem; color: var(--text-body); margin: 0; line-height: 1.7;">
                Mendedikasikan diri untuk kesehatan masyarakat dengan obat bermutu tinggi dan tenaga apoteker berlisensi resmi.
            </p>
        </div>
    </div>
</section>

<!-- Profil & Visi Misi -->
<section style="padding: 4rem 0; background: white; border-bottom: 1px solid var(--border);">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem; align-items: start;">
            <div>
                <h2 style="font-size: 1.5rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 1rem;">
                    Tentang Kami
                </h2>
                <p style="font-size: 0.9375rem; color: var(--text-body); line-height: 1.8; margin-bottom: 1.5rem;">
                    {{ $profil->profil ?? 'Apotek Hafi Farma adalah apotek modern yang berkomitmen memberikan pelayanan kefarmasian terbaik kepada masyarakat.' }}
                </p>
                <div style="background: var(--navy-faint); border: 1px solid #DDE0F5; border-radius: 14px; padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
                    <div>
                        <div style="font-size: 0.875rem; font-weight: 700; color: var(--navy); margin-bottom: 0.35rem; display: flex; align-items: center; gap: 0.35rem;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Pemilik Apotek:
                        </div>
                        <div style="font-size: 0.9375rem; color: var(--navy-dark); line-height: 1.6; font-weight: 700;">
                            {{ $profil->pemilik_apotek ?? ($apotek['pemilik_apotek'] ?? 'apt. Haidar') }}
                        </div>
                    </div>
                    <div style="border-top: 1px solid #DDE0F5; padding-top: 1rem;">
                        <div style="font-size: 0.875rem; font-weight: 700; color: var(--navy); margin-bottom: 0.35rem; display: flex; align-items: center; gap: 0.35rem;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            Alamat Fisik Apotek:
                        </div>
                        <div style="font-size: 0.875rem; color: var(--navy-dark); line-height: 1.6; font-weight: 500;">
                            {{ $profil->alamat ?? 'Jl. Raya Farmasi No. 45, Kompleks Ruko Medika, Indonesia' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Visi & Misi Box -->
            <div style="background: linear-gradient(135deg, var(--navy-faint) 0%, #FFFFFF 100%); border: 1.5px solid #DDE0F5; border-radius: 18px; padding: 2rem; box-shadow: var(--shadow-sm);">
                <h3 style="font-size: 1.125rem; font-weight: 800; color: var(--navy); margin: 0 0 0.5rem;">Visi Kami</h3>
                <p style="font-size: 0.9375rem; color: var(--text-body); line-height: 1.7; margin-bottom: 1.75rem; font-style: italic;">
                    "{{ $profil->visi ?? 'Menjadi apotek pilihan utama masyarakat yang memberikan pelayanan kefarmasian profesional, terpercaya, dan terjangkau.' }}"
                </p>

                <h3 style="font-size: 1.125rem; font-weight: 800; color: var(--red); margin: 0 0 0.5rem;">Misi Kami</h3>
                <div style="font-size: 0.875rem; color: var(--text-body); line-height: 1.8; white-space: pre-line;">
                    {{ $profil->misi ?? "1. Menyediakan produk kesehatan resmi berizin BPOM.\n2. Konsultasi kefarmasian profesional.\n3. Menjaga integritas dan privasi terapi pasien." }}
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tim Apoteker -->
<section style="padding: 4rem 0; background: var(--bg-page); border-bottom: 1px solid var(--border);">
    <div class="container">
        <div style="text-align: center; margin-bottom: 3rem;">
            <span class="section-badge">Tenaga Kefarmasian</span>
            <h2 style="font-size: 1.875rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.5rem;">
                Tim Apoteker Berlisensi SIPA
            </h2>
            <p style="font-size: 0.9375rem; color: var(--text-muted); margin: 0;">Dipimpin oleh apoteker berpengalaman dan terdaftar di Ikatan Apoteker Indonesia (IAI)</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem;">
            @forelse($tim as $anggota)
            <div style="background: white; border: 1px solid var(--border); border-radius: 16px; padding: 2rem 1.5rem; text-align: center; box-shadow: var(--shadow-sm); transition: transform 0.2s ease;">
                <div style="width: 72px; height: 72px; border-radius: 50%; background: var(--grad-navy); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 800; margin: 0 auto 1.25rem; box-shadow: 0 4px 14px rgba(26,31,110,0.25);">
                    {{ strtoupper(substr($anggota->nama, 0, 1)) }}
                </div>
                <h3 style="font-size: 1.0625rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.375rem;">
                    {{ $anggota->nama }}
                </h3>
                <div style="font-size: 0.8125rem; font-weight: 700; color: var(--red); margin-bottom: 0.75rem;">
                    {{ $anggota->jabatan }}
                </div>
                <div style="font-size: 0.75rem; color: var(--navy); background: var(--navy-faint); border-radius: 6px; padding: 0.375rem 0.625rem; display: inline-block; font-weight: 600;">
                    {{ $anggota->no_sipa ?? 'SIPA Terverifikasi' }}
                </div>
            </div>
            @empty
            <p style="color: var(--text-muted); text-align: center; grid-column: 1 / -1;">Informasi tim apoteker sedang diperbarui.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Legalitas Apotek -->
<section style="padding: 4rem 0; background: white;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 2.5rem;">
            <span class="section-badge">Akreditasi & Izin</span>
            <h2 style="font-size: 1.875rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.5rem;">
                Legalitas Resmi Operasional
            </h2>
            <p style="font-size: 0.9375rem; color: var(--text-muted); margin: 0;">Dokumen perizinan resmi dari instansi pemerintah dan Kementerian Kesehatan RI</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; max-width: 960px; margin: 0 auto;">
            @forelse($legalitas as $leg)
            <div style="border: 1px solid var(--border); border-radius: 14px; padding: 1.5rem; display: flex; align-items: flex-start; gap: 1rem; background: var(--bg-page); box-shadow: var(--shadow-xs);">
                <div style="width: 42px; height: 42px; border-radius: 10px; background: var(--navy-faint); color: var(--navy); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div>
                    <h3 style="font-size: 0.9375rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.25rem;">{{ $leg->nama_dokumen }}</h3>
                    <div style="font-size: 0.8125rem; color: var(--navy); font-weight: 700;">{{ $leg->nomor ?? 'Terdaftar Resmi' }}</div>
                </div>
            </div>
            @empty
            <p style="color: var(--text-muted); text-align: center; grid-column: 1 / -1;">Legalitas apotek resmi berizin.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
