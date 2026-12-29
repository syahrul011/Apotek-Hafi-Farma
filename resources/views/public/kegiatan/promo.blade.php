@extends('layouts.app')

@section('title', 'Promo & Diskon Kesehatan - Apotek Hafi Farma')

@section('content')
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 2.5rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #64748B; margin-bottom: 0.75rem;">
            <a href="{{ route('beranda') }}" style="color: #1E40AF;">Beranda</a>
            <span>/</span>
            <a href="{{ route('kegiatan.index') }}" style="color: #1E40AF;">Kegiatan</a>
            <span>/</span>
            <span style="color: #0F172A; font-weight: 600;">Promo</span>
        </div>
        <h1 style="font-size: 2rem; font-weight: 800; color: #0F172A; margin: 0;">Promo & Penawaran Spesial</h1>
    </div>
</section>

<section style="padding: 3.5rem 0; background: white;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem;">
            @forelse($promos as $promo)
            <div style="background: linear-gradient(135deg, #EFF6FF 0%, #F0FDF4 100%); border: 1px solid #BFDBFE; border-radius: 14px; padding: 2rem; display: flex; flex-direction: column;">
                <span class="badge" style="background: #1E40AF; color: white; align-self: flex-start; margin-bottom: 0.75rem;">Promo Spesial</span>
                <h3 style="font-size: 1.25rem; font-weight: 700; color: #0F172A; margin: 0 0 0.5rem;">{{ $promo->judul }}</h3>
                <p style="font-size: 0.875rem; color: #475569; line-height: 1.6; margin-bottom: 1.5rem;">{{ $promo->deskripsi }}</p>
                <div style="margin-top: auto;">
                    <a href="https://wa.me/6281234567890?text=Halo%20Apotek%20Hafi%20Farma,%20saya%20ingin%20info%20promo%20{{ urlencode($promo->judul) }}" target="_blank" class="btn btn-primary btn-sm">
                        Klaim via WhatsApp →
                    </a>
                </div>
            </div>
            @empty
            <p style="color: #64748B; grid-column: 1 / -1; text-align: center;">Saat ini belum ada promo aktif.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
