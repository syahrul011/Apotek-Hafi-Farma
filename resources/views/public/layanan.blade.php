@extends('layouts.app')

@section('title', 'Layanan Kefarmasian - Apotek Hafi Farma')
@section('description', 'Layanan tebus resep dokter resmi, konsultasi obat dengan apoteker, dan cek kesehatan berkala di ' . ($apotek['nama'] ?? 'Apotek Hafi Farma') . '.')

@section('content')
<!-- Header -->
<section style="background: linear-gradient(135deg, #F5F7FF 0%, #FFFFFF 50%, #FFF5F5 100%); padding: 3.5rem 0; border-bottom: 1px solid var(--border);">
    <div class="container">
        <div style="max-width: 720px;">
            <span class="section-badge">Standar Pelayanan</span>
            <h1 style="font-size: 2.25rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.75rem; letter-spacing: -0.02em;">
                Pelayanan Kefarmasian Lengkap & Profesional
            </h1>
            <p style="font-size: 1rem; color: var(--text-body); margin: 0; line-height: 1.7;">
                Mengutamakan keamanan pasien (patient safety) dan ketepatan dosis dalam setiap sediaan obat yang kami serahkan.
            </p>
        </div>
    </div>
</section>

<!-- 4 Layanan Utama Grid -->
<section style="padding: 4.5rem 0; background: white;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
            <!-- 1. Tebus Resep -->
            <div style="border: 1px solid var(--border); border-radius: 16px; padding: 2rem; background: var(--bg-page); transition: all 0.25s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-hover)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <div style="width: 52px; height: 52px; border-radius: 12px; background: var(--red-light); color: var(--red); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1.25rem;">
                    📋
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.5rem;">Pelayanan Resep Dokter</h3>
                <p style="font-size: 0.875rem; color: var(--text-muted); line-height: 1.7; margin-bottom: 1.25rem;">
                    Melayani resep dari rumah sakit, klinik, maupun dokter praktik mandiri. Obat diracik dan disiapkan secara higienis oleh tenaga apoteker resmi.
                </p>
                <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo ' . $apotek['nama'] . ', saya ingin tebus resep dokter.') }}" target="_blank" rel="noopener" style="font-size: 0.8125rem; font-weight: 700; color: var(--red); display: inline-flex; align-items: center; gap: 0.25rem;">
                    Upload Resep Dokter Sekarang &rarr;
                </a>
            </div>

            <!-- 2. Konsultasi Apoteker -->
            <div style="border: 1px solid var(--border); border-radius: 16px; padding: 2rem; background: var(--bg-page); transition: all 0.25s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-hover)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <div style="width: 52px; height: 52px; border-radius: 12px; background: var(--navy-faint); color: var(--navy); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1.25rem;">
                    👨‍⚕️
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.5rem;">Konsultasi Obat & Swamedikasi</h3>
                <p style="font-size: 0.875rem; color: var(--text-muted); line-height: 1.7; margin-bottom: 1.25rem;">
                    Konsultasikan indikasi obat, waktu konsumsi, efek samping, dan potensi interaksi dengan obat lain langsung kepada apoteker kami.
                </p>
                <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo Apoteker ' . $apotek['nama'] . ', saya ingin berkonsultasi tentang obat.') }}" target="_blank" rel="noopener" style="font-size: 0.8125rem; font-weight: 700; color: var(--navy); display: inline-flex; align-items: center; gap: 0.25rem;">
                    Tanya Apoteker via WhatsApp &rarr;
                </a>
            </div>

            <!-- 3. Cek Kesehatan -->
            <div style="border: 1px solid var(--border); border-radius: 16px; padding: 2rem; background: var(--bg-page); transition: all 0.25s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-hover)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <div style="width: 52px; height: 52px; border-radius: 12px; background: #EFF6FF; color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1.25rem;">
                    🩺
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.5rem;">Pemeriksaan Kesehatan Dasar</h3>
                <p style="font-size: 0.875rem; color: var(--text-muted); line-height: 1.7; margin-bottom: 1.25rem;">
                    Layanan pemantauan tekanan darah, gula darah sewaktu, dan asam urat langsung di apotek untuk deteksi dini kesehatan Anda.
                </p>
                <span style="font-size: 0.8125rem; font-weight: 700; color: #2563EB;">Layanan Langsung di Apotek</span>
            </div>

            <!-- 4. Antar Obat Cepat -->
            <div style="border: 1px solid var(--border); border-radius: 16px; padding: 2rem; background: var(--bg-page); transition: all 0.25s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-hover)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <div style="width: 52px; height: 52px; border-radius: 12px; background: #ECFDF5; color: var(--success); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1.25rem;">
                    🛵
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.5rem;">Pengantaran Obat</h3>
                <p style="font-size: 0.875rem; color: var(--text-muted); line-height: 1.7; margin-bottom: 1.25rem;">
                    Pesanan obat dapat dikirimkan ke rumah Anda dengan kemasan tersegel rapi, terlindungi dari suhu panas dan aman.
                </p>
                <a href="{{ route('produk.index') }}" style="font-size: 0.8125rem; font-weight: 700; color: var(--success); display: inline-flex; align-items: center; gap: 0.25rem;">
                    Beli Obat Sekarang &rarr;
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Alur Penebusan Resep Dokter -->
<section style="padding: 4.5rem 0; background: var(--bg-page); border-top: 1px solid var(--border);" id="upload-resep">
    <div class="container" style="max-width: 900px;">
        <div style="text-align: center; margin-bottom: 3rem;">
            <span class="section-badge">Panduan Penebusan</span>
            <h2 style="font-size: 2rem; font-weight: 800; color: var(--navy-dark); margin: 0 0 0.5rem;">
                Cara Mudah Tebus Resep Dokter
            </h2>
            <p style="font-size: 0.9375rem; color: var(--text-muted); margin: 0;">4 Langkah praktis tanpa perlu antre berlama-lama di apotek</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; margin-bottom: 2.5rem;">
            <div style="background: white; border-radius: 14px; border: 1px solid var(--border); padding: 1.5rem; text-align: center; box-shadow: var(--shadow-xs);">
                <div style="width: 38px; height: 38px; border-radius: 50%; background: var(--navy); color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; margin: 0 auto 0.75rem;">1</div>
                <h4 style="font-size: 0.9375rem; font-weight: 700; color: var(--navy-dark); margin-bottom: 0.25rem;">Foto Resep</h4>
                <p style="font-size: 0.75rem; color: var(--text-muted); margin: 0;">Ambil foto resep dokter Anda secara jelas dan terbaca.</p>
            </div>
            <div style="background: white; border-radius: 14px; border: 1px solid var(--border); padding: 1.5rem; text-align: center; box-shadow: var(--shadow-xs);">
                <div style="width: 38px; height: 38px; border-radius: 50%; background: var(--navy); color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; margin: 0 auto 0.75rem;">2</div>
                <h4 style="font-size: 0.9375rem; font-weight: 700; color: var(--navy-dark); margin-bottom: 0.25rem;">Kirim WhatsApp</h4>
                <p style="font-size: 0.75rem; color: var(--text-muted); margin: 0;">Kirimkan foto resep via WhatsApp resmi apotek kami.</p>
            </div>
            <div style="background: white; border-radius: 14px; border: 1px solid var(--border); padding: 1.5rem; text-align: center; box-shadow: var(--shadow-xs);">
                <div style="width: 38px; height: 38px; border-radius: 50%; background: var(--navy); color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; margin: 0 auto 0.75rem;">3</div>
                <h4 style="font-size: 0.9375rem; font-weight: 700; color: var(--navy-dark); margin-bottom: 0.25rem;">Konfirmasi & Racik</h4>
                <p style="font-size: 0.75rem; color: var(--text-muted); margin: 0;">Apoteker mengonfirmasi ketersediaan, dosis, dan rincian harga.</p>
            </div>
            <div style="background: white; border-radius: 14px; border: 1px solid var(--border); padding: 1.5rem; text-align: center; box-shadow: var(--shadow-xs);">
                <div style="width: 38px; height: 38px; border-radius: 50%; background: var(--red); color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; margin: 0 auto 0.75rem;">4</div>
                <h4 style="font-size: 0.9375rem; font-weight: 700; color: var(--navy-dark); margin-bottom: 0.25rem;">Ambil / Kirim</h4>
                <p style="font-size: 0.75rem; color: var(--text-muted); margin: 0;">Obat siap diambil di apotek atau dikirimkan ke rumah.</p>
            </div>
        </div>

        <div style="text-align: center;">
            <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo ' . $apotek['nama'] . ', saya ingin upload resep dokter.') }}" target="_blank" rel="noopener" class="btn btn-wa btn-lg">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                Mulai Upload Resep via WhatsApp
            </a>
        </div>
    </div>
</section>
@endsection
