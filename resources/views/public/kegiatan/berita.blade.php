@extends('layouts.app')

@section('title', 'Berita & Pengumuman - Apotek Hafi Farma')

@section('content')
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 2.5rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #64748B; margin-bottom: 0.75rem;">
            <a href="{{ route('beranda') }}" style="color: #1E40AF;">Beranda</a>
            <span>/</span>
            <a href="{{ route('kegiatan.index') }}" style="color: #1E40AF;">Kegiatan</a>
            <span>/</span>
            <span style="color: #0F172A; font-weight: 600;">Berita</span>
        </div>
        <h1 style="font-size: 2rem; font-weight: 800; color: #0F172A; margin: 0;">Berita & Pengumuman Apotek</h1>
    </div>
</section>

<section style="padding: 3.5rem 0; background: white;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            @forelse($beritas as $berita)
            <div style="background: white; border: 1px solid #E2E8F0; border-radius: 12px; padding: 1.5rem; display: flex; flex-direction: column;">
                <div style="font-size: 0.75rem; color: #64748B; margin-bottom: 0.5rem;">📅 {{ \Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d F Y') }}</div>
                <h3 style="font-size: 1.125rem; font-weight: 700; color: #0F172A; margin-bottom: 0.5rem;">{{ $berita->judul }}</h3>
                <p style="font-size: 0.875rem; color: #475569; line-height: 1.6; margin-bottom: 1rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                    {{ $berita->isi }}
                </p>
                <a href="{{ route('kegiatan.berita.show', $berita->id) }}" style="margin-top: auto; font-size: 0.8125rem; font-weight: 700; color: #1E40AF;">Baca Selengkapnya →</a>
            </div>
            @empty
            <p style="color: #64748B; grid-column: 1 / -1; text-align: center;">Belum ada berita.</p>
            @endforelse
        </div>

        @if($beritas->hasPages())
        <div style="margin-top: 2.5rem; display: flex; justify-content: center;">
            {{ $beritas->links() }}
        </div>
        @endif
    </div>
</section>
@endsection
