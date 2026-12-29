@extends('layouts.app')

@section('title', 'Kegiatan, Berita & Promo - Apotek Hafi Farma')

@section('content')
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 3rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <span class="section-badge">Aktivitas & Berita</span>
        <h1 style="font-size: 2.25rem; font-weight: 800; color: #0F172A; margin: 0 0 0.5rem; letter-spacing: -0.02em;">
            Kegiatan, Berita & Promo Apotek
        </h1>
        <p style="font-size: 1rem; color: #64748B; margin: 0;">
            Ikuti informasi terbaru, program edukasi sosial, dan penawaran spesial kesehatan.
        </p>
    </div>
</section>

<!-- Sub navigation for Kegiatan -->
<section style="background: white; border-bottom: 1px solid #E2E8F0; padding: 0.75rem 0;">
    <div class="container" style="display: flex; gap: 1.5rem;">
        <a href="{{ route('kegiatan.index') }}" style="font-weight: 700; color: #1E40AF; border-bottom: 2px solid #1E40AF; padding-bottom: 0.5rem; margin-bottom: -0.75rem;">Semua Kegiatan</a>
        <a href="{{ route('kegiatan.berita') }}" style="font-weight: 500; color: #64748B;">Berita Apotek</a>
        <a href="{{ route('kegiatan.promo') }}" style="font-weight: 500; color: #64748B;">Promo Spesial</a>
        <a href="{{ route('kegiatan.galeri') }}" style="font-weight: 500; color: #64748B;">Galeri Foto</a>
    </div>
</section>

<!-- Main content -->
<section style="padding: 3.5rem 0; background: #F8FAFC;">
    <div class="container">
        <!-- Promo Section -->
        @if($promos->count() > 0)
        <div style="margin-bottom: 3rem;">
            <h2 style="font-size: 1.375rem; font-weight: 800; color: #0F172A; margin-bottom: 1.25rem;">🎁 Promo Terbaru</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.25rem;">
                @foreach($promos as $promo)
                <div style="background: linear-gradient(135deg, #EFF6FF 0%, #F0FDF4 100%); border: 1px solid #BFDBFE; border-radius: 12px; padding: 1.5rem;">
                    <div style="font-size: 0.75rem; font-weight: 700; color: #1E40AF; margin-bottom: 0.375rem;">PROMO APOTEK</div>
                    <h3 style="font-size: 1.125rem; font-weight: 700; color: #0F172A; margin-bottom: 0.5rem;">{{ $promo->judul }}</h3>
                    <p style="font-size: 0.875rem; color: #475569; line-height: 1.6; margin-bottom: 1rem;">{{ $promo->deskripsi }}</p>
                    <a href="https://wa.me/6281234567890?text=Halo%20Apotek%20Hafi%20Farma,%20saya%20tertarik%20promo%20{{ urlencode($promo->judul) }}" target="_blank" class="btn btn-primary btn-sm">Klaim via WhatsApp →</a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Berita Section -->
        <div style="margin-bottom: 3rem;">
            <h2 style="font-size: 1.375rem; font-weight: 800; color: #0F172A; margin-bottom: 1.25rem;">📰 Berita & Informasi</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                @forelse($beritas as $berita)
                <div style="background: white; border: 1px solid #E2E8F0; border-radius: 12px; padding: 1.5rem;">
                    <div style="font-size: 0.75rem; color: #64748B; margin-bottom: 0.5rem;">📅 {{ \Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d F Y') }}</div>
                    <h3 style="font-size: 1.0625rem; font-weight: 700; color: #0F172A; margin-bottom: 0.5rem;">{{ $berita->judul }}</h3>
                    <p style="font-size: 0.875rem; color: #475569; line-height: 1.6; margin-bottom: 1rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $berita->isi }}
                    </p>
                    <a href="{{ route('kegiatan.berita.show', $berita->id) }}" style="font-size: 0.8125rem; font-weight: 700; color: #1E40AF;">Baca Berita Lengkap →</a>
                </div>
                @empty
                <p style="color: #64748B;">Belum ada berita kegiatan.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
