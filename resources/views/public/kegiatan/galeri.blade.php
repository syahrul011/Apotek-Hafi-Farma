@extends('layouts.app')

@section('title', 'Galeri Apotek - Apotek Hafi Farma')

@section('content')
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 2.5rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #64748B; margin-bottom: 0.75rem;">
            <a href="{{ route('beranda') }}" style="color: #1E40AF;">Beranda</a>
            <span>/</span>
            <a href="{{ route('kegiatan.index') }}" style="color: #1E40AF;">Kegiatan</a>
            <span>/</span>
            <span style="color: #0F172A; font-weight: 600;">Galeri</span>
        </div>
        <h1 style="font-size: 2rem; font-weight: 800; color: #0F172A; margin: 0;">Galeri Foto Apotek & Kegiatan</h1>
    </div>
</section>

<section style="padding: 3.5rem 0; background: white;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.5rem;">
            @forelse($galeris as $g)
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden;">
                <div style="width: 100%; aspect-ratio: 4/3; background: #E2E8F0; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                    @if($g->gambar)
                        <img src="{{ asset('storage/' . $g->gambar) }}" alt="{{ $g->judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        🏥
                    @endif
                </div>
                <div style="padding: 1rem;">
                    <div style="font-size: 0.75rem; color: #64748B; margin-bottom: 0.25rem;">📅 {{ \Carbon\Carbon::parse($g->tanggal)->translatedFormat('d F Y') }}</div>
                    <div style="font-size: 0.9375rem; font-weight: 700; color: #0F172A;">{{ $g->judul }}</div>
                </div>
            </div>
            @empty
            <div style="grid-column: 1 / -1; padding: 4rem; text-align: center; color: #64748B;">
                Belum ada dokumentasi foto galeri yang diunggah.
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
