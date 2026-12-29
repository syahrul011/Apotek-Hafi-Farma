@extends('layouts.app')

@section('title', 'Checkout Pesanan - Apotek Hafi Farma')
@section('description', 'Selesaikan proses pemesanan obat dan produk kesehatan resmi di Apotek Hafi Farma.')

@section('content')
<!-- Header Page -->
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 2.25rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container" style="max-width: 1040px;">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #64748B; margin-bottom: 0.75rem;">
            <a href="{{ route('beranda') }}" style="color: var(--navy, #1A1F6E); text-decoration: none;">Beranda</a>
            <span>/</span>
            <a href="{{ route('cart.index') }}" style="color: var(--navy, #1A1F6E); text-decoration: none;">Keranjang</a>
            <span>/</span>
            <span style="color: #0F172A; font-weight: 600;">Checkout Pesanan</span>
        </div>
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="font-size: 1.75rem; font-weight: 800; color: #0F172A; margin: 0 0 0.25rem;">Checkout & Konfirmasi Pesanan</h1>
                <p style="font-size: 0.875rem; color: #64748B; margin: 0;">
                    Lengkapi alamat pengiriman dan pilih metode pembayaran resmi Anda.
                </p>
            </div>
            <div style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.4rem 0.875rem; background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 999px; font-size: 0.8125rem; font-weight: 700; color: #065F46;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>Obat Resmi & Tersegel Rapat</span>
            </div>
        </div>
    </div>
</section>

<!-- Main Checkout Section -->
<section style="padding: 3rem 0; background: #F8FAFC;" 
    x-data="{ 
        step: 1, 
        kurir: '{{ old('metode_pengiriman', 'instan') }}', 
        metode: '{{ old('metode_pembayaran', 'qris') }}',
        nama: '{{ old('nama_penerima', $defaultAddress?->nama_penerima ?? $user->name) }}',
        phone: '{{ old('no_wa', $defaultAddress?->no_wa ?? $user->no_wa ?? '') }}',
        alamat: `{{ old('alamat_pengiriman', $defaultAddress?->alamat_lengkap ?? '') }}`,
        catatan: `{{ old('catatan', '') }}`,
        subtotal: {{ (float) $cart->total_harga }},
        get ongkir() {
            return this.kurir === 'instan' ? 15000 : 0;
        },
        get grandTotal() {
            return this.subtotal + this.ongkir;
        },
        formatRupiah(num) {
            return 'Rp ' + Number(num).toLocaleString('id-ID');
        },
        pilihAlamat(namaAlamat, phoneAlamat, textAlamat) {
            this.nama = namaAlamat;
            this.phone = phoneAlamat;
            this.alamat = textAlamat;
        }
    }">

    <div class="container" style="max-width: 1040px;">

        @if($errors->any())
        <div style="background: #FEF2F2; border: 1.5px solid #FCA5A5; border-radius: 12px; padding: 1.25rem; margin-bottom: 2rem;">
            <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9375rem; font-weight: 800; color: #991B1B; margin-bottom: 0.5rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span>Terdapat kesalahan pada isian form:</span>
            </div>
            <ul style="margin: 0; padding-left: 1.25rem; font-size: 0.8125rem; color: #B91C1C; line-height: 1.6;">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- 3-Step Interactive Navigation -->
        <div style="background: white; border-radius: 14px; border: 1px solid #E2E8F0; padding: 1.25rem 1.75rem; margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.02); overflow-x: auto;">
            
            <!-- Step 1 Tab -->
            <div style="display: flex; align-items: center; gap: 0.625rem; cursor: pointer; flex-shrink: 0;" @click="step = 1">
                <div style="width: 32px; height: 32px; border-radius: 50%; font-size: 0.875rem; font-weight: 800; display: flex; align-items: center; justify-content: center; transition: all 0.2s;"
                     :style="step >= 1 ? 'background: var(--navy, #1A1F6E); color: white;' : 'background: #E2E8F0; color: #64748B;'">
                    1
                </div>
                <div>
                    <div style="font-size: 0.875rem; font-weight: 700;" :style="step >= 1 ? 'color: #0F172A;' : 'color: #94A3B8;'">Alamat Tujuan</div>
                    <div style="font-size: 0.6875rem; color: #64748B;">Data & Lokasi</div>
                </div>
            </div>

            <div style="flex: 1; height: 2px; background: #E2E8F0; min-width: 30px;" :style="step >= 2 ? 'background: #1A1F6E;' : 'background: #E2E8F0;'"></div>

            <!-- Step 2 Tab -->
            <div style="display: flex; align-items: center; gap: 0.625rem; cursor: pointer; flex-shrink: 0;" @click="if(nama && phone && (kurir === 'pickup' || alamat)) step = 2">
                <div style="width: 32px; height: 32px; border-radius: 50%; font-size: 0.875rem; font-weight: 800; display: flex; align-items: center; justify-content: center; transition: all 0.2s;"
                     :style="step >= 2 ? 'background: var(--navy, #1A1F6E); color: white;' : 'background: #E2E8F0; color: #64748B;'">
                    2
                </div>
                <div>
                    <div style="font-size: 0.875rem; font-weight: 700;" :style="step >= 2 ? 'color: #0F172A;' : 'color: #94A3B8;'">Metode Kirim</div>
                    <div style="font-size: 0.6875rem; color: #64748B;">Instan / Pickup</div>
                </div>
            </div>

            <div style="flex: 1; height: 2px; background: #E2E8F0; min-width: 30px;" :style="step >= 3 ? 'background: #1A1F6E;' : 'background: #E2E8F0;'"></div>

            <!-- Step 3 Tab -->
            <div style="display: flex; align-items: center; gap: 0.625rem; cursor: pointer; flex-shrink: 0;" @click="if(nama && phone && (kurir === 'pickup' || alamat)) step = 3">
                <div style="width: 32px; height: 32px; border-radius: 50%; font-size: 0.875rem; font-weight: 800; display: flex; align-items: center; justify-content: center; transition: all 0.2s;"
                     :style="step >= 3 ? 'background: var(--navy, #1A1F6E); color: white;' : 'background: #E2E8F0; color: #64748B;'">
                    3
                </div>
                <div>
                    <div style="font-size: 0.875rem; font-weight: 700;" :style="step >= 3 ? 'color: #0F172A;' : 'color: #94A3B8;'">Pembayaran</div>
                    <div style="font-size: 0.6875rem; color: #64748B;">QRIS / VA / COD</div>
                </div>
            </div>

        </div>

        <form method="POST" action="{{ route('checkout.store') }}" id="checkoutForm">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 380px; gap: 2rem; align-items: start;" id="checkoutGrid">
                
                <!-- Left: Form Steps -->
                <div>
                    
                    <!-- STEP 1: Alamat Pengiriman -->
                    <div x-show="step === 1" style="background: white; border-radius: 16px; border: 1px solid #E2E8F0; padding: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 0.875rem; border-bottom: 1px solid #F1F5F9;">
                            <div>
                                <h2 style="font-size: 1.25rem; font-weight: 800; color: #0F172A; margin: 0;">1. Data Pembeli & Alamat Pengiriman</h2>
                                <p style="font-size: 0.8125rem; color: #64748B; margin: 0.25rem 0 0;">Informasi penerima untuk verifikasi resep & pengiriman apotek.</p>
                            </div>
                            <span style="font-size: 0.75rem; font-weight: 700; color: #1E40AF; background: #EFF6FF; padding: 0.25rem 0.625rem; border-radius: 6px;">Langkah 1 dari 3</span>
                        </div>

                        <!-- Saved Address Picker if user has addresses -->
                        @if($addresses->isNotEmpty())
                        <div style="margin-bottom: 1.5rem; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 1rem 1.25rem;">
                            <div style="font-size: 0.8125rem; font-weight: 700; color: #0F172A; margin-bottom: 0.75rem;">
                                Pilih dari Buku Alamat Tersimpan:
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                @foreach($addresses as $addr)
                                <label style="display: flex; align-items: flex-start; gap: 0.75rem; background: white; border: 1.5px solid #E2E8F0; border-radius: 10px; padding: 0.75rem 1rem; cursor: pointer; transition: all 0.2s;"
                                       @click="pilihAlamat('{{ addslashes($addr->nama_penerima) }}', '{{ addslashes($addr->no_wa) }}', `{{ addslashes($addr->alamat_lengkap) }}`)">
                                    <input type="radio" name="_addr_choice" style="margin-top: 3px;" {{ $addr->is_utama ? 'checked' : '' }}>
                                    <div style="font-size: 0.8125rem;">
                                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                                            <span style="font-weight: 800; color: #0F172A;">{{ $addr->label ?? 'Alamat' }}</span>
                                            <span style="font-weight: 600; color: #475569;">• {{ $addr->nama_penerima }} ({{ $addr->no_wa }})</span>
                                            @if($addr->is_utama)
                                            <span style="background: #10B981; color: white; font-size: 0.6875rem; font-weight: 700; padding: 0.1rem 0.4rem; border-radius: 4px;">Utama</span>
                                            @endif
                                        </div>
                                        <div style="color: #64748B; margin-top: 0.25rem; line-height: 1.4;">{{ $addr->alamat_lengkap }}</div>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 1.25rem; margin-bottom: 1.25rem;">
                            <div>
                                <label class="form-label" style="font-size: 0.8125rem; font-weight: 700; color: #334155;">
                                    Nama Lengkap Penerima / Pasien <span style="color: #DC2626;">*</span>
                                </label>
                                <input type="text" name="nama_penerima" x-model="nama" required class="form-control" placeholder="Contoh: Budi Santoso" style="font-size: 0.875rem;">
                            </div>

                            <div>
                                <label class="form-label" style="font-size: 0.8125rem; font-weight: 700; color: #334155;">
                                    Nomor WhatsApp Aktif <span style="color: #DC2626;">*</span>
                                </label>
                                <input type="tel" name="no_wa" x-model="phone" required class="form-control" placeholder="Contoh: 081234567890" style="font-size: 0.875rem;">
                                <span style="font-size: 0.6875rem; color: #64748B;">Digunakan apoteker untuk konfirmasi pesanan obat</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 1.25rem;" x-show="kurir === 'instan'">
                            <label class="form-label" style="font-size: 0.8125rem; font-weight: 700; color: #334155;">
                                Alamat Lengkap Pengiriman <span style="color: #DC2626;">*</span>
                            </label>
                            <textarea name="alamat_pengiriman" x-model="alamat" rows="3" class="form-control" placeholder="Jalan, Nomor Rumah, RT/RW, Kelurahan, Kecamatan, Kota, Patokan..." style="font-size: 0.875rem;"></textarea>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label class="form-label" style="font-size: 0.8125rem; font-weight: 700; color: #334155;">
                                Catatan Tambahan (Opsional)
                            </label>
                            <input type="text" name="catatan" x-model="catatan" class="form-control" placeholder="Contoh: Titipkan di pos satpam, pagar warna hitam, dll." style="font-size: 0.875rem;">
                        </div>

                        @if($addresses->isEmpty())
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #475569; cursor: pointer;">
                                <input type="checkbox" name="simpan_alamat" value="1" checked style="accent-color: #1A1F6E;">
                                <span>Simpan alamat ini ke buku alamat saya untuk pemesanan berikutnya</span>
                            </label>
                        </div>
                        @endif

                        <div style="display: flex; justify-content: flex-end;">
                            <button type="button" @click="if(!nama || !phone) { alert('Silakan lengkapi nama penerima dan nomor WhatsApp terlebih dahulu.'); } else if(kurir === 'instan' && !alamat) { alert('Silakan isi alamat lengkap pengiriman.'); } else { step = 2; }" 
                                class="btn btn-primary btn-md" style="padding: 0.75rem 1.75rem; font-size: 0.875rem; font-weight: 700; border-radius: 8px;">
                                <span>Lanjut ke Pengiriman</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14"/><polyline points="12 5 19 12 12 19"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2: Metode Pengiriman -->
                    <div x-show="step === 2" style="background: white; border-radius: 16px; border: 1px solid #E2E8F0; padding: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.02); display: none;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 0.875rem; border-bottom: 1px solid #F1F5F9;">
                            <div>
                                <h2 style="font-size: 1.25rem; font-weight: 800; color: #0F172A; margin: 0;">2. Pilih Metode Pengiriman Obat</h2>
                                <p style="font-size: 0.8125rem; color: #64748B; margin: 0.25rem 0 0;">Kemasan aman, terlindung cahaya matahari dan bersegel higienis.</p>
                            </div>
                            <span style="font-size: 0.75rem; font-weight: 700; color: #1E40AF; background: #EFF6FF; padding: 0.25rem 0.625rem; border-radius: 6px;">Langkah 2 dari 3</span>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem;">
                            
                            <!-- Opsi 1: Kurir Instan -->
                            <label style="border: 2px solid #E2E8F0; border-radius: 14px; padding: 1.25rem 1.5rem; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.2s;"
                                   :style="kurir === 'instan' ? 'border-color: #1E40AF; background: #EFF6FF;' : 'background: white;'">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <input type="radio" name="metode_pengiriman" value="instan" x-model="kurir" style="accent-color: #1E40AF; width: 18px; height: 18px;">
                                    <div>
                                        <div style="font-size: 0.9375rem; font-weight: 800; color: #0F172A; display: flex; align-items: center; gap: 0.5rem;">
                                            <span>🛵 Kurir Instan Farmasi (1-2 Jam Sampai)</span>
                                            <span style="background: #DBEAFE; color: #1E40AF; font-size: 0.6875rem; font-weight: 700; padding: 0.15rem 0.5rem; border-radius: 4px;">Paling Populer</span>
                                        </div>
                                        <div style="font-size: 0.8125rem; color: #64748B; margin-top: 0.25rem;">
                                            Pengiriman cepat langsung dari apotek ke alamat tujuan dengan kantong kedap tertutup.
                                        </div>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 1rem; font-weight: 800; color: #1E40AF;">Rp 15.000</div>
                                </div>
                            </label>

                            <!-- Opsi 2: Ambil Mandiri -->
                            <label style="border: 2px solid #E2E8F0; border-radius: 14px; padding: 1.25rem 1.5rem; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.2s;"
                                   :style="kurir === 'pickup' ? 'border-color: #0D9488; background: #F0FDFA;' : 'background: white;'">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <input type="radio" name="metode_pengiriman" value="pickup" x-model="kurir" style="accent-color: #0D9488; width: 18px; height: 18px;">
                                    <div>
                                        <div style="font-size: 0.9375rem; font-weight: 800; color: #0F172A; display: flex; align-items: center; gap: 0.5rem;">
                                            <span>🏥 Ambil Mandiri di Apotek Hafi Farma</span>
                                        </div>
                                        <div style="font-size: 0.8125rem; color: #64748B; margin-top: 0.25rem;">
                                            Jl. KH. Agus Salim No. 45. Obat disiapkan apoteker, Anda tinggal ambil tanpa perlu antre kasir.
                                        </div>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 0.9375rem; font-weight: 800; color: #059669;">GRATIS</div>
                                </div>
                            </label>

                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <button type="button" @click="step = 1" class="btn btn-outline btn-md" style="padding: 0.75rem 1.5rem; font-size: 0.875rem;">
                                ← Kembali ke Alamat
                            </button>
                            <button type="button" @click="step = 3" class="btn btn-primary btn-md" style="padding: 0.75rem 1.75rem; font-size: 0.875rem; font-weight: 700; border-radius: 8px;">
                                <span>Lanjut ke Pembayaran</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14"/><polyline points="12 5 19 12 12 19"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 3: Metode Pembayaran -->
                    <div x-show="step === 3" style="background: white; border-radius: 16px; border: 1px solid #E2E8F0; padding: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.02); display: none;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 0.875rem; border-bottom: 1px solid #F1F5F9;">
                            <div>
                                <h2 style="font-size: 1.25rem; font-weight: 800; color: #0F172A; margin: 0;">3. Pilih Metode Pembayaran</h2>
                                <p style="font-size: 0.8125rem; color: #64748B; margin: 0.25rem 0 0;">Pembayaran digital aman dengan konfirmasi otomatis dan cepat.</p>
                            </div>
                            <span style="font-size: 0.75rem; font-weight: 700; color: #1E40AF; background: #EFF6FF; padding: 0.25rem 0.625rem; border-radius: 6px;">Langkah 3 dari 3</span>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem;">
                            
                            <!-- Opsi QRIS -->
                            <label style="border: 2px solid #E2E8F0; border-radius: 14px; padding: 1.25rem 1.5rem; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.2s;"
                                   :style="metode === 'qris' ? 'border-color: #1E40AF; background: #EFF6FF;' : 'background: white;'">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <input type="radio" name="metode_pembayaran" value="qris" x-model="metode" style="accent-color: #1E40AF; width: 18px; height: 18px;">
                                    <div>
                                        <div style="font-size: 0.9375rem; font-weight: 800; color: #0F172A; display: flex; align-items: center; gap: 0.5rem;">
                                            <span>📱 QRIS Instant All Payment</span>
                                            <span style="background: #DCFCE7; color: #166534; font-size: 0.6875rem; font-weight: 700; padding: 0.15rem 0.5rem; border-radius: 4px;">Otomatis Cepat</span>
                                        </div>
                                        <div style="font-size: 0.8125rem; color: #64748B; margin-top: 0.25rem;">
                                            BCA Mobile, Livin Mandiri, GoPay, OVO, ShopeePay, DANA, LinkAja, dll.
                                        </div>
                                    </div>
                                </div>
                                <span style="font-size: 0.8125rem; font-weight: 700; color: #1E40AF;">Scan QR</span>
                            </label>

                            <!-- Opsi Virtual Account -->
                            <label style="border: 2px solid #E2E8F0; border-radius: 14px; padding: 1.25rem 1.5rem; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.2s;"
                                   :style="metode === 'va' ? 'border-color: #1E40AF; background: #EFF6FF;' : 'background: white;'">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <input type="radio" name="metode_pembayaran" value="va" x-model="metode" style="accent-color: #1E40AF; width: 18px; height: 18px;">
                                    <div>
                                        <div style="font-size: 0.9375rem; font-weight: 800; color: #0F172A;">
                                            🏦 Transfer Virtual Account (BCA / Mandiri / BRI)
                                        </div>
                                        <div style="font-size: 0.8125rem; color: #64748B; margin-top: 0.25rem;">
                                            Nomor rekening VA khusus langsung diberikan setelah konfirmasi.
                                        </div>
                                    </div>
                                </div>
                                <span style="font-size: 0.8125rem; font-weight: 700; color: #64748B;">M-Banking / ATM</span>
                            </label>

                            <!-- Opsi Bayar di Tempat (COD / Kasir) -->
                            <label style="border: 2px solid #E2E8F0; border-radius: 14px; padding: 1.25rem 1.5rem; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.2s;"
                                   :style="metode === 'cod' ? 'border-color: #1E40AF; background: #EFF6FF;' : 'background: white;'">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <input type="radio" name="metode_pembayaran" value="cod" x-model="metode" style="accent-color: #1E40AF; width: 18px; height: 18px;">
                                    <div>
                                        <div style="font-size: 0.9375rem; font-weight: 800; color: #0F172A;">
                                            💵 Bayar Tunai di Tempat (COD / Kasir Apotek)
                                        </div>
                                        <div style="font-size: 0.8125rem; color: #64748B; margin-top: 0.25rem;">
                                            Bayar tunai kepada kurir saat obat sampai atau saat ambil di kasir apotek.
                                        </div>
                                    </div>
                                </div>
                                <span style="font-size: 0.8125rem; font-weight: 700; color: #64748B;">Tunai</span>
                            </label>

                        </div>

                        <!-- Pharmacy Safety & Legal Commitment Notice -->
                        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 1.25rem; margin-bottom: 2rem;">
                            <div style="display: flex; gap: 0.75rem; align-items: flex-start;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1E40AF" stroke-width="2.2" style="flex-shrink: 0;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                <div style="font-size: 0.8125rem; color: #334155; line-height: 1.5;">
                                    <b>Jaminan Mutu Pelayanan Farmasi:</b> Seluruh obat diperiksa tanggal kedaluwarsa, dosis, dan nomor registrasi BPOM sebelum diserahkan kepada kurir atau pasien.
                                </div>
                            </div>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
                            <button type="button" @click="step = 2" class="btn btn-outline btn-md" style="padding: 0.75rem 1.5rem; font-size: 0.875rem;">
                                ← Kembali ke Kurir
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg" style="padding: 0.875rem 2rem; font-size: 1rem; font-weight: 800; border-radius: 10px; background: var(--navy, #1A1F6E); box-shadow: 0 4px 15px rgba(26,31,110,0.3);">
                                <span>Konfirmasi & Buat Pesanan Sekarang →</span>
                            </button>
                        </div>
                    </div>

                </div>

                <!-- Right: Sticky Order Summary Sidebar -->
                <div style="background: white; border-radius: 16px; border: 1px solid #E2E8F0; padding: 1.75rem; box-shadow: 0 4px 20px rgba(0,0,0,0.03); position: sticky; top: 100px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; padding-bottom: 0.75rem; border-bottom: 1px solid #F1F5F9;">
                        <h2 style="font-size: 1.125rem; font-weight: 800; color: #0F172A; margin: 0;">Ringkasan Pesanan</h2>
                        <a href="{{ route('cart.index') }}" style="font-size: 0.75rem; font-weight: 700; color: #1E40AF; text-decoration: none;">Ubah Keranjang</a>
                    </div>

                    <!-- List of Cart Items -->
                    <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1.5rem; max-height: 280px; overflow-y: auto; padding-right: 0.25rem;">
                        @foreach($cart->items as $item)
                        <div style="display: flex; gap: 0.875rem; align-items: center;">
                            <div style="width: 48px; height: 48px; border-radius: 8px; background: #FFFFFF; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden; padding: 4px;">
                                @if($item->produk && $item->produk->gambar)
                                    <img src="{{ asset('storage/' . $item->produk->gambar) }}" alt="{{ $item->produk->image_alt ?? $item->produk->nama_produk }}" width="40" height="40" style="width: 100%; height: 100%; object-fit: contain;" loading="lazy">
                                @else
                                    <span style="font-size: 1.25rem;">💊</span>
                                @endif
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div style="font-size: 0.875rem; font-weight: 700; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $item->produk->nama_produk }}
                                </div>
                                <div style="font-size: 0.75rem; color: #64748B;">
                                    {{ $item->qty }} pcs &times; Rp {{ number_format($item->produk->harga, 0, ',', '.') }}
                                </div>
                            </div>
                            <div style="font-size: 0.875rem; font-weight: 800; color: #0F172A;">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Cost Breakdown -->
                    <div style="border-top: 1px solid #F1F5F9; padding-top: 1rem; display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.875rem; margin-bottom: 1.25rem;">
                        <div style="display: flex; justify-content: space-between; color: #64748B;">
                            <span>Subtotal Produk:</span>
                            <span style="font-weight: 700; color: #0F172A;">Rp {{ number_format($cart->total_harga, 0, ',', '.') }}</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; color: #64748B;">
                            <span>Biaya Pengiriman:</span>
                            <span style="font-weight: 700; color: #0F172A;" x-text="formatRupiah(ongkir)"></span>
                        </div>

                        <!-- Kode Promo Kupon -->
                        <div style="margin-top: 0.5rem; padding-top: 0.5rem; border-top: 1px dashed #E2E8F0;">
                            <label style="font-size: 0.75rem; font-weight: 700; color: #334155; margin-bottom: 0.35rem; display: block;">Punya Kode Promo / Kupon?</label>
                            <div style="display: flex; gap: 0.5rem;">
                                <input type="text" name="kode_promo" placeholder="Contoh: DISKON10" style="flex: 1; padding: 0.4rem 0.6rem; border: 1px solid #CBD5E1; border-radius: 6px; font-size: 0.75rem; text-transform: uppercase;">
                            </div>
                            <div style="font-size: 0.6875rem; color: #64748B; margin-top: 0.25rem;">Diskon langsung dipotong otomatis saat pesanan dibuat.</div>
                        </div>
                    </div>

                    <!-- Grand Total -->
                    <div style="border-top: 2px dashed #CBD5E1; padding-top: 1.25rem; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: baseline;">
                        <span style="font-size: 1rem; font-weight: 800; color: #0F172A;">Total Tagihan:</span>
                        <span style="font-size: 1.375rem; font-weight: 900; color: #1E40AF;" x-text="formatRupiah(grandTotal)"></span>
                    </div>

                    <!-- Step-based Dynamic Button inside Sidebar for quick action on Step 1/2 -->
                    <div x-show="step < 3">
                        <button type="button" @click="if(!nama || !phone) { alert('Lengkapi data penerima terlebih dahulu.'); } else if(step === 1 && kurir === 'instan' && !alamat) { alert('Lengkapi alamat pengiriman.'); } else { step = step + 1; }"
                            class="btn btn-primary" style="width: 100%; padding: 0.8rem; font-size: 0.875rem; font-weight: 700; border-radius: 8px; justify-content: center; background: var(--navy, #1A1F6E);">
                            <span x-text="step === 1 ? 'Lanjut ke Pengiriman →' : 'Lanjut ke Pembayaran →'"></span>
                        </button>
                    </div>

                    <div x-show="step === 3" style="display: none;">
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.875rem; font-size: 0.9375rem; font-weight: 800; border-radius: 8px; justify-content: center; background: #059669; box-shadow: 0 4px 14px rgba(5,150,105,0.3);">
                            Konfirmasi & Pesan Obat
                        </button>
                    </div>

                    <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid #F1F5F9; font-size: 0.75rem; color: #64748B; text-align: center; display: flex; align-items: center; justify-content: center; gap: 0.375rem;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        <span>Transaksi Terverifikasi Resmi & Terenkripsi</span>
                    </div>

                </div>

            </div>
        </form>

    </div>
</section>

@push('styles')
<style>
    @media (max-width: 900px) {
        #checkoutGrid {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endpush
@endsection
