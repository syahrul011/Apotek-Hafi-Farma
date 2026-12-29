@extends('layouts.app')

@section('title', $berita->judul . ' - Apotek Hafi Farma')

@section('content')
<section style="background: #FFFFFF; padding: 1rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #64748B;">
            <a href="{{ route('beranda') }}" style="color: #1E40AF;">Beranda</a>
            <span>/</span>
            <a href="{{ route('kegiatan.index') }}" style="color: #1E40AF;">Kegiatan</a>
            <span>/</span>
            <a href="{{ route('kegiatan.berita') }}" style="color: #1E40AF;">Berita</a>
            <span>/</span>
            <span style="color: #0F172A; font-weight: 600;">{{ substr($berita->judul, 0, 40) }}...</span>
        </div>
    </div>
</section>

<section style="padding: 3.5rem 0 5rem; background: #F8FAFC;">
    <div class="container" style="max-width: 820px;">
        <article style="background: white; border-radius: 16px; border: 1px solid #E2E8F0; padding: 2.5rem; box-shadow: 0 4px 20px -2px rgba(0,0,0,0.04);">
            <div style="font-size: 0.8125rem; color: #64748B; margin-bottom: 1rem;">
                📅 {{ \Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d F Y') }}
            </div>
            <h1 style="font-size: 2rem; font-weight: 800; color: #0F172A; line-height: 1.3; margin: 0 0 1.5rem;">
                {{ $berita->judul }}
            </h1>
            <div style="font-size: 1rem; color: #334155; line-height: 1.85; white-space: pre-line; border-top: 1px solid #F1F5F9; padding-top: 1.5rem;">
                {{ $berita->isi }}
            </div>
        </article>
    </div>
</section>
@endsection
