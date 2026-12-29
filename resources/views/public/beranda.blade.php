@extends('layouts.app')

@section('title', 'Apotek Terpercaya untuk Kesehatan Keluarga Anda')
@section('description', 'Obat dari distributor (PBF) resmi, konsultasi dengan apoteker, dan layanan tebus resep dokter yang aman di ' . ($apotek['nama'] ?? 'Apotek Hafi Farma') . '.')

@section('content')

<!-- ==================== HERO ==================== -->
<section style="background: linear-gradient(135deg, #F5F7FF 0%, #FFFFFF 50%, #FFF5F5 100%); padding: 3.5rem 0 4.5rem; position: relative; overflow: hidden; border-bottom: 1px solid var(--border);">
    <!-- Decorative background elements -->
    <div style="position: absolute; top: -120px; right: -120px; width: 380px; height: 380px; border-radius: 50%; background: radial-gradient(circle, rgba(26,31,110,0.06) 0%, rgba(255,255,255,0) 70%); pointer-events: none;" aria-hidden="true"></div>
    <div style="position: absolute; bottom: -80px; left: -80px; width: 300px; height: 300px; border-radius: 50%; background: radial-gradient(circle, rgba(230,57,70,0.05) 0%, rgba(255,255,255,0) 70%); pointer-events: none;" aria-hidden="true"></div>

    <div class="container" style="position: relative; z-index: 2;">
        <div class="hero-grid">
            <!-- Kolom kiri -->
            <div>
                <div style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.4rem 1rem; background: var(--navy-faint); color: var(--navy); border-radius: 9999px; font-size: 0.8125rem; font-weight: 700; margin-bottom: 1.25rem; border: 1px solid #DDE0F5; box-shadow: 0 2px 6px rgba(26,31,110,0.05);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.04C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                    Apotek Berizin Resmi &ndash; SIA No. {{ $apotek['sia'] }}
                </div>

                <h1 style="font-size: 2.5rem; font-weight: 800; color: var(--navy-dark); line-height: 1.2; margin: 0 0 1rem; letter-spacing: -0.025em; text-wrap: balance;">
                    Apotek Terpercaya untuk <span style="background: linear-gradient(135deg, var(--navy) 0%, var(--red) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Kesehatan Keluarga</span> Anda
                </h1>

                <p style="font-size: 1.0625rem; color: var(--text-body); line-height: 1.7; margin: 0 0 2rem; max-width: 520px;">
                    Sedia obat dari distributor (PBF) resmi, konsultasi obat langsung bersama apoteker penanggung jawab, dan kemudahan tebus resep dokter yang aman.
                </p>

                <div style="display: flex; gap: 0.875rem; flex-wrap: wrap; margin-bottom: 1.75rem;">
                    <a href="{{ $apotek['link_maps'] }}" target="_blank" rel="noopener" class="btn btn-outline btn-lg" style="border-color: #DDE0F5; color: var(--navy);">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        Petunjuk Arah
                    </a>
                </div>

                <div style="background: linear-gradient(135deg, #FFF0F1 0%, #FFFFFF 100%); border: 1.5px solid #FCD5D8; border-radius: 14px; padding: 1.125rem 1.25rem; max-width: 520px; box-shadow: 0 4px 14px rgba(230,57,70,0.06);">
                    <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo ' . $apotek['nama'] . ', saya ingin mengirim foto resep dokter.') }}" target="_blank" rel="noopener" style="font-size: 0.9375rem; font-weight: 700; color: var(--red-dark); display: inline-flex; align-items: center; gap: 0.5rem;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M9 15h6"/><path d="M12 18v-6"/></svg>
                        Kirim Resep via WhatsApp
                    </a>
                    <p style="font-size: 0.8125rem; color: #881337; margin: 0.375rem 0 0; line-height: 1.5;">
                        Cukup foto resep dokter Anda, apoteker kami akan memverifikasi dan menyiapkan obat dengan aman.
                    </p>
                </div>
            </div>

            <!-- Kolom kanan: kartu apoteker + contoh produk -->
            <div style="display: flex; justify-content: center;">
                <div style="width: 100%; max-width: 460px; background: white; border-radius: 20px; border: 1px solid var(--border); box-shadow: var(--shadow-lg); padding: 1.75rem; position: relative;">
                    <!-- Accent top badge bar -->
                    <div style="position: absolute; top: 0; left: 24px; right: 24px; height: 3px; background: linear-gradient(90deg, var(--navy), var(--red)); border-radius: 3px;" aria-hidden="true"></div>

                    <div style="display: flex; align-items: center; gap: 0.75rem; border-bottom: 1px solid var(--border-light); padding-bottom: 1rem; margin-bottom: 1.25rem;">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" width="36" height="36" style="border-radius: 50%; border: 1.5px solid var(--border); object-fit: cover;">
                        <div style="flex: 1;">
                            <div style="font-size: 0.875rem; font-weight: 800; color: var(--navy-dark);">Apoteker Penanggung Jawab</div>
                            <div style="font-size: 0.75rem; color: {{ ($apotek['is_buka'] ?? false) ? 'var(--success)' : 'var(--red)' }}; font-weight: 700; display: flex; align-items: center; gap: 0.35rem; margin-top: 0.125rem;">
                                <span style="display: inline-block; width: 7px; height: 7px; border-radius: 50%; background: currentColor;"></span>
                                {{ ($apotek['is_buka'] ?? false) ? 'Buka & Melayani' : 'Tutup' }}{{ !empty($apotek['status_info']) ? ' — ' . $apotek['status_info'] : '' }}
                            </div>
                        </div>
                    </div>

                    <div style="background: var(--navy-faint); border-radius: 14px; padding: 1.25rem; border: 1px solid #DDE0F5; display: flex; align-items: center; gap: 0.875rem; margin-bottom: 1.25rem;">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--grad-navy); color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.125rem; flex-shrink: 0; box-shadow: 0 4px 12px rgba(26,31,110,0.25);" aria-hidden="true">
                            {{ strtoupper(substr(trim(preg_replace('/^(apt\.?|dr\.?)\s*/i', '', $apotek['apoteker_nama'] ?? 'A')), 0, 1)) ?: 'A' }}
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-size: 0.9375rem; font-weight: 800; color: var(--navy);">{{ $apotek['apoteker_nama'] }}</div>
                            <div style="font-size: 0.75rem; color: var(--red); font-weight: 600; margin-top: 0.125rem;">{{ $apotek['apoteker_jabatan'] }}</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.125rem;">SIPA: {{ $apotek['apoteker_sipa'] }}</div>
                        </div>
                    </div>

                    <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo ' . $apotek['apoteker_nama'] . ', saya ingin berkonsultasi tentang obat.') }}" target="_blank" rel="noopener" class="btn btn-primary btn-md" style="width: 100%; justify-content: center; margin-bottom: 1.25rem;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22z"/></svg>
                        Tanya Apoteker
                    </a>

                    @if(!empty($contohProduk))
                    <div style="background: #FFFFFF; border-radius: 14px; padding: 1.125rem; border: 1px solid var(--border); box-shadow: var(--shadow-xs);">
                        <div style="display: flex; gap: 1rem; align-items: center;">
                            <div style="width: 64px; height: 64px; border-radius: 12px; background: #FFFFFF; border: 1px solid #DDE0F5; display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: var(--navy); padding: 4px; overflow: hidden;">
                                @if($contohProduk->gambar)
                                    <img src="{{ asset('storage/' . $contohProduk->gambar) }}" alt="{{ $contohProduk->image_alt ?? $contohProduk->nama_produk }}" width="56" height="56" style="width: 100%; height: 100%; object-fit: contain;" loading="lazy">
                                @else
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg>
                                @endif
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div style="display: flex; align-items: center; gap: 0.375rem; margin-bottom: 0.25rem;">
                                    <span class="badge-obat-bebas" aria-hidden="true"></span>
                                    <span style="font-size: 0.6875rem; font-weight: 700; color: var(--success); text-transform: uppercase;">Obat Bebas</span>
                                </div>
                                <div style="font-size: 0.9375rem; font-weight: 700; color: var(--navy-dark); line-height: 1.3;">
                                    {{ $contohProduk->nama_produk }}
                                </div>
                                @if(!empty($contohProduk->harga))
                                <div style="font-size: 1rem; font-weight: 800; color: var(--red); margin-top: 0.25rem;">
                                    Rp {{ number_format($contohProduk->harga, 0, ',', '.') }}
                                </div>
                                @endif
                                <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo ' . $apotek['nama'] . ', saya ingin bertanya tentang ' . $contohProduk->nama_produk) }}" target="_blank" rel="noopener" style="font-size: 0.75rem; font-weight: 700; color: var(--navy); display: inline-flex; align-items: center; gap: 0.25rem; margin-top: 0.25rem;">
                                    Tanya stok via WhatsApp &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== LAYANAN UNGGULAN ==================== -->
<section style="padding: 4.5rem 0; background: #FFFFFF; border-bottom: 1px solid var(--border);">
    <div class="container">
        <div style="text-align: center; margin-bottom: 2.75rem;">
            <span class="section-badge">Pelayanan Unggulan</span>
            <h2 style="font-size: 2rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.5rem; letter-spacing: -0.02em; text-wrap: balance;">
                Pelayanan Kefarmasian Sepenuh Hati
            </h2>
            <p style="font-size: 0.9375rem; color: var(--text-muted); margin: 0; max-width: 560px; margin-inline: auto;">
                Konsultasikan kebutuhan kesehatan Anda dengan apoteker berlisensi resmi melalui WhatsApp maupun langsung di apotek
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 1.5rem;">
            <!-- Konsultasi -->
            <div class="service-card">
                <div class="category-card-icon" style="background: var(--navy-faint); color: var(--navy);" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22z"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                </div>
                <h3 style="font-size: 1.0625rem; font-weight: 700; color: var(--navy-dark); margin: 0 0 0.375rem;">Konsultasi Apoteker</h3>
                <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0 0 1.25rem; line-height: 1.6;">Tanya jawab seputar aturan pakai, efek samping, dan suplemen langsung dengan apoteker.</p>
                <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo Apoteker, saya ingin berkonsultasi tentang obat.') }}" target="_blank" rel="noopener" style="font-size: 0.8125rem; font-weight: 700; color: var(--navy); display: inline-flex; align-items: center; gap: 0.35rem;">
                    Chat WhatsApp &rarr;
                </a>
            </div>

            <!-- Antar Obat -->
            <div class="service-card">
                <div class="category-card-icon" style="background: #ECFDF5; color: var(--success);" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 18H3c-.6 0-1-.4-1-1V7c0-.6.4-1 1-1h10c.6 0 1 .4 1 1v11"/><path d="M14 9h4l4 4v4c0 .6-.4 1-1 1h-2"/><circle cx="7" cy="18" r="2"/><path d="M9 18h6"/><circle cx="17" cy="18" r="2"/></svg>
                </div>
                <h3 style="font-size: 1.0625rem; font-weight: 700; color: var(--navy-dark); margin: 0 0 0.375rem;">Antar Obat</h3>
                <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0 0 1.25rem; line-height: 1.6;">Pesan melalui WhatsApp, obat diantar aman ke alamat Anda sesuai jangkauan layanan.</p>
                <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo, saya ingin memesan obat dengan layanan antar.') }}" target="_blank" rel="noopener" style="font-size: 0.8125rem; font-weight: 700; color: var(--navy); display: inline-flex; align-items: center; gap: 0.35rem;">
                    Pesan via WhatsApp &rarr;
                </a>
            </div>

            <!-- Kirim Resep -->
            <div class="service-card">
                <div class="category-card-icon" style="background: var(--red-light); color: var(--red);" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M9 15h6"/><path d="M12 18v-6"/></svg>
                </div>
                <h3 style="font-size: 1.0625rem; font-weight: 700; color: var(--navy-dark); margin: 0 0 0.375rem;">Tebus Resep Dokter</h3>
                <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0 0 1.25rem; line-height: 1.6;">Foto resep dokter Anda, apoteker kami akan menyiapkan obat dengan teliti dan higienis.</p>
                <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo, saya ingin mengirim foto resep dokter.') }}" target="_blank" rel="noopener" style="font-size: 0.8125rem; font-weight: 700; color: var(--red); display: inline-flex; align-items: center; gap: 0.35rem;">
                    Kirim Resep &rarr;
                </a>
            </div>

            <!-- Cek Kesehatan -->
            <div class="service-card">
                <div class="category-card-icon" style="background: #EFF6FF; color: #2563EB;" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7z"/><path d="M3.2 12h5.3l.5-1 2 4.5 2-7 1.5 3.5h5.3"/></svg>
                </div>
                <h3 style="font-size: 1.0625rem; font-weight: 700; color: var(--navy-dark); margin: 0 0 0.375rem;">Cek Kesehatan</h3>
                <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0 0 1.25rem; line-height: 1.6;">Pemeriksaan tensi darah, cek gula darah, asam urat, dan kolesterol langsung di apotek.</p>
                <a href="{{ route('layanan') }}" style="font-size: 0.8125rem; font-weight: 700; color: var(--navy); display: inline-flex; align-items: center; gap: 0.35rem;">
                    Lihat Layanan &rarr;
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ==================== SEKILAS TENTANG KAMI + LEGALITAS ==================== -->
<section style="padding: 4.5rem 0; background: var(--bg-page); border-bottom: 1px solid var(--border);">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2.5rem; align-items: center;">
            <div>
                <span class="section-badge">Tentang Kami</span>
                <h2 style="font-size: 2rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 1rem; letter-spacing: -0.02em; text-wrap: balance;">
                    Sekilas {{ $apotek['nama'] }}
                </h2>
                <p style="font-size: 0.9375rem; color: var(--text-body); line-height: 1.8; margin: 0 0 1.5rem;">
                    {{ $apotek['profil'] ?? 'Apotek Hafi Farma melayani kebutuhan obat dan produk kesehatan keluarga dengan mengutamakan keamanan, kejelasan informasi, dan pendampingan apoteker.' }}
                </p>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <a href="{{ route('tentang') }}" class="btn btn-primary btn-md">
                        Selengkapnya Tentang Kami
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('layanan') }}" class="btn btn-outline btn-md" style="border-color: #DDE0F5; color: var(--navy);">
                        Layanan Kami
                    </a>
                </div>
            </div>

            <!-- Legalitas Card -->
            <div style="background: white; border: 1px solid var(--border); border-left: 5px solid var(--navy); border-radius: 18px; padding: 2rem; box-shadow: var(--shadow-md);">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
                    <div style="width: 42px; height: 42px; border-radius: 10px; background: var(--navy-faint); color: var(--navy); display: flex; align-items: center; justify-content: center; flex-shrink: 0;" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.04C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                    </div>
                    <div>
                        <h3 style="font-size: 1.0625rem; font-weight: 800; color: var(--navy-dark); margin: 0;">Legalitas Resmi Apotek</h3>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Terdaftar dan beroperasi sesuai izin dinas kesehatan</div>
                    </div>
                </div>

                <dl style="margin: 0; display: flex; flex-direction: column; gap: 1rem; font-size: 0.875rem;">
                    <div style="display: flex; gap: 1rem; padding-bottom: 0.75rem; border-bottom: 1px dashed var(--border-light);">
                        <dt style="font-weight: 700; color: var(--text-muted); min-width: 130px;">Pemilik Apotek</dt>
                        <dd style="margin: 0; color: var(--navy-dark); font-weight: 700;">{{ $apotek['pemilik_apotek'] }}</dd>
                    </div>
                    <div style="display: flex; gap: 1rem; padding-bottom: 0.75rem; border-bottom: 1px dashed var(--border-light);">
                        <dt style="font-weight: 700; color: var(--text-muted); min-width: 130px;">Izin Apotek (SIA)</dt>
                        <dd style="margin: 0; color: var(--navy-dark); font-weight: 700;">No. {{ $apotek['sia'] }}</dd>
                    </div>
                    <div style="display: flex; gap: 1rem; padding-bottom: 0.75rem; border-bottom: 1px dashed var(--border-light);">
                        <dt style="font-weight: 700; color: var(--text-muted); min-width: 130px;">Apoteker PJ</dt>
                        <dd style="margin: 0; color: var(--navy-dark); font-weight: 600;">
                            {{ $apotek['apoteker_nama'] }}<br>
                            <span style="color: var(--text-muted); font-size: 0.75rem;">SIPA: {{ $apotek['apoteker_sipa'] }}</span>
                        </dd>
                    </div>
                    <div style="display: flex; gap: 1rem;">
                        <dt style="font-weight: 700; color: var(--text-muted); min-width: 130px;">Asal Pasokan Obat</dt>
                        <dd style="margin: 0; color: var(--success); font-weight: 700; display: flex; align-items: center; gap: 0.35rem;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            Distributor Resmi (PBF) Berizin
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</section>

<!-- ==================== PRODUK PILIHAN (KATEGORI) ==================== -->
<section style="padding: 4.5rem 0; background: #FFFFFF; border-bottom: 1px solid var(--border);">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="section-badge">Produk & Obat</span>
                <h2 style="font-size: 2rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.5rem; letter-spacing: -0.02em; text-wrap: balance;">
                    Kategori Produk Kesehatan
                </h2>
                <p style="font-size: 0.9375rem; color: var(--text-muted); margin: 0;">Pilih kategori obat atau suplemen yang Anda perlukan</p>
            </div>
            <a href="{{ route('produk.index') }}" class="btn btn-outline btn-md" style="border-color: #DDE0F5; color: var(--navy);">
                Lihat Semua Produk &rarr;
            </a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 1.25rem;">
            @foreach($kategoriList as $kat)
            <a href="{{ route('produk.index', ['kategori' => $kat->id]) }}" class="category-card">
                <div class="category-card-icon" style="background: {{ $kat->warna_bg }}; color: {{ $kat->warna }};" aria-hidden="true">
                    {!! $kat->ikon !!}
                </div>
                <div style="font-size: 0.9375rem; font-weight: 700; color: var(--navy-dark); margin-bottom: 0.25rem;">{{ $kat->nama_kategori }}</div>
                <div style="font-size: 0.75rem; color: var(--text-muted); line-height: 1.4;">{{ $kat->deskripsi }}</div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- ==================== EDUKASI & KEGIATAN TERBARU ==================== -->
<section style="padding: 4.5rem 0; background: var(--bg-page); border-bottom: 1px solid var(--border);">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.25rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="section-badge">Informasi & Kegiatan</span>
                <h2 style="font-size: 2rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.5rem; letter-spacing: -0.02em; text-wrap: balance;">
                    Kabar & Edukasi Kesehatan
                </h2>
                <p style="font-size: 0.9375rem; color: var(--text-muted); margin: 0;">Tips kesehatan praktis dan update kegiatan Apotek Hafi Farma</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(310px, 1fr)); gap: 1.5rem;">
            @forelse($artikelList as $artikel)
            <article style="background: white; border-radius: 16px; border: 1px solid var(--border); overflow: hidden; display: flex; flex-direction: column; box-shadow: var(--shadow-xs); transition: all 0.25s ease;">
                <div style="padding: 1.5rem; flex: 1; display: flex; flex-direction: column;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.75rem;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                        <span>{{ \Carbon\Carbon::parse($artikel->tanggal)->translatedFormat('d F Y') }}</span>
                        <span aria-hidden="true">&bull;</span>
                        <span style="color: var(--navy); font-weight: 700; background: var(--navy-faint); padding: 0.15rem 0.5rem; border-radius: 4px;">Edukasi</span>
                    </div>
                    <h3 style="font-size: 1.0625rem; font-weight: 800; color: var(--navy-dark); line-height: 1.4; margin: 0 0 0.75rem;">
                        {{ $artikel->judul }}
                    </h3>
                    <p style="font-size: 0.875rem; color: var(--text-body); line-height: 1.6; margin: 0 0 1.25rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ \Illuminate\Support\Str::limit(strip_tags($artikel->isi), 140) }}
                    </p>
                    <a href="{{ route('edukasi.artikel.show', $artikel->id) }}" style="margin-top: auto; font-size: 0.8125rem; font-weight: 700; color: var(--navy); display: inline-flex; align-items: center; gap: 0.35rem;">
                        Baca Selengkapnya &rarr;
                    </a>
                </div>
            </article>
            @empty
            <p style="color: var(--text-muted);">Belum ada artikel edukasi.</p>
            @endforelse

            @foreach($kegiatanList as $giat)
            <article style="background: white; border-radius: 16px; border: 1px solid var(--border); overflow: hidden; display: flex; flex-direction: column; box-shadow: var(--shadow-xs); transition: all 0.25s ease;">
                <div style="padding: 1.5rem; flex: 1; display: flex; flex-direction: column;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.75rem;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                        <span>{{ \Carbon\Carbon::parse($giat->tanggal ?? $giat->created_at)->translatedFormat('d F Y') }}</span>
                        <span aria-hidden="true">&bull;</span>
                        <span style="color: var(--red); font-weight: 700; background: var(--red-light); padding: 0.15rem 0.5rem; border-radius: 4px;">Kegiatan</span>
                    </div>
                    <h3 style="font-size: 1.0625rem; font-weight: 800; color: var(--navy-dark); line-height: 1.4; margin: 0 0 0.75rem;">
                        {{ $giat->judul }}
                    </h3>
                    <p style="font-size: 0.875rem; color: var(--text-body); line-height: 1.6; margin: 0 0 1.25rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ \Illuminate\Support\Str::limit(strip_tags($giat->isi ?? $giat->deskripsi ?? ''), 140) }}
                    </p>
                    <a href="{{ route('kegiatan.berita.show', $giat->id) }}" style="margin-top: auto; font-size: 0.8125rem; font-weight: 700; color: var(--navy); display: inline-flex; align-items: center; gap: 0.35rem;">
                        Lihat Kegiatan &rarr;
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        <div style="display: flex; gap: 0.875rem; flex-wrap: wrap; margin-top: 2rem;">
            <a href="{{ route('edukasi.index') }}" class="btn btn-outline btn-md" style="border-color: #DDE0F5; color: var(--navy);">Semua Artikel Edukasi</a>
            <a href="{{ route('kegiatan.index') }}" class="btn btn-outline btn-md" style="border-color: #DDE0F5; color: var(--navy);">Semua Kegiatan</a>
        </div>
    </div>
</section>

<!-- ==================== LOKASI & KONTAK ==================== -->
<section style="padding: 4.5rem 0; background: #FFFFFF;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 2.75rem;">
            <span class="section-badge">Lokasi & Jam Kerja</span>
            <h2 style="font-size: 2rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.5rem; letter-spacing: -0.02em; text-wrap: balance;">
                Kunjungi Kami Langsung
            </h2>
            <p style="font-size: 0.9375rem; color: var(--text-muted); margin: 0;">
                Status saat ini: <strong style="color: {{ ($apotek['is_buka'] ?? false) ? 'var(--success)' : 'var(--red)' }};">{{ $apotek['status_label'] }}</strong>@if(!empty($apotek['status_info'])) &mdash; {{ $apotek['status_info'] }}@endif
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem; align-items: stretch;">
            <!-- Maps Card -->
            <div style="border: 1px solid var(--border); border-radius: 18px; overflow: hidden; min-height: 340px; box-shadow: var(--shadow-sm);">
                <iframe src="{{ $apotek['maps_embed'] }}" title="Peta lokasi {{ $apotek['nama'] }}" width="100%" height="100%" style="border: 0; min-height: 340px; display: block;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>

            <!-- Details Card Column -->
            <div style="display: flex; flex-direction: column; gap: 1.125rem;">
                <div style="display: flex; gap: 1rem; align-items: flex-start; background: var(--bg-page); border: 1px solid var(--border); border-radius: 16px; padding: 1.375rem; box-shadow: var(--shadow-xs);">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: var(--navy-faint); color: var(--navy); display: flex; align-items: center; justify-content: center; flex-shrink: 0;" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div style="flex: 1;">
                        <div style="font-size: 0.8125rem; font-weight: 700; color: var(--text-muted);">Alamat Apotek</div>
                        <div style="font-size: 0.9375rem; font-weight: 800; color: var(--navy-dark); margin: 0.25rem 0 0.5rem; line-height: 1.5;">{{ $apotek['alamat'] }}</div>
                        <a href="{{ $apotek['link_maps'] }}" target="_blank" rel="noopener" style="font-size: 0.8125rem; font-weight: 700; color: var(--navy); display: inline-flex; align-items: center; gap: 0.25rem;">
                            Buka di Google Maps &rarr;
                        </a>
                    </div>
                </div>

                <div style="display: flex; gap: 1rem; align-items: flex-start; background: var(--bg-page); border: 1px solid var(--border); border-radius: 16px; padding: 1.375rem; box-shadow: var(--shadow-xs);">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: var(--red-light); color: var(--red); display: flex; align-items: center; justify-content: center; flex-shrink: 0;" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div style="flex: 1;">
                        <div style="font-size: 0.8125rem; font-weight: 700; color: var(--text-muted);">Jam Operasional</div>
                        <div style="font-size: 0.9375rem; font-weight: 800; color: var(--navy-dark); margin: 0.25rem 0 0.5rem;">{{ $apotek['jam_ringkas'] }} WIB</div>
                        <a href="{{ route('kontak') }}" style="font-size: 0.8125rem; font-weight: 700; color: var(--navy); display: inline-flex; align-items: center; gap: 0.25rem;">
                            Lihat Jadwal Lengkap &rarr;
                        </a>
                    </div>
                </div>

                <div style="display: flex; gap: 1rem; align-items: flex-start; background: linear-gradient(135deg, #F0FDF4 0%, #FFFFFF 100%); border: 1.5px solid #BBF7D0; border-radius: 16px; padding: 1.375rem; box-shadow: 0 4px 14px rgba(37,211,102,0.08);">
                    <div style="width: 46px; height: 46px; border-radius: 12px; background: var(--wa-green); color: white; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(37,211,102,0.3);" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    </div>
                    <div style="flex: 1;">
                        <div style="font-size: 0.8125rem; font-weight: 700; color: var(--text-muted);">WhatsApp & Pelayanan Cepat</div>
                        <div style="font-size: 1.125rem; font-weight: 800; color: var(--navy-dark); margin: 0.125rem 0 0.75rem;">{{ $apotek['wa_tampil'] }}</div>
                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                            <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo ' . $apotek['nama'] . ', saya ingin bertanya.') }}" target="_blank" rel="noopener" class="btn btn-wa btn-sm">Chat WhatsApp</a>
                            @if(!str_contains($apotek['telepon'] ?? '[ISI', '[ISI'))
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $apotek['telepon']) }}" class="btn btn-outline btn-sm">Telepon</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
