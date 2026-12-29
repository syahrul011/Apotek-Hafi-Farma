@extends('layouts.app')

@section('title', 'Tanya Jawab (FAQ) - Apotek Hafi Farma')

@section('content')
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 3rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container" style="max-width: 820px; text-align: center;">
        <span class="section-badge">Bantuan Pasien</span>
        <h1 style="font-size: 2.25rem; font-weight: 800; color: #0F172A; margin: 0 0 0.5rem; letter-spacing: -0.02em;">
            Pertanyaan yang Sering Diajukan
        </h1>
        <p style="font-size: 1rem; color: #64748B; margin: 0;">
            Kumpulan panduan mengenai pemesanan obat, legalitas resep dokter, dan pengiriman aman.
        </p>
    </div>
</section>

<section style="padding: 4rem 0; background: white;">
    <div class="container" style="max-width: 820px;">
        <div style="display: flex; flex-direction: column; gap: 0.875rem;">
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

        <div style="margin-top: 3rem; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 14px; padding: 2rem; text-align: center;">
            <h3 style="font-size: 1.125rem; font-weight: 700; color: #0F172A; margin-bottom: 0.5rem;">Tidak Menemukan Jawaban?</h3>
            <p style="font-size: 0.875rem; color: #64748B; margin-bottom: 1.25rem;">Tim apoteker kami dengan senang hati menjawab pertanyaan Anda secara langsung.</p>
            <a href="https://wa.me/6281234567890?text=Halo%20Apoteker%20Hafi%20Farma,%20saya%20ingin%20bertanya" target="_blank" class="btn btn-wa btn-md">
                Hubungi Kami via WhatsApp
            </a>
        </div>
    </div>
</section>
@endsection
