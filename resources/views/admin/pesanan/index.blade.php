@extends('layouts.admin')

@section('title', 'Manajemen Pesanan Obat')
@section('page-title', 'Kelola Pesanan Masuk & Pelayanan Apotek')

@section('content')
<!-- Flash Messages -->
@if(session('success'))
<div style="background: #ECFDF5; border: 1.5px solid #A7F3D0; border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; color: #065F46; font-size: 0.875rem; font-weight: 700;">
    {{ session('success') }}
</div>
@endif

<!-- Metric Counters -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.75rem;">
    <div style="background: white; border-radius: 12px; border: 1px solid #E2E8F0; padding: 1.25rem;">
        <div style="font-size: 0.75rem; font-weight: 600; color: #64748B;">Total Seluruh Pesanan</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: #0F172A; margin-top: 0.25rem;">{{ $counts['total'] }}</div>
    </div>
    <div style="background: white; border-radius: 12px; border: 1px solid #E2E8F0; padding: 1.25rem;">
        <div style="font-size: 0.75rem; font-weight: 600; color: #D97706;">Menunggu Pembayaran</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: #D97706; margin-top: 0.25rem;">{{ $counts['menunggu_pembayaran'] }}</div>
    </div>
    <div style="background: white; border-radius: 12px; border: 1px solid #E2E8F0; padding: 1.25rem;">
        <div style="font-size: 0.75rem; font-weight: 600; color: #2563EB;">Verifikasi Apoteker</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: #2563EB; margin-top: 0.25rem;">{{ $counts['verifikasi_apoteker'] }}</div>
    </div>
    <div style="background: white; border-radius: 12px; border: 1px solid #E2E8F0; padding: 1.25rem;">
        <div style="font-size: 0.75rem; font-weight: 600; color: #4F46E5;">Sedang Dikemas</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: #4F46E5; margin-top: 0.25rem;">{{ $counts['sedang_dikemas'] }}</div>
    </div>
    <div style="background: white; border-radius: 12px; border: 1px solid #E2E8F0; padding: 1.25rem;">
        <div style="font-size: 0.75rem; font-weight: 600; color: #059669;">Selesai</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: #059669; margin-top: 0.25rem;">{{ $counts['selesai'] }}</div>
    </div>
</div>

<!-- Main Table Card -->
<div class="card">
    <div class="card-header" style="flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0 0 0.25rem;">Daftar Transaksi Pesanan Pelanggan</h3>
            <div style="font-size: 0.8125rem; color: #64748B;">Pantau pembayaran, siapkan etiket obat, dan kelola status kurir</div>
        </div>

        <form action="{{ route('admin.pesanan.index') }}" method="GET" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode, nama, No WA..." class="form-control" style="font-size: 0.8125rem; min-width: 200px;">
            <select name="status" class="form-control" style="font-size: 0.8125rem; width: auto;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="menunggu_pembayaran" {{ $status === 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Bayar</option>
                <option value="verifikasi_apoteker" {{ $status === 'verifikasi_apoteker' ? 'selected' : '' }}>Verifikasi Apoteker</option>
                <option value="sedang_dikemas" {{ $status === 'sedang_dikemas' ? 'selected' : '' }}>Sedang Dikemas</option>
                <option value="sedang_dikirim" {{ $status === 'sedang_dikirim' ? 'selected' : '' }}>Sedang Dikirim</option>
                <option value="siap_diambil" {{ $status === 'siap_diambil' ? 'selected' : '' }}>Siap Diambil</option>
                <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="dibatalkan" {{ $status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="{{ route('admin.pesanan.export', ['status' => $status]) }}" class="btn btn-sm" style="background: #059669; color: white; display: inline-flex; align-items: center; gap: 0.25rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Export CSV
            </a>
        </form>
    </div>

    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode Order</th>
                        <th>Pelanggan</th>
                        <th>Pengiriman</th>
                        <th>Pembayaran</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $o)
                    <tr>
                        <td>
                            <a href="{{ route('admin.pesanan.show', $o->id) }}" style="font-weight: 800; color: #1E40AF; text-decoration: none;">
                                {{ $o->kode_order }}
                            </a>
                            <div style="font-size: 0.75rem; color: #64748B;">{{ $o->items->count() }} Macam Item</div>
                        </td>
                        <td>
                            <div style="font-weight: 700; color: #0F172A;">{{ $o->nama_penerima }}</div>
                            <div style="font-size: 0.75rem; color: #64748B;">{{ $o->no_wa }}</div>
                        </td>
                        <td>
                            <span style="font-size: 0.8125rem; font-weight: 600; color: #0F172A;">{{ $o->metode_pengiriman_label }}</span>
                        </td>
                        <td>
                            <div style="font-size: 0.8125rem; font-weight: 700; color: #0F172A;">{{ $o->metode_pembayaran_label }}</div>
                            <div>
                                @if($o->status_pembayaran === 'lunas')
                                    <span style="font-size: 0.6875rem; font-weight: 800; color: #059669;">● Lunas</span>
                                @elseif($o->status_pembayaran === 'menunggu_pembayaran')
                                    <span style="font-size: 0.6875rem; font-weight: 800; color: #D97706;">● Belum Bayar</span>
                                @else
                                    <span style="font-size: 0.6875rem; font-weight: 800; color: #DC2626;">● Batal</span>
                                @endif
                            </div>
                        </td>
                        <td style="font-weight: 800; color: #0F172A;">
                            Rp {{ number_format($o->total_bayar, 0, ',', '.') }}
                        </td>
                        <td>
                            <span style="display: inline-block; padding: 0.25rem 0.625rem; border-radius: 999px; font-size: 0.6875rem; font-weight: 800;
                                @if($o->status === 'menunggu_pembayaran') background: #FEF3C7; color: #92400E;
                                @elseif($o->status === 'verifikasi_apoteker') background: #DBEAFE; color: #1E40AF;
                                @elseif($o->status === 'sedang_dikemas') background: #E0E7FF; color: #3730A3;
                                @elseif($o->status === 'sedang_dikirim' || $o->status === 'siap_diambil') background: #CCFBF1; color: #115E59;
                                @elseif($o->status === 'selesai') background: #DCFCE7; color: #166534;
                                @else background: #FEE2E2; color: #991B1B;
                                @endif">
                                {{ $o->status_label }}
                            </span>
                        </td>
                        <td style="font-size: 0.75rem; color: #64748B;">
                            {{ $o->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            <a href="{{ route('admin.pesanan.show', $o->id) }}" class="btn btn-outline btn-sm">
                                Kelola
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 3rem; color: #64748B;">
                            Belum ada pesanan yang sesuai dengan filter ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($orders->hasPages())
    <div style="padding: 1.25rem; border-top: 1px solid #E2E8F0;">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
