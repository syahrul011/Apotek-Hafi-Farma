@extends('layouts.app')

@section('title', 'Keranjang Belanja - Apotek Hafi Farma')
@section('description', 'Tinjau obat, suplemen, dan produk kesehatan dalam keranjang belanja Anda sebelum melakukan pemesanan.')

@section('content')
<!-- Header -->
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 2.25rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #64748B; margin-bottom: 0.75rem;">
            <a href="{{ route('beranda') }}" style="color: var(--navy, #1A1F6E); text-decoration: none;">Beranda</a>
            <span>/</span>
            <span style="color: #0F172A; font-weight: 600;">Keranjang Belanja</span>
        </div>
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="font-size: 1.75rem; font-weight: 800; color: #0F172A; margin: 0;">Keranjang Belanja</h1>
                <p style="font-size: 0.875rem; color: #64748B; margin: 0.25rem 0 0;">
                    Tinjau produk yang Anda pilih sebelum melanjutkan ke pembayaran
                </p>
            </div>
            @if($cart->items->isNotEmpty())
            <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan seluruh isi keranjang?');" style="margin: 0;">
                @csrf
                <button type="submit" style="background: none; border: none; color: #DC2626; font-size: 0.8125rem; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 0.375rem; padding: 0.5rem;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                    <span>Kosongkan Keranjang</span>
                </button>
            </form>
            @endif
        </div>
    </div>
</section>

<!-- Content -->
<section style="padding: 3rem 0; background: #F8FAFC;">
    <div class="container">

        <!-- Warnings if any price or stock changed -->
        @if(!empty($warnings))
        <div style="background: #FFFBEB; border: 1.5px solid #FDE68A; border-radius: 12px; padding: 1.25rem; margin-bottom: 2rem;">
            <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9375rem; font-weight: 800; color: #92400E; margin-bottom: 0.5rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span>Pemberitahuan Perubahan Produk</span>
            </div>
            <ul style="margin: 0; padding-left: 1.25rem; font-size: 0.8125rem; color: #78350F; line-height: 1.6;">
                @foreach($warnings as $warn)
                <li>{{ $warn }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if($cart->items->isEmpty())
        <!-- Empty Cart -->
        <div style="background: #FFFFFF; border-radius: 16px; border: 1px dashed #CBD5E1; padding: 4.5rem 1.5rem; text-align: center; max-width: 540px; margin: 0 auto; box-shadow: 0 4px 12px rgba(0,0,0,0.02);">
            <div style="width: 72px; height: 72px; border-radius: 50%; background: #EFF6FF; color: var(--navy, #1A1F6E); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
            </div>
            <h2 style="font-size: 1.375rem; font-weight: 800; color: #0F172A; margin: 0 0 0.5rem;">Keranjang Belanja Masih Kosong</h2>
            <p style="font-size: 0.875rem; color: #64748B; margin: 0 auto 1.75rem; max-width: 380px; line-height: 1.6;">
                Jelajahi beragam pilihan obat bebas, suplemen, vitamin, dan perlengkapan kesehatan keluarga Anda di Apotek Hafi Farma.
            </p>
            <a href="{{ route('produk.index') }}"
                style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.75rem; background: var(--navy, #1A1F6E); color: #FFFFFF; font-size: 0.875rem; font-weight: 700; border-radius: 10px; text-decoration: none; box-shadow: 0 4px 14px rgba(26,31,110,0.3);">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><polyline points="12 5 19 12 12 19"/></svg>
                <span>Mulai Belanja Produk</span>
            </a>
        </div>
        @else
        <!-- Cart Items Layout -->
        <div style="display: grid; grid-template-columns: 1fr 360px; gap: 2rem; align-items: start;" id="cartGrid">

            <!-- Left: List of Items -->
            <div>
                <!-- Pharmacy Advice Box -->
                <div style="background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 12px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.875rem;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1E40AF" stroke-width="2.2" style="flex-shrink: 0;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <div style="font-size: 0.8125rem; color: #1E3A8A; line-height: 1.5;">
                        <b>Pelayanan Farmasi Resmi:</b> Seluruh obat disiapkan dari distributor resmi (PBF) dan dicek langsung oleh apoteker berlisensi SIPA.
                    </div>
                </div>

                <!-- Items Card -->
                <div style="background: #FFFFFF; border-radius: 14px; border: 1px solid #E2E8F0; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
                    <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid #E2E8F0; font-size: 0.9375rem; font-weight: 800; color: #0F172A; display: flex; justify-content: space-between; align-items: center;">
                        <span>Daftar Produk ({{ $cart->items->count() }} Macam Item)</span>
                        <span style="font-size: 0.8125rem; color: #64748B; font-weight: 500;">Total {{ $cart->total_qty }} pcs</span>
                    </div>

                    <div style="padding: 0 1.5rem;">
                        @foreach($cart->items as $item)
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 1.25rem; padding: 1.5rem 0; border-bottom: 1px solid #F1F5F9; flex-wrap: wrap;">
                            
                            <!-- Product Info -->
                            <div style="display: flex; align-items: center; gap: 1rem; flex: 1; min-width: 240px;">
                                <div style="width: 60px; height: 60px; border-radius: 10px; background: #FFFFFF; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden; padding: 4px;">
                                    @if($item->produk && $item->produk->gambar)
                                        <img src="{{ asset('storage/' . $item->produk->gambar) }}" alt="{{ $item->produk->image_alt ?? $item->produk->nama_produk }}" width="52" height="52" style="width: 100%; height: 100%; object-fit: contain;" loading="lazy">
                                    @else
                                        <span style="font-size: 1.75rem;">💊</span>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('produk.show', $item->produk_id) }}" style="font-size: 0.9375rem; font-weight: 700; color: #0F172A; text-decoration: none; line-height: 1.35; display: block;">
                                        {{ $item->produk->nama_produk }}
                                    </a>
                                    <div style="font-size: 0.75rem; color: #64748B; margin-top: 0.25rem;">
                                        Kategori: {{ $item->produk->kategori?->nama_kategori ?? 'Umum' }}
                                        @if($item->produk->kemasan) • {{ $item->produk->kemasan }} @endif
                                    </div>
                                    <div style="font-size: 0.875rem; font-weight: 800; color: #1E40AF; margin-top: 0.375rem;">
                                        Rp {{ number_format($item->produk->harga, 0, ',', '.') }} <span style="font-size: 0.75rem; font-weight: 500; color: #64748B;">/ pcs</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Quantity Control Form -->
                            <div style="display: flex; align-items: center; gap: 1.5rem;">
                                <form method="POST" action="{{ route('cart.update', $item->id) }}" id="formQty{{ $item->id }}" style="display: flex; align-items: center; border: 1.5px solid #CBD5E1; border-radius: 8px; overflow: hidden; background: white; margin: 0;">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" name="qty" value="{{ $item->qty - 1 }}" style="width: 32px; height: 32px; background: #F8FAFC; border: none; cursor: pointer; font-size: 1.125rem; font-weight: 700; color: #475569;" title="Kurangi 1">&minus;</button>
                                    <span style="width: 38px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 0.875rem; font-weight: 800; color: #0F172A;">
                                        {{ $item->qty }}
                                    </span>
                                    <button type="submit" name="qty" value="{{ min(10, min($item->produk->stok, $item->qty + 1)) }}" style="width: 32px; height: 32px; background: #F8FAFC; border: none; cursor: pointer; font-size: 1.125rem; font-weight: 700; color: #475569;" title="Tambah 1" {{ $item->qty >= min(10, $item->produk->stok) ? 'disabled' : '' }}>&plus;</button>
                                </form>

                                <!-- Subtotal per Item -->
                                <div style="min-width: 100px; text-align: right;">
                                    <div style="font-size: 0.9375rem; font-weight: 800; color: #0F172A;">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </div>
                                </div>

                                <!-- Delete Item -->
                                <form method="POST" action="{{ route('cart.remove', $item->id) }}" onsubmit="return confirm('Hapus item ini dari keranjang?');" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: none; border: none; color: #94A3B8; cursor: pointer; padding: 0.375rem; display: flex; align-items: center; border-radius: 6px; transition: color 0.2s;" title="Hapus produk">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                    </button>
                                </form>
                            </div>

                        </div>
                        @endforeach
                    </div>

                    <div style="padding: 1rem 1.5rem; background: #F8FAFC; display: flex; justify-content: space-between; align-items: center;">
                        <a href="{{ route('produk.index') }}" style="display: inline-flex; align-items: center; gap: 0.375rem; font-size: 0.8125rem; color: var(--navy, #1A1F6E); font-weight: 700; text-decoration: none;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><polyline points="12 19 5 12 12 5"/></svg>
                            <span>Lanjut Belanja Produk Lain</span>
                        </a>
                    </div>
                </div>

                <!-- Consultation & Disclaimer Note -->
                <div style="margin-top: 1.5rem; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 1.25rem; font-size: 0.8125rem; color: #64748B; line-height: 1.6;">
                    <b style="color: #0F172A;">Perhatian Kefarmasian:</b> Baca aturan pakai dan indikasi obat dengan seksama. Apabila memiliki kondisi medis khusus, sedang hamil/menyusui, atau ragu mengenai dosis, konsultasikan langsung dengan apoteker kami.
                </div>
            </div>

            <!-- Right: Order Summary Card -->
            <div style="background: #FFFFFF; border-radius: 14px; border: 1px solid #E2E8F0; padding: 1.75rem; box-shadow: 0 4px 15px rgba(0,0,0,0.03); position: sticky; top: 90px;">
                <h2 style="font-size: 1.125rem; font-weight: 800; color: #0F172A; margin: 0 0 1.25rem; padding-bottom: 0.75rem; border-bottom: 1px solid #F1F5F9;">
                    Ringkasan Belanja
                </h2>

                <div style="display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.875rem; margin-bottom: 1.25rem;">
                    <div style="display: flex; justify-content: space-between; color: #64748B;">
                        <span>Total Kuantitas:</span>
                        <span style="font-weight: 700; color: #0F172A;">{{ $cart->total_qty }} item</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; color: #64748B;">
                        <span>Subtotal Produk:</span>
                        <span style="font-weight: 700; color: #0F172A;">Rp {{ number_format($cart->total_harga, 0, ',', '.') }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; color: #64748B;">
                        <span>Ongkos Kirim:</span>
                        <span style="font-size: 0.8125rem; color: #059669; font-weight: 600;">Dihitung di Checkout</span>
                    </div>
                </div>

                <div style="border-top: 1.5px dashed #CBD5E1; padding-top: 1rem; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: baseline;">
                    <span style="font-size: 1rem; font-weight: 800; color: #0F172A;">Perkiraan Total:</span>
                    <span style="font-size: 1.375rem; font-weight: 900; color: #1E40AF;">
                        Rp {{ number_format($cart->total_harga, 0, ',', '.') }}
                    </span>
                </div>

                <!-- Checkout Button -->
                <a href="{{ route('checkout') }}"
                    style="width: 100%; padding: 0.875rem 1.25rem; background: var(--navy, #1A1F6E); color: #FFFFFF; font-size: 0.9375rem; font-weight: 700; border-radius: 10px; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 0.625rem; box-shadow: 0 4px 14px rgba(26,31,110,0.3); transition: all 0.2s;">
                    <span>Lanjut ke Checkout</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>

                <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: center; gap: 0.5rem; font-size: 0.75rem; color: #64748B;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span>Pesanan diproses langsung di website resmi</span>
                </div>
            </div>

        </div>
        @endif

    </div>
</section>

@push('styles')
<style>
    @media (max-width: 900px) {
        #cartGrid {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endpush
@endsection
