@extends('layouts.app')

@section('title', $artikel->judul . ' - Edukasi Apotek Hafi Farma')
@section('description', substr(strip_tags($artikel->isi), 0, 160))

@section('content')
<section style="background: #FFFFFF; padding: 1rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #64748B; flex-wrap: wrap;">
            <a href="{{ route('beranda') }}" style="color: #1E40AF;">Beranda</a>
            <span>/</span>
            <a href="{{ route('edukasi.index') }}" style="color: #1E40AF;">Edukasi</a>
            <span>/</span>
            <a href="{{ route('edukasi.artikel') }}" style="color: #1E40AF;">Artikel</a>
            <span>/</span>
            <span style="color: #0F172A; font-weight: 600;">{{ substr($artikel->judul, 0, 40) }}...</span>
        </div>
    </div>
</section>

<section style="padding: 3.5rem 0 5rem; background: #F8FAFC;">
    <div class="container" style="max-width: 820px;">
        <article style="background: white; border-radius: 16px; border: 1px solid #E2E8F0; padding: 2.5rem; box-shadow: 0 4px 20px -2px rgba(0,0,0,0.04);">
            <div style="display: flex; align-items: center; gap: 0.75rem; font-size: 0.8125rem; color: #64748B; margin-bottom: 1rem;">
                <span class="badge" style="background: #EFF6FF; color: #1E40AF;">Edukasi Kesehatan</span>
                <span>📅 {{ \Carbon\Carbon::parse($artikel->tanggal)->translatedFormat('d F Y') }}</span>
                <span>•</span>
                <span>Ditinjau oleh Tim Apoteker</span>
            </div>

            <h1 style="font-size: 2rem; font-weight: 800; color: #0F172A; line-height: 1.3; margin: 0 0 1.5rem; letter-spacing: -0.02em;">
                {{ $artikel->judul }}
            </h1>

            <div style="font-size: 1rem; color: #334155; line-height: 1.85; white-space: pre-line; border-top: 1px solid #F1F5F9; padding-top: 1.5rem;">
                {{ $artikel->isi }}
            </div>

            <!-- Pharmacist Consultation Banner inside article -->
            <div style="margin-top: 3rem; background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 12px; padding: 1.5rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h4 style="font-size: 1rem; font-weight: 700; color: #166534; margin: 0 0 0.25rem;">Konsultasikan Terapi Obat Anda</h4>
                    <p style="font-size: 0.8125rem; color: #15803D; margin: 0;">Apoteker kami siap menjawab pertanyaan seputar dosis & interaksi obat.</p>
                </div>
                <a href="https://wa.me/6281234567890?text=Halo%20Apoteker%20Hafi%20Farma,%20saya%20membaca%20artikel%20{{ urlencode($artikel->judul) }}" target="_blank" class="btn btn-wa btn-sm">
                    Tanya Apoteker
                </a>
            </div>
        </article>

        <!-- Related Articles -->
        @if($related->count() > 0)
        <div style="margin-top: 3rem;">
            <h3 style="font-size: 1.25rem; font-weight: 700; color: #0F172A; margin-bottom: 1.25rem;">Artikel Terkait Lainnya</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
                @foreach($related as $rel)
                <a href="{{ route('edukasi.artikel.show', $rel->id) }}" style="background: white; border: 1px solid #E2E8F0; border-radius: 10px; padding: 1.25rem; display: block; text-decoration: none;">
                    <div style="font-size: 0.75rem; color: #64748B; margin-bottom: 0.375rem;">📅 {{ \Carbon\Carbon::parse($rel->tanggal)->translatedFormat('d M Y') }}</div>
                    <div style="font-size: 0.875rem; font-weight: 700; color: #0F172A; line-height: 1.4;">{{ $rel->judul }}</div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
