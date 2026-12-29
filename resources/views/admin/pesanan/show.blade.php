@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->kode_order)
@section('page-title', 'Detail & Pengelolaan Status Pesanan ' . $order->kode_order)

@section('content')
<!-- Back button -->
<div style="margin-bottom: 1.5rem;">
    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline btn-sm">
        ← Kembali ke Daftar Pesanan
    </a>
</div>

@if(session('success'))
<div style="background: #ECFDF5; border: 1.5px solid #A7F3D0; border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; color: #065F46; font-size: 0.875rem; font-weight: 700;">
    {{ session('success') }}
</div>
@endif

<div style="display: grid; grid-template-columns: 1fr 340px; gap: 1.5rem; align-items: start;">
    
    <!-- Left Column: Order Items & Customer Details -->
    <div>
        
        <!-- Customer & Order Info Card -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <div class="card-header" style="justify-content: space-between;">
                <div>
                    <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0 0 0.25rem;">
                        Pesanan {{ $order->kode_order }}
                    </h3>
                    <div style="font-size: 0.8125rem; color: #64748B;">
                        Dibuat pada {{ $order->created_at->format('d F Y, H:i') }} WIB
                    </div>
                </div>

                <span style="padding: 0.35rem 0.875rem; border-radius: 999px; font-size: 0.8125rem; font-weight: 800;
                    @if($order->status === 'menunggu_pembayaran') background: #FEF3C7; color: #92400E;
                    @elseif($order->status === 'verifikasi_apoteker') background: #DBEAFE; color: #1E40AF;
                    @elseif($order->status === 'sedang_dikemas') background: #E0E7FF; color: #3730A3;
                    @elseif($order->status === 'sedang_dikirim' || $order->status === 'siap_diambil') background: #CCFBF1; color: #115E59;
                    @elseif($order->status === 'selesai') background: #DCFCE7; color: #166534;
                    @else background: #FEE2E2; color: #991B1B;
                    @endif">
                    ● {{ $order->status_label }}
                </span>
            </div>

            <div class="card-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; font-size: 0.875rem;">
                    <div>
                        <div style="font-size: 0.75rem; color: #64748B;">Nama Penerima / Pasien:</div>
                        <div style="font-weight: 700; color: #0F172A; margin-top: 0.25rem;">{{ $order->nama_penerima }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: #64748B;">Nomor WhatsApp:</div>
                        <div style="font-weight: 700; color: #0F172A; margin-top: 0.25rem;">
                            <a href="https://wa.me/{{ preg_replace('/^0/', '62', $order->no_wa) }}" target="_blank" style="color: #059669; text-decoration: none;">
                                {{ $order->no_wa }} ↗
                            </a>
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: #64748B;">Metode Pengiriman:</div>
                        <div style="font-weight: 700; color: #1E40AF; margin-top: 0.25rem;">{{ $order->metode_pengiriman_label }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: #64748B;">Metode Pembayaran:</div>
                        <div style="font-weight: 700; color: #0F172A; margin-top: 0.25rem;">{{ $order->metode_pembayaran_label }}</div>
                    </div>
                </div>

                <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid #F1F5F9; font-size: 0.875rem;">
                    <div style="font-size: 0.75rem; color: #64748B;">Alamat Lengkap Pengiriman:</div>
                    <div style="color: #334155; margin-top: 0.25rem; line-height: 1.5;">{{ $order->alamat_pengiriman }}</div>
                </div>

                @if($order->catatan)
                <div style="margin-top: 0.75rem; font-size: 0.875rem;">
                    <div style="font-size: 0.75rem; color: #64748B;">Catatan Tambahan Pasien:</div>
                    <div style="color: #475569; font-style: italic; margin-top: 0.25rem;">"{{ $order->catatan }}"</div>
                </div>
                @endif
            </div>
        </div>

        <!-- Order Items Card -->
        <div class="card">
            <div class="card-header">
                <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">
                    Rincian Item Obat ({{ $order->items->count() }} Macam)
                </h3>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk Obat</th>
                                <th>Harga Satuan</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: #0F172A;">{{ $item->nama_produk }}</div>
                                    @if($item->kemasan)
                                    <div style="font-size: 0.75rem; color: #64748B;">Kemasan: {{ $item->kemasan }}</div>
                                    @endif
                                </td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td><b>{{ $item->qty }} pcs</b></td>
                                <td style="font-weight: 800; color: #0F172A;">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" style="text-align: right;">Subtotal Produk:</th>
                                <th>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</th>
                            </tr>
                            <tr>
                                <th colspan="3" style="text-align: right;">Biaya Pengiriman:</th>
                                <th>Rp {{ number_format($order->ongkir, 0, ',', '.') }}</th>
                            </tr>
                            <tr style="background: #F8FAFC;">
                                <th colspan="3" style="text-align: right; font-size: 1rem;">Total Pembayaran:</th>
                                <th style="font-size: 1.125rem; color: #1E40AF;">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Right Column: Status Update Form -->
    <div>
        <div class="card" style="position: sticky; top: 90px;">
            <div class="card-header">
                <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Perbarui Status Pesanan</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.pesanan.status', $order->id) }}">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom: 1.25rem;">
                        <label class="form-label">Status Pemrosesan Obat</label>
                        <select name="status" class="form-control" style="font-weight: 600;">
                            <option value="menunggu_pembayaran" {{ $order->status === 'menunggu_pembayaran' ? 'selected' : '' }}>1. Menunggu Pembayaran</option>
                            <option value="verifikasi_apoteker" {{ $order->status === 'verifikasi_apoteker' ? 'selected' : '' }}>2. Verifikasi Resep / Apoteker</option>
                            <option value="sedang_dikemas" {{ $order->status === 'sedang_dikemas' ? 'selected' : '' }}>3. Sedang Diracik & Dikemas</option>
                            <option value="sedang_dikirim" {{ $order->status === 'sedang_dikirim' ? 'selected' : '' }}>4. Dalam Pengantaran Kurir</option>
                            <option value="siap_diambil" {{ $order->status === 'siap_diambil' ? 'selected' : '' }}>4. Siap Diambil di Apotek</option>
                            <option value="selesai" {{ $order->status === 'selesai' ? 'selected' : '' }}>5. Selesai (Diterima Pasien)</option>
                            <option value="dibatalkan" {{ $order->status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 1.25rem;">
                        <label class="form-label">Status Pembayaran</label>
                        <select name="status_pembayaran" class="form-control" style="font-weight: 600;">
                            <option value="menunggu_pembayaran" {{ $order->status_pembayaran === 'menunggu_pembayaran' ? 'selected' : '' }}>Belum Lunas / Menunggu</option>
                            <option value="lunas" {{ $order->status_pembayaran === 'lunas' ? 'selected' : '' }}>Lunas (Terverifikasi)</option>
                            <option value="dibatalkan" {{ $order->status_pembayaran === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label class="form-label">Catatan Apoteker (Etiket / Pesan)</label>
                        <textarea name="catatan_apoteker" class="form-control" rows="3" placeholder="Misal: Sudah diverifikasi apt. Hafi, diminum sesudah makan">{{ $order->catatan_apoteker }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; font-weight: 700;">
                        Simpan Perubahan
                    </button>
                </form>

                <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid #F1F5F9; display: flex; flex-direction: column; gap: 0.5rem;">
                    <a href="{{ route('tracking.show', $order->kode_order) }}" target="_blank" class="btn btn-outline btn-sm" style="justify-content: center;">
                        Lihat Halaman Pelacakan Publik ↗
                    </a>
                    <button type="button" onclick="window.print()" class="btn btn-outline btn-sm" style="justify-content: center;">
                        Cetak Nota Pengiriman
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
