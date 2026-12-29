@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya - Apotek Hafi Farma')
@section('description', 'Pantau status, riwayat pemesanan obat, dan bukti transaksi Anda di Apotek Hafi Farma.')

@section('content')
<!-- Header Page -->
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 2.25rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #64748B; margin-bottom: 0.75rem;">
            <a href="{{ route('beranda') }}" style="color: var(--navy, #1A1F6E); text-decoration: none;">Beranda</a>
            <span>/</span>
            <a href="{{ route('akun.index') }}" style="color: var(--navy, #1A1F6E); text-decoration: none;">Akun Saya</a>
            <span>/</span>
            <span style="color: #0F172A; font-weight: 600;">Pesanan Saya</span>
        </div>
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="font-size: 1.75rem; font-weight: 800; color: #0F172A; margin: 0 0 0.25rem;">Riwayat Pesanan Saya</h1>
                <p style="font-size: 0.875rem; color: #64748B; margin: 0;">
                    Kelola dan pantau seluruh transaksi obat dan produk kesehatan Anda.
                </p>
            </div>
            <a href="{{ route('produk.index') }}" class="btn btn-primary btn-sm" style="font-weight: 700; background: var(--navy, #1A1F6E); display: inline-flex; align-items: center; gap: 0.375rem;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14"/><polyline points="12 5 19 12 12 19"/></svg>
                <span>Beli Obat Baru</span>
            </a>
        </div>
    </div>
</section>

<section style="padding: 2.5rem 0 4rem; background: #F8FAFC;">
    <div class="container">

        <!-- Flash messages -->
        @if(session('success'))
        <div style="background: #ECFDF5; border: 1.5px solid #A7F3D0; border-radius: 12px; padding: 1.25rem; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.75rem;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" style="flex-shrink: 0;"><path d="M20 6L9 17l-5-5"/></svg>
            <div style="font-size: 0.875rem; font-weight: 700; color: #065F46;">{{ session('success') }}</div>
        </div>
        @endif

        @if(session('error'))
        <div style="background: #FEF2F2; border: 1.5px solid #FCA5A5; border-radius: 12px; padding: 1.25rem; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.75rem;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.5" style="flex-shrink: 0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div style="font-size: 0.875rem; font-weight: 700; color: #991B1B;">{{ session('error') }}</div>
        </div>
        @endif

        <!-- Filter Status Tabs -->
        <div style="background: white; border-radius: 14px; border: 1px solid #E2E8F0; padding: 0.5rem; margin-bottom: 2rem; display: flex; gap: 0.5rem; overflow-x: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
            
            <a href="{{ route('pesanan.index', ['status' => 'semua']) }}"
               style="padding: 0.625rem 1rem; border-radius: 8px; font-size: 0.8125rem; font-weight: 700; text-decoration: none; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.2s;
               {{ $status === 'semua' || empty($status) ? 'background: var(--navy, #1A1F6E); color: white;' : 'background: transparent; color: #64748B;' }}">
                <span>Semua Pesanan</span>
                <span style="font-size: 0.6875rem; padding: 0.1rem 0.45rem; border-radius: 999px; {{ $status === 'semua' || empty($status) ? 'background: rgba(255,255,255,0.25); color: white;' : 'background: #E2E8F0; color: #475569;' }}">
                    {{ $counts['semua'] }}
                </span>
            </a>

            <a href="{{ route('pesanan.index', ['status' => 'menunggu_pembayaran']) }}"
               style="padding: 0.625rem 1rem; border-radius: 8px; font-size: 0.8125rem; font-weight: 700; text-decoration: none; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.2s;
               {{ $status === 'menunggu_pembayaran' ? 'background: var(--navy, #1A1F6E); color: white;' : 'background: transparent; color: #64748B;' }}">
                <span>Menunggu Pembayaran</span>
                <span style="font-size: 0.6875rem; padding: 0.1rem 0.45rem; border-radius: 999px; {{ $status === 'menunggu_pembayaran' ? 'background: rgba(255,255,255,0.25); color: white;' : 'background: #E2E8F0; color: #475569;' }}">
                    {{ $counts['menunggu_pembayaran'] }}
                </span>
            </a>

            <a href="{{ route('pesanan.index', ['status' => 'diproses']) }}"
               style="padding: 0.625rem 1rem; border-radius: 8px; font-size: 0.8125rem; font-weight: 700; text-decoration: none; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.2s;
               {{ $status === 'diproses' ? 'background: var(--navy, #1A1F6E); color: white;' : 'background: transparent; color: #64748B;' }}">
                <span>Diproses / Dikemas</span>
                <span style="font-size: 0.6875rem; padding: 0.1rem 0.45rem; border-radius: 999px; {{ $status === 'diproses' ? 'background: rgba(255,255,255,0.25); color: white;' : 'background: #E2E8F0; color: #475569;' }}">
                    {{ $counts['diproses'] }}
                </span>
            </a>

            <a href="{{ route('pesanan.index', ['status' => 'dikirim']) }}"
               style="padding: 0.625rem 1rem; border-radius: 8px; font-size: 0.8125rem; font-weight: 700; text-decoration: none; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.2s;
               {{ $status === 'dikirim' ? 'background: var(--navy, #1A1F6E); color: white;' : 'background: transparent; color: #64748B;' }}">
                <span>Dalam Pengiriman / Ambil</span>
                <span style="font-size: 0.6875rem; padding: 0.1rem 0.45rem; border-radius: 999px; {{ $status === 'dikirim' ? 'background: rgba(255,255,255,0.25); color: white;' : 'background: #E2E8F0; color: #475569;' }}">
                    {{ $counts['dikirim'] }}
                </span>
            </a>

            <a href="{{ route('pesanan.index', ['status' => 'selesai']) }}"
               style="padding: 0.625rem 1rem; border-radius: 8px; font-size: 0.8125rem; font-weight: 700; text-decoration: none; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.2s;
               {{ $status === 'selesai' ? 'background: var(--navy, #1A1F6E); color: white;' : 'background: transparent; color: #64748B;' }}">
                <span>Selesai</span>
                <span style="font-size: 0.6875rem; padding: 0.1rem 0.45rem; border-radius: 999px; {{ $status === 'selesai' ? 'background: rgba(255,255,255,0.25); color: white;' : 'background: #E2E8F0; color: #475569;' }}">
                    {{ $counts['selesai'] }}
                </span>
            </a>

        </div>

        @if($orders->isEmpty())
        <!-- Empty State -->
        <div style="background: #FFFFFF; border-radius: 16px; border: 1px dashed #CBD5E1; padding: 4.5rem 1.5rem; text-align: center; max-width: 520px; margin: 0 auto; box-shadow: 0 4px 12px rgba(0,0,0,0.02);">
            <div style="width: 72px; height: 72px; border-radius: 50%; background: #EFF6FF; color: var(--navy, #1A1F6E); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
            </div>
            <h2 style="font-size: 1.25rem; font-weight: 800; color: #0F172A; margin: 0 0 0.5rem;">Belum Ada Pesanan</h2>
            <p style="font-size: 0.875rem; color: #64748B; margin: 0 auto 1.75rem; max-width: 380px; line-height: 1.6;">
                Anda belum memiliki pesanan pada kategori status ini. Temukan obat dan kebutuhan kesehatan Anda di Apotek Hafi Farma.
            </p>
            <a href="{{ route('produk.index') }}"
                style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.75rem; background: var(--navy, #1A1F6E); color: #FFFFFF; font-size: 0.875rem; font-weight: 700; border-radius: 10px; text-decoration: none; box-shadow: 0 4px 14px rgba(26,31,110,0.3);">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14"/><polyline points="12 5 19 12 12 19"/></svg>
                <span>Mulai Belanja Produk</span>
            </a>
        </div>
        @else
        <!-- Order Cards List -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            @foreach($orders as $order)
            <div style="background: white; border-radius: 16px; border: 1px solid #E2E8F0; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.02); transition: box-shadow 0.2s;">
                
                <!-- Card Top Info Header -->
                <div style="padding: 1rem 1.5rem; background: #F8FAFC; border-bottom: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                    <div style="display: flex; align-items: center; gap: 0.875rem;">
                        <span style="font-size: 1.25rem;">📦</span>
                        <div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <a href="{{ route('tracking.show', $order->kode_order) }}" style="font-size: 0.9375rem; font-weight: 800; color: var(--navy, #1A1F6E); text-decoration: none;">
                                    {{ $order->kode_order }}
                                </a>
                                <span style="font-size: 0.75rem; color: #94A3B8;">•</span>
                                <span style="font-size: 0.8125rem; color: #64748B;">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                            <div style="font-size: 0.75rem; color: #64748B; margin-top: 0.15rem;">
                                {{ $order->metode_pengiriman_label }} • {{ $order->metode_pembayaran_label }}
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <span style="padding: 0.35rem 0.875rem; border-radius: 999px; font-size: 0.75rem; font-weight: 800;
                            @if($order->status === 'menunggu_pembayaran') background: #FEF3C7; color: #92400E; border: 1px solid #FCD34D;
                            @elseif($order->status === 'verifikasi_apoteker') background: #DBEAFE; color: #1E40AF; border: 1px solid #93C5FD;
                            @elseif($order->status === 'sedang_dikemas') background: #E0E7FF; color: #3730A3; border: 1px solid #C7D2FE;
                            @elseif($order->status === 'sedang_dikirim' || $order->status === 'siap_diambil') background: #CCFBF1; color: #115E59; border: 1px solid #99F6E4;
                            @elseif($order->status === 'selesai') background: #DCFCE7; color: #166534; border: 1px solid #86EFAC;
                            @else background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5;
                            @endif">
                            ● {{ $order->status_label }}
                        </span>
                    </div>
                </div>

                <!-- Items Preview -->
                <div style="padding: 1.25rem 1.5rem;">
                    <div style="display: flex; flex-direction: column; gap: 0.875rem;">
                        @foreach($order->items as $item)
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; font-size: 0.875rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div style="width: 44px; height: 44px; border-radius: 8px; background: #F8FAFC; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    @if($item->produk && $item->produk->gambar)
                                        <img src="{{ asset('storage/' . $item->produk->gambar) }}" alt="{{ $item->nama_produk }}" style="width: 100%; height: 100%; object-fit: contain;">
                                    @else
                                        💊
                                    @endif
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: #0F172A;">{{ $item->nama_produk }}</div>
                                    <div style="font-size: 0.75rem; color: #64748B;">
                                        {{ $item->qty }} pcs &times; Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        @if($item->kemasan) • {{ $item->kemasan }} @endif
                                    </div>
                                </div>
                            </div>
                            <div style="font-weight: 800; color: #0F172A;">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Footer Summary & Actions -->
                <div style="padding: 1rem 1.5rem; background: #F8FAFC; border-top: 1px solid #F1F5F9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <span style="font-size: 0.8125rem; color: #64748B;">Total Tagihan: </span>
                        <span style="font-size: 1.125rem; font-weight: 900; color: #1E40AF;">
                            Rp {{ number_format($order->total_bayar, 0, ',', '.') }}
                        </span>
                    </div>

                    <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                        
                        <!-- Cancel Button if allowed -->
                        @if($order->canBeCancelled())
                        <form method="POST" action="{{ route('pesanan.batalkan', $order->kode_order) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Stok akan dikembalikan.');" style="margin: 0;">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm" style="color: #DC2626; border-color: #FCA5A5; font-weight: 700;">
                                Batalkan
                            </button>
                        </form>
                        @endif

                        @if($order->status_pembayaran === 'menunggu_pembayaran')
                        <a href="{{ route('tracking.show', $order->kode_order) }}" class="btn btn-primary btn-sm" style="background: #059669; border: none; font-weight: 700; box-shadow: 0 2px 8px rgba(5,150,105,0.3);">
                            💳 Bayar Sekarang
                        </a>
                        @endif

                        <a href="{{ route('tracking.show', $order->kode_order) }}" class="btn btn-primary btn-sm" style="font-weight: 700; background: var(--navy, #1A1F6E); display: inline-flex; align-items: center; gap: 0.375rem;">
                            <span>Lacak Pesanan</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14"/><polyline points="12 5 19 12 12 19"/></svg>
                        </a>
                    </div>
                </div>

            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div style="margin-top: 2rem;">
            {{ $orders->links() }}
        </div>
        @endif

    </div>
</section>
@endsection
