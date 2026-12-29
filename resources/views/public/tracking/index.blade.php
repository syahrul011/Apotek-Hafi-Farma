@extends('layouts.app')

@section('title', 'Pelacakan Status Pesanan Obat - Apotek Hafi Farma')
@section('description', 'Lacak status peracikan, pengemasan, dan pengiriman pesanan obat Anda di Apotek Hafi Farma secara real-time.')

@section('content')
<!-- Header Page -->
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 2.25rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container" style="max-width: 860px; text-align: center;">
        <span class="section-badge">Pelacakan Real-Time</span>
        <h1 style="font-size: 1.875rem; font-weight: 800; color: #0F172A; margin: 0.5rem 0 0.25rem;">
            Pelacakan Status Pesanan Obat
        </h1>
        <p style="font-size: 0.875rem; color: #64748B; margin: 0;">
            Pantau proses verifikasi etiket apoteker, peracikan, dan estimasi waktu pengantaran obat.
        </p>
    </div>
</section>

<section style="padding: 3rem 0; background: #F8FAFC;">
    <div class="container" style="max-width: 860px;">

        <!-- Flash messages -->
        @if(session('success'))
        <div style="background: #ECFDF5; border: 1.5px solid #A7F3D0; border-radius: 12px; padding: 1.25rem; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.75rem;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" style="flex-shrink: 0;"><path d="M20 6L9 17l-5-5"/></svg>
            <div style="font-size: 0.875rem; font-weight: 700; color: #065F46;">{{ session('success') }}</div>
        </div>
        @endif

        @if(session('info'))
        <div style="background: #EFF6FF; border: 1.5px solid #BFDBFE; border-radius: 12px; padding: 1.25rem; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.75rem;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2.5" style="flex-shrink: 0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            <div style="font-size: 0.875rem; font-weight: 700; color: #1E40AF;">{{ session('info') }}</div>
        </div>
        @endif

        <!-- Search Bar -->
        <div style="background: white; border-radius: 16px; border: 1px solid #E2E8F0; padding: 1.5rem 1.75rem; margin-bottom: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
            <form action="{{ route('tracking.index') }}" method="GET">
                <label style="display: block; font-size: 0.875rem; font-weight: 700; color: #0F172A; margin-bottom: 0.5rem;">
                    Lacak Pesanan Lain dengan Nomor Transaksi
                </label>
                <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                    <input type="text" name="kode" value="{{ $kodeTracking }}" class="form-control" placeholder="Contoh: HF-884920" style="flex: 1; min-width: 220px; font-weight: 700; font-size: 1rem; text-transform: uppercase;">
                    <button type="submit" class="btn btn-primary btn-md" style="padding: 0.75rem 1.5rem; font-size: 0.875rem; font-weight: 700; background: var(--navy, #1A1F6E);">
                        <span>Cari Pesanan</span>
                    </button>
                </div>
            </form>
        </div>

        @if($notFound)
        <!-- Not Found State -->
        <div style="background: white; border-radius: 16px; border: 1px dashed #CBD5E1; padding: 3.5rem 2rem; text-align: center; margin-bottom: 2rem;">
            <div style="width: 64px; height: 64px; border-radius: 50%; background: #FEF2F2; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </div>
            <h2 style="font-size: 1.25rem; font-weight: 800; color: #0F172A; margin: 0 0 0.5rem;">Pesanan Tidak Ditemukan</h2>
            <p style="font-size: 0.875rem; color: #64748B; max-width: 440px; margin: 0 auto 1.5rem; line-height: 1.5;">
                Nomor pesanan <b>"{{ $kodeTracking }}"</b> tidak terdaftar di sistem. Mohon periksa kembali atau cek riwayat akun Anda.
            </p>
            @auth
            <a href="{{ route('pesanan.index') }}" class="btn btn-primary btn-md" style="font-weight: 700;">
                Lihat Daftar Pesanan Saya
            </a>
            @else
            <a href="https://wa.me/{{ $apotekWa }}?text={{ rawurlencode('Halo Apoteker Hafi Farma, saya ingin menanyakan pesanan dengan kode ' . $kodeTracking) }}" target="_blank" class="btn btn-wa btn-md">
                Bantuan Apoteker via WhatsApp
            </a>
            @endauth
        </div>
        @elseif($order)
        <!-- ORDER FOUND: Detailed Tracking Card -->

        <!-- Top Status Summary Card -->
        <div style="background: white; border-radius: 16px; border: 1px solid #E2E8F0; padding: 1.75rem 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin-bottom: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; padding-bottom: 1.25rem; border-bottom: 1px solid #F1F5F9;">
                <div>
                    <div style="font-size: 0.75rem; font-weight: 600; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em;">Nomor Pesanan</div>
                    <div style="font-size: 1.5rem; font-weight: 900; color: var(--navy, #1A1F6E); letter-spacing: -0.01em;">
                        {{ $order->kode_order }}
                    </div>
                    <div style="font-size: 0.8125rem; color: #64748B; margin-top: 0.15rem;">
                        Waktu Pemesanan: {{ $order->created_at->format('d M Y, H:i') }} WIB
                    </div>
                </div>

                <div style="text-align: right;">
                    <div style="font-size: 0.75rem; color: #64748B; margin-bottom: 0.25rem;">Status Saat Ini:</div>
                    <span style="display: inline-block; padding: 0.45rem 1rem; border-radius: 999px; font-size: 0.875rem; font-weight: 800; 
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

            <!-- PAYMENT ALERT / ACTION BOX IF UNPAID -->
            @if($order->status_pembayaran === 'menunggu_pembayaran' && $order->status !== 'dibatalkan')
            <div style="margin-top: 1.5rem; background: #FFFBEB; border: 1.5px solid #FDE68A; border-radius: 14px; padding: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <div style="font-size: 1rem; font-weight: 800; color: #92400E;">
                            Selesaikan Pembayaran: {{ $order->metode_pembayaran_label }}
                        </div>
                        <div style="font-size: 0.8125rem; color: #78350F; margin-top: 0.25rem;">
                            Total yang harus dibayar: <b style="font-size: 1.125rem; color: #B45309;">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</b>
                        </div>
                    </div>
                    
                    <form method="POST" action="{{ route('tracking.bayar', $order->kode_order) }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="background: #059669; border: none; font-size: 0.875rem; font-weight: 800; padding: 0.65rem 1.25rem; border-radius: 8px; box-shadow: 0 4px 12px rgba(5,150,105,0.3);">
                            ✓ Konfirmasi Pembayaran Saya
                        </button>
                    </form>
                </div>

                @if($order->metode_pembayaran === 'qris')
                <div style="display: flex; gap: 1.5rem; align-items: center; flex-wrap: wrap; background: white; border-radius: 12px; padding: 1.25rem; border: 1px solid #FDE68A;">
                    <!-- QRIS Mock Code Display -->
                    <div style="width: 140px; height: 140px; background: #FFFFFF; border: 2px solid #0F172A; border-radius: 8px; padding: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="100" height="100" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="1.8">
                            <rect x="2" y="2" width="8" height="8" rx="1"/><rect x="4" y="4" width="4" height="4" fill="#0F172A"/>
                            <rect x="14" y="2" width="8" height="8" rx="1"/><rect x="16" y="4" width="4" height="4" fill="#0F172A"/>
                            <rect x="2" y="14" width="8" height="8" rx="1"/><rect x="4" y="16" width="4" height="4" fill="#0F172A"/>
                            <path d="M14 14h3v3h-3z"/><path d="M19 14v5h-2"/><path d="M14 19h5"/>
                        </svg>
                        <div style="font-size: 0.625rem; font-weight: 800; color: #0F172A; margin-top: 2px;">QRIS STANDAR</div>
                    </div>
                    <div style="flex: 1; font-size: 0.8125rem; color: #475569; line-height: 1.6;">
                        <b style="color: #0F172A;">Cara Pembayaran QRIS:</b>
                        <ol style="margin: 0.25rem 0 0; padding-left: 1.25rem;">
                            <li>Buka aplikasi mobile banking (BCA, Mandiri, BRI) atau e-wallet (GoPay, OVO, Dana).</li>
                            <li>Pindai QR code di atas, pastikan nama tujuan adalah <b>Apotek Hafi Farma</b>.</li>
                            <li>Masukkan nominal tepat <b>Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</b> lalu konfirmasi pembayaran.</li>
                        </ol>
                    </div>
                </div>
                @elseif($order->metode_pembayaran === 'va')
                <div style="background: white; border-radius: 12px; padding: 1.25rem; border: 1px solid #FDE68A;">
                    <div style="font-size: 0.8125rem; color: #64748B;">Nomor Rekening Virtual Account:</div>
                    <div style="font-size: 1.375rem; font-weight: 900; color: #1E40AF; letter-spacing: 0.05em; margin: 0.25rem 0;">
                        8274 {{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}{{ str_pad(substr(preg_replace('/[^0-9]/', '', $order->no_wa), -5), 5, '0', STR_PAD_LEFT) }}
                    </div>
                    <div style="font-size: 0.75rem; color: #64748B;">Bank Mandiri / BCA / BRI an. Apotek Hafi Farma Resmi</div>
                    <div style="font-size: 0.75rem; color: #64748B; margin-top: 0.25rem;">Konfirmasi ke apoteker via WhatsApp setelah transfer.</div>
                </div>
                @endif

                {{-- Upload Bukti Pembayaran --}}
                @if($order->bukti_pembayaran)
                <div style="background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 10px; padding: 1rem; margin-top: 1rem;">
                    <div style="font-size: 0.875rem; font-weight: 700; color: #166534; margin-bottom: 0.5rem;">✅ Bukti Pembayaran Sudah Diunggah</div>
                    @php $ext = pathinfo($order->bukti_pembayaran, PATHINFO_EXTENSION); @endphp
                    @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
                        <a href="{{ asset('storage/'.$order->bukti_pembayaran) }}" target="_blank">
                            <img src="{{ asset('storage/'.$order->bukti_pembayaran) }}" alt="Bukti Bayar"
                                 style="max-width: 200px; border-radius: 8px; border: 1px solid #E2E8F0;">
                        </a>
                    @else
                        <a href="{{ asset('storage/'.$order->bukti_pembayaran) }}" target="_blank"
                           style="color: #059669; font-weight: 600;">📄 Lihat File Bukti Pembayaran</a>
                    @endif
                    <div style="font-size: 0.75rem; color: #166534; margin-top: 0.5rem;">Apoteker sedang memverifikasi pembayaran Anda.</div>
                </div>
                @else
                <form method="POST" action="{{ route('tracking.upload_bukti', $order->kode_order) }}" enctype="multipart/form-data" style="margin-top: 1rem;">
                    @csrf
                    <div style="background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 10px; padding: 1rem;">
                        <div style="font-size: 0.875rem; font-weight: 700; color: #166534; margin-bottom: 0.5rem;">📎 Upload Bukti Transfer / Pembayaran</div>
                        @error('bukti_pembayaran')
                            <div style="font-size: 0.8125rem; color: #DC2626; margin-bottom: 0.5rem;">{{ $message }}</div>
                        @enderror
                        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center;">
                            <input type="file" name="bukti_pembayaran" accept="image/*,.pdf"
                                   style="flex: 1; min-width: 200px; font-size: 0.8125rem; border: 1px solid #BBF7D0; border-radius: 8px; padding: 0.5rem; background: white;" required>
                            <button type="submit" class="btn btn-primary"
                                    style="background: #059669; border: none; font-weight: 700; padding: 0.65rem 1.25rem; border-radius: 8px; white-space: nowrap; font-size: 0.875rem; cursor: pointer; color: white;">
                                Kirim Bukti
                            </button>
                        </div>
                        <div style="font-size: 0.75rem; color: #166534; margin-top: 0.5rem;">Format: JPG, PNG, PDF (maks 5MB). Apoteker akan verifikasi dalam 1×24 jam.</div>
                    </div>
                </form>
                @endif
            </div>
            @endif

            <!-- 5-Stage Stepper Timeline -->
            <div style="margin-top: 2.5rem;">
                <h3 style="font-size: 1rem; font-weight: 800; color: #0F172A; margin: 0 0 1.5rem;">Tahapan Proses Pesanan</h3>
                
                <div style="display: flex; flex-direction: column; gap: 1.75rem; position: relative; padding-left: 0.5rem;">
                    
                    @php
                        $stepIdx = $order->status_step_index;
                    @endphp

                    <!-- Stage 1: Dibuat -->
                    <div style="display: flex; gap: 1.25rem; align-items: flex-start;">
                        <div style="width: 34px; height: 34px; border-radius: 50%; background: #10B981; color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.875rem; flex-shrink: 0;">
                            ✓
                        </div>
                        <div>
                            <div style="font-size: 0.9375rem; font-weight: 700; color: #0F172A;">1. Pesanan Berhasil Dibuat</div>
                            <div style="font-size: 0.8125rem; color: #64748B; margin-top: 0.15rem;">
                                {{ $order->created_at->format('d M Y, H:i') }} WIB • Nomor Pesanan: {{ $order->kode_order }}
                            </div>
                        </div>
                    </div>

                    <!-- Stage 2: Pembayaran & Verifikasi Apoteker -->
                    <div style="display: flex; gap: 1.25rem; align-items: flex-start;">
                        <div style="width: 34px; height: 34px; border-radius: 50%; font-size: 0.875rem; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
                            @if($stepIdx >= 2) background: #10B981; color: white;
                            @elseif($stepIdx === 1) background: #1E40AF; color: white; box-shadow: 0 0 0 4px rgba(30,64,175,0.2);
                            @else background: #E2E8F0; color: #64748B;
                            @endif">
                            {{ $stepIdx >= 2 ? '✓' : '2' }}
                        </div>
                        <div>
                            <div style="font-size: 0.9375rem; font-weight: 700; color: {{ $stepIdx >= 2 ? '#0F172A' : ($stepIdx === 1 ? '#1E40AF' : '#94A3B8') }};">
                                2. Verifikasi Resep & Etiket Dosis Apoteker
                            </div>
                            <div style="font-size: 0.8125rem; color: #64748B; margin-top: 0.15rem;">
                                @if($order->isPaid() || $order->metode_pembayaran === 'cod')
                                    Telah diperiksa apoteker berlisensi SIPA sesuai standar kefarmasian.
                                @else
                                    Menunggu penyelesaian pembayaran sebelum peracikan obat.
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Stage 3: Peracikan & Pengemasan -->
                    <div style="display: flex; gap: 1.25rem; align-items: flex-start;">
                        <div style="width: 34px; height: 34px; border-radius: 50%; font-size: 0.875rem; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
                            @if($stepIdx >= 4) background: #10B981; color: white;
                            @elseif($stepIdx === 3) background: #1E40AF; color: white; box-shadow: 0 0 0 4px rgba(30,64,175,0.2);
                            @else background: #E2E8F0; color: #64748B;
                            @endif">
                            {{ $stepIdx >= 4 ? '✓' : '3' }}
                        </div>
                        <div>
                            <div style="font-size: 0.9375rem; font-weight: 700; color: {{ $stepIdx >= 3 ? '#0F172A' : '#94A3B8' }};">
                                3. Obat Diracik & Dikemas Rapat Bersegel
                            </div>
                            <div style="font-size: 0.8125rem; color: #64748B; margin-top: 0.15rem;">
                                Dimasukkan ke dalam wadah kedap suhu dan tertera aturan pakai jelas.
                            </div>
                        </div>
                    </div>

                    <!-- Stage 4: Kurir Pengiriman / Siap Ambil -->
                    <div style="display: flex; gap: 1.25rem; align-items: flex-start;">
                        <div style="width: 34px; height: 34px; border-radius: 50%; font-size: 0.875rem; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
                            @if($stepIdx >= 5) background: #10B981; color: white;
                            @elseif($stepIdx === 4) background: #1E40AF; color: white; box-shadow: 0 0 0 4px rgba(30,64,175,0.2);
                            @else background: #E2E8F0; color: #64748B;
                            @endif">
                            {{ $stepIdx >= 5 ? '✓' : '4' }}
                        </div>
                        <div>
                            <div style="font-size: 0.9375rem; font-weight: 700; color: {{ $stepIdx >= 4 ? '#0F172A' : '#94A3B8' }};">
                                4. {{ $order->metode_pengiriman === 'pickup' ? 'Siap Diambil di Apotek Hafi Farma' : 'Kurir Farmasi Mengantar ke Alamat' }}
                            </div>
                            <div style="font-size: 0.8125rem; color: #64748B; margin-top: 0.15rem;">
                                {{ $order->metode_pengiriman === 'pickup' ? 'Tunjukkan kode pesanan kepada petugas apotek.' : 'Estimasi pengantaran 1-2 jam langsung ke pintu Anda.' }}
                            </div>
                        </div>
                    </div>

                    <!-- Stage 5: Selesai -->
                    <div style="display: flex; gap: 1.25rem; align-items: flex-start;">
                        <div style="width: 34px; height: 34px; border-radius: 50%; font-size: 0.875rem; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
                            @if($stepIdx >= 5) background: #10B981; color: white;
                            @else background: #E2E8F0; color: #64748B;
                            @endif">
                            {{ $stepIdx >= 5 ? '✓' : '5' }}
                        </div>
                        <div>
                            <div style="font-size: 0.9375rem; font-weight: 700; color: {{ $stepIdx >= 5 ? '#059669' : '#94A3B8' }};">
                                5. Pesanan Telah Diterima Pasien
                            </div>
                            <div style="font-size: 0.8125rem; color: #64748B; margin-top: 0.15rem;">
                                Terima kasih telah mempercayakan kebutuhan kesehatan keluarga Anda pada Apotek Hafi Farma.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Order Items & Shipping Details Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            
            <!-- Items Breakdown -->
            <div style="background: white; border-radius: 16px; border: 1px solid #E2E8F0; padding: 1.5rem; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                <h3 style="font-size: 1rem; font-weight: 800; color: #0F172A; margin: 0 0 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #F1F5F9;">
                    Daftar Produk Pesanan ({{ $order->items->count() }} Item)
                </h3>

                <div style="display: flex; flex-direction: column; gap: 0.875rem; margin-bottom: 1.25rem;">
                    @foreach($order->items as $item)
                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.875rem;">
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <div style="width: 40px; height: 40px; border-radius: 8px; background: #F8FAFC; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                💊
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

                <div style="border-top: 1px solid #F1F5F9; padding-top: 0.75rem; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.8125rem;">
                    <div style="display: flex; justify-content: space-between; color: #64748B;">
                        <span>Subtotal Produk:</span>
                        <span style="font-weight: 700; color: #0F172A;">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; color: #64748B;">
                        <span>Ongkos Kirim:</span>
                        <span style="font-weight: 700; color: #0F172A;">Rp {{ number_format($order->ongkir, 0, ',', '.') }}</span>
                    </div>
                    <div style="border-top: 1.5px dashed #E2E8F0; padding-top: 0.75rem; display: flex; justify-content: space-between; align-items: baseline; font-size: 1rem; font-weight: 800;">
                        <span style="color: #0F172A;">Total Pembayaran:</span>
                        <span style="color: #1E40AF; font-size: 1.25rem;">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Delivery & Contact Info -->
            <div style="background: white; border-radius: 16px; border: 1px solid #E2E8F0; padding: 1.5rem; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                <h3 style="font-size: 1rem; font-weight: 800; color: #0F172A; margin: 0 0 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #F1F5F9;">
                    Informasi Pengiriman
                </h3>

                <div style="display: flex; flex-direction: column; gap: 0.875rem; font-size: 0.875rem;">
                    <div>
                        <div style="font-size: 0.75rem; color: #64748B;">Nama Penerima:</div>
                        <div style="font-weight: 700; color: #0F172A;">{{ $order->nama_penerima }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: #64748B;">Nomor WhatsApp:</div>
                        <div style="font-weight: 700; color: #0F172A;">{{ $order->no_wa }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: #64748B;">Metode Pengiriman:</div>
                        <div style="font-weight: 700; color: #1E40AF;">{{ $order->metode_pengiriman_label }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: #64748B;">Alamat Tujuan:</div>
                        <div style="color: #334155; line-height: 1.4;">{{ $order->alamat_pengiriman }}</div>
                    </div>
                    @if($order->catatan)
                    <div>
                        <div style="font-size: 0.75rem; color: #64748B;">Catatan Pembeli:</div>
                        <div style="color: #334155; font-style: italic;">"{{ $order->catatan }}"</div>
                    </div>
                    @endif
                </div>

                <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #F1F5F9;">
                    <a href="https://wa.me/{{ $apotekWa }}?text={{ rawurlencode('Halo Apoteker Hafi Farma, saya ingin menanyakan status pesanan ' . $order->kode_order . ' atas nama ' . $order->nama_penerima) }}" target="_blank"
                       class="btn btn-wa" style="width: 100%; justify-content: center; font-weight: 700; font-size: 0.875rem;">
                        Hubungi Apoteker via WhatsApp
                    </a>
                </div>
            </div>

        </div>

        <!-- Back to Orders or Shop Navigation -->
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            @auth
            <a href="{{ route('pesanan.index') }}" style="display: inline-flex; align-items: center; gap: 0.375rem; font-size: 0.875rem; font-weight: 700; color: var(--navy, #1A1F6E); text-decoration: none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5"/><polyline points="12 19 5 12 12 5"/></svg>
                <span>Lihat Riwayat Semua Pesanan Saya</span>
            </a>
            @else
            <a href="{{ route('produk.index') }}" style="display: inline-flex; align-items: center; gap: 0.375rem; font-size: 0.875rem; font-weight: 700; color: var(--navy, #1A1F6E); text-decoration: none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5"/><polyline points="12 19 5 12 12 5"/></svg>
                <span>Kembali Belanja Produk</span>
            </a>
            @endauth

            <button type="button" onclick="window.print()" class="btn btn-outline btn-sm" style="display: inline-flex; align-items: center; gap: 0.375rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                <span>Cetak Bukti Transaksi</span>
            </button>
        </div>

        @endif

    </div>
</section>
@endsection
