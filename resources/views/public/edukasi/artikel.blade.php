@extends('layouts.app')

@section('title', 'Daftar Artikel Kesehatan - Apotek Hafi Farma')

@section('content')
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 2.5rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #64748B; margin-bottom: 0.75rem;">
            <a href="{{ route('beranda') }}" style="color: #1E40AF;">Beranda</a>
            <span>/</span>
            <a href="{{ route('edukasi.index') }}" style="color: #1E40AF;">Edukasi</a>
            <span>/</span>
            <span style="color: #0F172A; font-weight: 600;">Semua Artikel</span>
        </div>
        <h1 style="font-size: 2rem; font-weight: 800; color: #0F172A; margin: 0;">Artikel Kesehatan & Obat</h1>
    </div>
</section>

<section style="padding: 3.5rem 0; background: white;">
    <div class="container">
        <!-- Search bar -->
        <form action="{{ route('edukasi.artikel') }}" method="GET" style="max-width: 480px; margin-bottom: 2.5rem;">
            <div style="display: flex; gap: 0.5rem;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari topik artikel kesehatan..." 
                       style="flex: 1; padding: 0.625rem 1rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem;">
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
            </div>
        </form>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            @forelse($artikels as $art)
            <div style="background: white; border-radius: 12px; border: 1px solid #E2E8F0; padding: 1.5rem; display: flex; flex-direction: column;">
                <div style="font-size: 0.75rem; color: #64748B; margin-bottom: 0.5rem;">
                    📅 {{ \Carbon\Carbon::parse($art->tanggal)->translatedFormat('d F Y') }}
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
            @empty
            <p style="color: #64748B; grid-column: 1 / -1; text-align: center;">Tidak ada artikel yang cocok dengan pencarian.</p>
            @endforelse
        </div>

        @if($artikels->hasPages())
        <div style="margin-top: 2.5rem; display: flex; justify-content: center;">
            {{ $artikels->links() }}
        </div>
        @endif
    </div>
</section>
@endsection
