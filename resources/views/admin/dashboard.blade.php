@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')

{{-- Page header --}}
<div class="adm-page-header">
    <div>
        <h2 class="adm-page-header-title">Dashboard Utama Apotek</h2>
        <p class="adm-page-header-sub">Selamat datang kembali, {{ session('admin_nama', 'Admin') }}! Berikut ringkasan data hari ini.</p>
    </div>
</div>

{{-- ── STAT CARDS ── --}}
<div class="adm-stats-grid">

    {{-- Total Produk --}}
    <div class="adm-stat-card" style="--stat-accent:#1E3A8A; --stat-bg:#EFF6FF; --stat-color:#1E3A8A;">
        <div class="adm-stat-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/>
            </svg>
        </div>
        <div class="adm-stat-number">{{ $totalProduk }}</div>
        <div class="adm-stat-label">Total Produk</div>
        <div class="adm-stat-note">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
            Obat &amp; Alat Kesehatan
        </div>
    </div>

    {{-- Total Artikel --}}
    <div class="adm-stat-card" style="--stat-accent:#D97706; --stat-bg:#FEF9C3; --stat-color:#A16207;">
        <div class="adm-stat-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
            </svg>
        </div>
        <div class="adm-stat-number">{{ $totalArtikel }}</div>
        <div class="adm-stat-label">Artikel Edukasi</div>
        <div class="adm-stat-note" style="color:#A16207;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Informasi Farmasi
        </div>
    </div>

    {{-- Total FAQ --}}
    <div class="adm-stat-card" style="--stat-accent:#7C3AED; --stat-bg:#EDE9FE; --stat-color:#6D28D9;">
        <div class="adm-stat-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                <line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
        </div>
        <div class="adm-stat-number">{{ $totalFaq }}</div>
        <div class="adm-stat-label">FAQ Terdaftar</div>
        <div class="adm-stat-note" style="color:#6D28D9;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Tanya Jawab Pasien
        </div>
    </div>

    {{-- Promo & Berita --}}
    <div class="adm-stat-card" style="--stat-accent:#0D9488; --stat-bg:#CCFBF1; --stat-color:#0F766E;">
        <div class="adm-stat-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 12 20 22 4 22 4 12"/>
                <rect x="2" y="7" width="20" height="5"/>
                <line x1="12" y1="22" x2="12" y2="7"/>
                <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/>
                <path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>
            </svg>
        </div>
        <div class="adm-stat-number">{{ $totalPromo }}</div>
        <div class="adm-stat-label">Promo &amp; Berita</div>
        <div class="adm-stat-note" style="color:#0F766E;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
            Program Penawaran
        </div>
    </div>

    {{-- Total Pesanan --}}
    <div class="adm-stat-card" style="--stat-accent:#DC2626; --stat-bg:#FEE2E2; --stat-color:#991B1B;">
        <div class="adm-stat-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
            </svg>
        </div>
        <div class="adm-stat-number">{{ $totalOrder }}</div>
        <div class="adm-stat-label">Total Pesanan</div>
        <div class="adm-stat-note" style="color:#991B1B;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ $orderMenunggu }} menunggu pembayaran
        </div>
    </div>

    {{-- Pendapatan Hari Ini --}}
    <div class="adm-stat-card" style="--stat-accent:#059669; --stat-bg:#DCFCE7; --stat-color:#065F46;">
        <div class="adm-stat-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
        </div>
        <div class="adm-stat-number" style="font-size: 1.25rem;">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</div>
        <div class="adm-stat-label">Pendapatan Hari Ini</div>
        <div class="adm-stat-note" style="color:#065F46;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
            Pembayaran lunas
        </div>
    </div>

</div>

{{-- ── QUICK ACTIONS ── --}}
<div class="adm-quick-actions">
    <a href="{{ route('admin.produk.create') }}" class="adm-btn adm-btn-primary adm-btn-sm">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Produk
    </a>
    <a href="{{ route('admin.pesanan.index') }}" class="adm-btn adm-btn-primary adm-btn-sm" style="background:#DC2626;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Kelola Pesanan
        @if($orderBaru > 0)
            <span style="background:rgba(255,255,255,0.3); padding: 0.1rem 0.45rem; border-radius:999px; font-size:0.75rem;">{{ $orderBaru }}</span>
        @endif
    </a>
    <a href="{{ route('admin.artikel.create') }}" class="adm-btn adm-btn-teal adm-btn-sm">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Artikel
    </a>
    <a href="{{ route('admin.jam.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        Ubah Jam Operasional
    </a>
    <a href="{{ route('admin.galeri.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        Kelola Galeri
    </a>
</div>

{{-- ── SALES CHART 7 DAYS ── --}}
<div class="adm-card" style="margin-bottom: 1.5rem;">
    <div class="adm-card-header">
        <h3 class="adm-card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            Grafik Tren Penjualan & Pesanan (7 Hari Terakhir)
        </h3>
    </div>
    <div style="padding: 1.25rem;">
        <canvas id="salesChart" height="85"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('salesChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartDates) !!},
                datasets: [
                    {
                        label: 'Pendapatan (Rp)',
                        data: {!! json_encode($chartRevenue) !!},
                        borderColor: '#059669',
                        backgroundColor: 'rgba(5, 150, 105, 0.1)',
                        fill: true,
                        tension: 0.3,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Jumlah Pesanan',
                        data: {!! json_encode($chartOrders) !!},
                        borderColor: '#1E40AF',
                        backgroundColor: 'rgba(30, 64, 175, 0.1)',
                        fill: false,
                        tension: 0.3,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        ticks: {
                            callback: function(val) { return 'Rp ' + Number(val).toLocaleString('id-ID'); }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    }
});
</script>

{{-- ── RECENT ORDERS TABLE ── --}}
<div class="adm-card" style="margin-bottom: 1.5rem;">
    <div class="adm-card-header">
        <h3 class="adm-card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
            </svg>
            Pesanan Terbaru Masuk
            @if($orderMenunggu > 0)
                <span class="adm-badge" style="background:#FEF3C7; color:#92400E; border:1px solid #FCD34D;">{{ $orderMenunggu }} menunggu bayar</span>
            @endif
            @if($orderBaru > 0)
                <span class="adm-badge" style="background:#DBEAFE; color:#1E40AF; border:1px solid #93C5FD;">{{ $orderBaru }} verifikasi apoteker</span>
            @endif
        </h3>
        <a href="{{ route('admin.pesanan.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">Lihat Semua</a>
    </div>

    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Kode Order</th>
                    <th>Pelanggan</th>
                    <th>Metode</th>
                    <th class="text-right">Total</th>
                    <th>Status</th>
                    <th>Waktu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td style="font-family: monospace; font-weight: 700; color: #1E3A8A;">
                        {{ $order->kode_order }}
                    </td>
                    <td style="font-weight: 600;">
                        {{ $order->user?->name ?? $order->nama_penerima }}
                    </td>
                    <td>
                        <span class="adm-badge adm-badge-blue" style="font-size:0.7rem;">
                            {{ strtoupper($order->metode_pembayaran) }}
                        </span>
                    </td>
                    <td class="text-right" style="font-weight: 700; color: #1E3A8A; white-space: nowrap;">
                        Rp {{ number_format($order->total_bayar, 0, ',', '.') }}
                    </td>
                    <td>
                        @if($order->status === 'menunggu_pembayaran')
                            <span class="adm-badge" style="background:#FEF3C7; color:#92400E; border:1px solid #FCD34D; font-size:0.7rem;">● Menunggu Bayar</span>
                        @elseif($order->status === 'verifikasi_apoteker')
                            <span class="adm-badge adm-badge-blue" style="font-size:0.7rem;">● Verifikasi</span>
                        @elseif($order->status === 'sedang_dikemas')
                            <span class="adm-badge adm-badge-blue" style="font-size:0.7rem;">● Dikemas</span>
                        @elseif($order->status === 'sedang_dikirim')
                            <span class="adm-badge adm-badge-green" style="font-size:0.7rem;">● Dikirim</span>
                        @elseif($order->status === 'selesai')
                            <span class="adm-badge adm-badge-green" style="font-size:0.7rem;">● Selesai</span>
                        @elseif($order->status === 'dibatalkan')
                            <span class="adm-badge adm-badge-red" style="font-size:0.7rem;">● Dibatalkan</span>
                        @else
                            <span class="adm-badge" style="font-size:0.7rem;">{{ $order->status_label }}</span>
                        @endif
                    </td>
                    <td style="color: #64748B; font-size: 0.8125rem; white-space: nowrap;">
                        {{ $order->created_at->diffForHumans() }}
                    </td>
                    <td>
                        <a href="{{ route('admin.pesanan.show', $order->id) }}"
                           class="adm-btn adm-btn-outline adm-btn-xs">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="adm-table-empty">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            Belum ada pesanan masuk.
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ── RECENT PRODUCTS TABLE ── --}}
<div class="adm-card">
    <div class="adm-card-header">
        <h3 class="adm-card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/>
            </svg>
            Produk Terbaru Terdaftar
        </h3>
        <a href="{{ route('admin.produk.create') }}" class="adm-btn adm-btn-primary adm-btn-sm">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Produk
        </a>
    </div>

    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-right">Harga</th>
                    <th>Status Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentProduks as $p)
                <tr>
                    <td style="font-weight: 600; color: #0F172A; max-width: 220px;">
                        {{ $p->nama_produk }}
                    </td>
                    <td>
                        <span class="adm-badge adm-badge-blue">
                            {{ $p->kategori ? $p->kategori->nama_kategori : 'Umum' }}
                        </span>
                    </td>
                    <td class="text-right" style="font-weight: 700; color: #1E3A8A; white-space: nowrap;">
                        Rp {{ number_format($p->harga, 0, ',', '.') }}
                    </td>
                    <td>
                        @if($p->tersedia)
                            <span class="adm-badge adm-badge-green">
                                <svg width="8" height="8" viewBox="0 0 8 8"><circle cx="4" cy="4" r="4" fill="currentColor"/></svg>
                                Tersedia
                            </span>
                        @else
                            <span class="adm-badge adm-badge-red">
                                <svg width="8" height="8" viewBox="0 0 8 8"><circle cx="4" cy="4" r="4" fill="currentColor"/></svg>
                                Habis
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="adm-actions">
                            <a href="{{ route('admin.produk.edit', $p->id) }}"
                               class="adm-btn adm-btn-outline adm-btn-xs">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                Edit
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="adm-table-empty">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            Belum ada produk obat yang terdaftar.
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="adm-pagination">
        <span>Menampilkan {{ count($recentProduks) }} produk terbaru</span>
        <a href="{{ route('admin.produk.index') }}" class="adm-btn adm-btn-ghost adm-btn-xs">
            Lihat semua produk
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
    </div>
</div>

@endsection
