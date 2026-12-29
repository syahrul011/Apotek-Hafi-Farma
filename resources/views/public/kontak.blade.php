@extends('layouts.app')

@section('title', 'Kontak & Lokasi - ' . ($apotek['nama'] ?? 'Apotek Hafi Farma'))
@section('description', 'Hubungi Apotek Hafi Farma via WhatsApp, telepon, atau kunjungi alamat fisik apotek kami.')

@section('content')
<section style="background: linear-gradient(135deg, #F5F7FF 0%, #FFFFFF 50%, #FFF5F5 100%); padding: 3.5rem 0; border-bottom: 1px solid var(--border);">
    <div class="container" style="max-width: 820px; text-align: center;">
        <span class="section-badge">Hubungi Kami</span>
        <h1 style="font-size: 2.25rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.5rem; letter-spacing: -0.02em;">
            Kontak & Lokasi Apotek
        </h1>
        <p style="font-size: 1rem; color: var(--text-body); margin: 0;">
            Apoteker kami siap membantu konsultasi, informasi ketersediaan obat, dan pemesanan resep Anda.
        </p>
    </div>
</section>

<section style="padding: 4.5rem 0; background: white;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2.5rem; align-items: start;">
            <!-- Informational Column -->
            <div>
                <h2 style="font-size: 1.5rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 1.25rem;">
                    Saluran Komunikasi Resmi
                </h2>

                <div style="display: flex; flex-direction: column; gap: 1.25rem; margin-bottom: 2rem;">
                    <!-- WhatsApp -->
                    <div style="display: flex; gap: 1rem; align-items: flex-start; background: linear-gradient(135deg, #F0FDF4 0%, #FFFFFF 100%); border: 1.5px solid #BBF7D0; border-radius: 16px; padding: 1.375rem; box-shadow: 0 4px 12px rgba(37,211,102,0.08);">
                        <div style="width: 46px; height: 46px; border-radius: 12px; background: var(--wa-green); color: white; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 10px rgba(37,211,102,0.3);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        </div>
                        <div>
                            <div style="font-size: 0.8125rem; font-weight: 700; color: var(--text-muted);">WhatsApp Resmi (Respon Cepat)</div>
                            <div style="font-size: 1.125rem; font-weight: 800; color: var(--navy-dark); margin: 0.125rem 0 0.5rem;">{{ $apotek['wa_tampil'] }}</div>
                            <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo ' . $apotek['nama'] . ', saya ingin bertanya.') }}" target="_blank" rel="noopener" class="btn btn-wa btn-sm">Chat Sekarang &rarr;</a>
                        </div>
                    </div>

                    <!-- Alamat Fisik -->
                    <div style="display: flex; gap: 1rem; align-items: flex-start; background: var(--bg-page); border: 1px solid var(--border); border-radius: 16px; padding: 1.375rem; box-shadow: var(--shadow-xs);">
                        <div style="width: 46px; height: 46px; border-radius: 12px; background: var(--navy-faint); color: var(--navy); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div>
                            <div style="font-size: 0.8125rem; font-weight: 700; color: var(--text-muted);">Alamat Fisik Apotek</div>
                            <div style="font-size: 0.9375rem; font-weight: 800; color: var(--navy-dark); margin: 0.125rem 0 0.5rem; line-height: 1.5;">
                                {{ $apotek['alamat'] }}
                            </div>
                            <a href="{{ $apotek['link_maps'] }}" target="_blank" rel="noopener" style="font-size: 0.8125rem; font-weight: 700; color: var(--navy); display: inline-flex; align-items: center; gap: 0.25rem;">
                                Buka di Google Maps &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Jam Operasional -->
                    <div style="display: flex; gap: 1rem; align-items: flex-start; background: var(--bg-page); border: 1px solid var(--border); border-radius: 16px; padding: 1.375rem; box-shadow: var(--shadow-xs);">
                        <div style="width: 46px; height: 46px; border-radius: 12px; background: var(--red-light); color: var(--red); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-size: 0.8125rem; font-weight: 700; color: var(--text-muted);">Jam Operasional Apotek</div>
                            <div style="font-size: 0.9375rem; font-weight: 800; color: var(--navy-dark); margin: 0.25rem 0 0.5rem;">
                                {{ $apotek['jam_ringkas'] }} WIB
                            </div>
                            <div style="font-size: 0.8125rem; color: {{ ($apotek['is_buka'] ?? false) ? 'var(--success)' : 'var(--red)' }}; font-weight: 700;">
                                Status: {{ $apotek['status_label'] ?? 'Tutup' }}{{ !empty($apotek['status_info']) ? ' — ' . $apotek['status_info'] : '' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Resep & Map Column -->
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <!-- Upload Resep Form Card -->
                <div style="background: linear-gradient(135deg, var(--navy-faint) 0%, #FFFFFF 100%); border: 1.5px solid #DDE0F5; border-radius: 18px; padding: 2rem; box-shadow: var(--shadow-sm);" id="upload-resep">
                    <span class="badge" style="background: var(--navy); color: white; margin-bottom: 0.75rem;">Layanan Resep Dokter</span>
                    <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.5rem;">
                        Tebus Resep Dokter Secara Online
                    </h3>
                    <p style="font-size: 0.875rem; color: var(--text-body); line-height: 1.6; margin-bottom: 1.5rem;">
                        Kirimkan foto resep dokter Anda ke WhatsApp apotek. Apoteker kami akan memverifikasi keabsahan resep dan ketersediaan obat untuk Anda.
                    </p>

                    <div style="background: white; border-radius: 14px; padding: 1.5rem; border: 1px dashed #BFDBFE; text-align: center; margin-bottom: 1.25rem;">
                        <div style="font-size: 2.25rem; margin-bottom: 0.5rem;">📋</div>
                        <div style="font-size: 0.875rem; font-weight: 700; color: var(--navy-dark); margin-bottom: 0.25rem;">Kirim Foto Resep via WhatsApp</div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Format foto jelas (.jpg, .png) & resep dari dokter berizin</div>
                    </div>

                    <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo ' . $apotek['nama'] . ', saya ingin upload resep dokter.') }}" target="_blank" rel="noopener" class="btn btn-wa btn-lg" style="width: 100%; justify-content: center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        Kirim Foto Resep via WhatsApp
                    </a>
                </div>

                <!-- Google Maps Frame -->
                <div style="border: 1px solid var(--border); border-radius: 18px; overflow: hidden; height: 260px; box-shadow: var(--shadow-sm);">
                    <iframe src="{{ $apotek['maps_embed'] }}" title="Peta lokasi {{ $apotek['nama'] }}" width="100%" height="100%" style="border: 0; display: block;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
