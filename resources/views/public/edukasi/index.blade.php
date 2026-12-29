@extends('layouts.app')

@section('title', 'Edukasi Kesehatan & Informasi Obat - Apotek Hafi Farma')
@section('description', 'Pusat edukasi kesehatan, tips penggunaan obat bijak dari apoteker, dan jawaban pertanyaan umum seputar kesehatan.')

@section('content')
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 3rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <div style="max-width: 720px;">
            <span class="section-badge">Edukasi Farmasi</span>
            <h1 style="font-size: 2.25rem; font-weight: 800; color: #0F172A; margin: 0 0 0.75rem; letter-spacing: -0.02em;">
                Pusat Informasi & Edukasi Kesehatan
            </h1>
            <p style="font-size: 1rem; color: #64748B; margin: 0; line-height: 1.7;">
                Membantu Anda dan keluarga memahami cara tepat konsumsi obat, pencegahan penyakit, dan hidup sehat.
            </p>
        </div>
    </div>
</section>

<!-- Artikel List Section -->
<section style="padding: 4rem 0; background: white; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h2 style="font-size: 1.75rem; font-weight: 800; color: #0F172A; margin: 0 0 0.25rem;">Artikel Kesehatan Terbaru</h2>
                <p style="font-size: 0.9375rem; color: #64748B; margin: 0;">Disusun dan ditinjau oleh tim apoteker profesional</p>
            </div>
            <a href="{{ route('edukasi.artikel') }}" class="btn btn-outline btn-sm">Lihat Semua Artikel →</a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            @forelse($artikels as $art)
            <div style="background: white; border-radius: 14px; border: 1px solid #E2E8F0; overflow: hidden; display: flex; flex-direction: column; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="padding: 1.75rem; flex: 1; display: flex; flex-direction: column;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #64748B; margin-bottom: 0.75rem;">
                        <span>📅 {{ \Carbon\Carbon::parse($art->tanggal)->translatedFormat('d M Y') }}</span>
                        <span>•</span>
                        <span style="color: #0D9488; font-weight: 600;">Edukasi Farmasi</span>
                    </div>

                    <h3 style="font-size: 1.125rem; font-weight: 700; color: #0F172A; line-height: 1.4; margin: 0 0 0.75rem;">
                        {{ $art->judul }}
                    </h3>

                    <p style="font-size: 0.875rem; color: #475569; line-height: 1.6; margin: 0 0 1.25rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $art->isi }}
                    </p>

                    <a href="{{ route('edukasi.artikel.show', $art->id) }}" style="margin-top: auto; font-size: 0.8125rem; font-weight: 700; color: #1E40AF;">
                        Baca Selengkapnya →
                    </a>
                </div>
            </div>
            @empty
            <p style="color: #64748B;">Belum ada artikel.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- FAQ Preview Section -->
<section style="padding: 4rem 0; background: #F8FAFC;">
    <div class="container" style="max-width: 840px;">
        <div style="text-align: center; margin-bottom: 2.5rem;">
            <span class="section-badge">FAQ</span>
            <h2 style="font-size: 1.75rem; font-weight: 800; color: #0F172A; margin: 0 0 0.5rem;">Pertanyaan yang Sering Diajukan</h2>
            <p style="font-size: 0.9375rem; color: #64748B; margin: 0;">Rangkuman pertanyaan pasien seputar layanan obat dan tebus resep</p>
        </div>

        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            @foreach($faqs as $idx => $faq)
            <div class="faq-item" x-data="{ open: {{ $idx === 0 ? 'true' : 'false' }} }">
                <button type="button" class="faq-button" @click="open = !open">
                    <span>{{ $faq->pertanyaan }}</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="transition: transform 0.2s;" :style="open ? 'transform: rotate(180deg)' : ''"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-answer" x-show="open" style="display: none;">
                    {{ $faq->jawaban }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
