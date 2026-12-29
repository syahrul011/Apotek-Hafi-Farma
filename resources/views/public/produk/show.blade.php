@extends('layouts.app')

@section('title', $produk->nama_produk . ' - ' . ($apotek['nama'] ?? 'Apotek Hafi Farma'))
@section('description', substr(strip_tags($produk->deskripsi), 0, 160))

@section('content')
<!-- Breadcrumbs -->
<section style="background: #FFFFFF; padding: 1rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #64748B; flex-wrap: wrap;">
            <a href="{{ route('beranda') }}" style="color: #1E40AF;">Beranda</a>
            <span>/</span>
            <a href="{{ route('produk.index') }}" style="color: #1E40AF;">Produk</a>
            <span>/</span>
            @if($produk->kategori)
            <a href="{{ route('produk.index', ['kategori' => $produk->kategori->id]) }}" style="color: #1E40AF;">{{ $produk->kategori->nama_kategori }}</a>
            <span>/</span>
            @endif
            <span style="color: #0F172A; font-weight: 600;">{{ $produk->nama_produk }}</span>
        </div>
    </div>
</section>

<!-- Product Detail Overview Section -->
<section style="padding: 3rem 0; background: #F8FAFC;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2.5rem; background: white; border-radius: 16px; border: 1px solid #E2E8F0; padding: 2.5rem; box-shadow: 0 4px 20px -2px rgba(0,0,0,0.04);">

            <!-- Left: Product Image -->
            <div>
                <div style="width: 100%; max-width: 360px; margin: 0 auto; aspect-ratio: 1/1; background: #FFFFFF; border-radius: 14px; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                    <div style="position: absolute; top: 1rem; left: 1rem; z-index: 2;">
                        <span class="badge" style="background: #DCFCE7; color: #166534; font-weight: 700; padding: 0.375rem 0.75rem; font-size: 0.75rem;">
                            <span class="badge-obat-bebas" style="margin-right: 4px;" aria-hidden="true"></span> {{ $produk->kategori ? $produk->kategori->nama_kategori : 'Produk Kesehatan' }}
                        </span>
                    </div>

                    @if($produk->gambar)
                        <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->image_alt ?? $produk->nama_produk }}" width="320" height="320" style="width: 100%; height: 100%; max-height: 320px; object-fit: contain;" loading="lazy">
                    @else
                        <span style="color: #0D9488;" aria-hidden="true">
                            <svg width="96" height="96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg>
                        </span>
                    @endif
                </div>

                <div style="margin-top: 1.5rem; padding: 0.875rem 1rem; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 0.75rem; display: flex; align-items: center; gap: 0.5rem; color: #334155; line-height: 1.6;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink: 0;"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.04C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                    <span>Diperoleh dari distributor (PBF) resmi. Tanyakan ketersediaan stok via WhatsApp.</span>
                </div>
            </div>

            <!-- Right: Product Info -->
            <div style="display: flex; flex-direction: column;">
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                    <span style="font-size: 0.8125rem; font-weight: 600; color: #0D9488; text-transform: uppercase;">
                        {{ $produk->kategori ? $produk->kategori->nama_kategori : 'Kesehatan' }}
                    </span>
                    <span style="color: #CBD5E1;" aria-hidden="true">&bull;</span>
                <!-- Status & Stok -->
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                    @if($produk->isStokHabis())
                    <span style="background: #FEE2E2; color: #DC2626; font-size: 0.8125rem; font-weight: 700; padding: 0.25rem 0.625rem; border-radius: 6px;">
                        Stok Habis
                    </span>
                    @else
                    <span style="background: #DCFCE7; color: #166534; font-size: 0.8125rem; font-weight: 700; padding: 0.25rem 0.625rem; border-radius: 6px;">
                        Stok Tersedia ({{ $produk->stok }} item)
                    </span>
                    @endif

                    @if($produk->kemasan)
                    <span style="font-size: 0.8125rem; color: #64748B;">
                        Kemasan: <b>{{ $produk->kemasan }}</b>
                    </span>
                    @endif
                </div>

                <h1 style="font-size: 1.875rem; font-weight: 800; color: #0F172A; line-height: 1.25; margin: 0 0 1rem; letter-spacing: -0.02em; text-wrap: balance;">
                    {{ $produk->nama_produk }}
                </h1>

                @if(!empty($produk->harga))
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 1.25rem; margin-bottom: 1.5rem;">
                    <div style="font-size: 0.8125rem; color: #64748B; margin-bottom: 0.25rem;">Harga Satuan:</div>
                    <div style="font-size: 2rem; font-weight: 800; color: #1E40AF; line-height: 1;">
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </div>
                </div>
                @endif

                <!-- Short Description -->
                <p style="font-size: 0.9375rem; color: #475569; line-height: 1.7; margin: 0 0 1.5rem;">
                    {{ $produk->deskripsi }}
                </p>

                <div style="margin-top: auto; padding-top: 1.5rem; border-top: 1px solid #F1F5F9;">
                    @if(!$produk->isBolehDijualOnline())
                    <!-- Hard drug / Prescription warning -->
                    <div style="background: #FEF2F2; border: 1.5px solid #FECACA; border-radius: 10px; padding: 1.25rem; margin-bottom: 1.25rem;">
                        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9375rem; font-weight: 800; color: #991B1B; margin-bottom: 0.375rem;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            <span>Obat Keras / Wajib Resep Dokter</span>
                        </div>
                        <p style="font-size: 0.8125rem; color: #7F1D1D; line-height: 1.5; margin: 0 0 1rem;">
                            Sesuai regulasi kefarmasian, obat keras tidak dapat dibeli langsung melalui keranjang belanja. Pembelian hanya dapat dilayani melalui unggah resep dokter yang diverifikasi apoteker.
                        </p>
                        <a href="{{ route('resep.index') }}" class="btn" style="background: #991B1B; color: white; justify-content: center; width: 100%; font-size: 0.875rem;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                            <span>Tebus Resep Dokter di Sini</span>
                        </a>
                    </div>
                    @else
                    <!-- OTC / Allowed Product: Add to Cart Form -->
                    <form method="POST" action="{{ route('cart.add') }}" x-data="{ qty: 1, maxQty: {{ min(10, max(1, $produk->stok)) }} }" style="margin-bottom: 1rem;">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $produk->id }}">

                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.25rem;">
                            <span style="font-size: 0.875rem; font-weight: 700; color: #334155;">Jumlah:</span>
                            
                            <div style="display: flex; align-items: center; border: 1.5px solid #CBD5E1; border-radius: 8px; overflow: hidden; background: white;">
                                <button type="button" @click="if(qty > 1) qty--" style="width: 36px; height: 36px; background: #F8FAFC; border: none; cursor: pointer; font-size: 1.125rem; font-weight: 700; color: #475569;" :disabled="{{ $produk->isStokHabis() ? 'true' : 'false' }}">&minus;</button>
                                <input type="number" name="qty" x-model="qty" min="1" :max="maxQty" readonly
                                    style="width: 48px; height: 36px; text-align: center; border: none; font-size: 0.9375rem; font-weight: 700; color: #0F172A;">
                                <button type="button" @click="if(qty < maxQty) qty++" style="width: 36px; height: 36px; background: #F8FAFC; border: none; cursor: pointer; font-size: 1.125rem; font-weight: 700; color: #475569;" :disabled="{{ $produk->isStokHabis() ? 'true' : 'false' }}">&plus;</button>
                            </div>

                            <span style="font-size: 0.75rem; color: #64748B;">
                                (Maks. {{ min(10, $produk->stok) }} per pesanan)
                            </span>
                        </div>

                        @if($produk->isStokHabis())
                        <button type="button" disabled class="btn btn-lg" style="width: 100%; justify-content: center; background: #E2E8F0; color: #94A3B8; cursor: not-allowed; border: none;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                            <span>Stok Habis</span>
                        </button>
                        @else
                        <button type="submit" class="btn btn-lg" style="width: 100%; justify-content: center; background: var(--navy, #1A1F6E); color: white; border: none; box-shadow: 0 4px 14px rgba(26, 31, 110, 0.3);">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                            <span>Tambah ke Keranjang</span>
                        </button>
                        @endif
                    </form>
                    @endif

                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-top: 1rem; flex-wrap: wrap;">
                        <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo ' . $apotek['nama'] . ', saya ingin bertanya tentang ' . $produk->nama_produk) }}"
                           target="_blank" rel="noopener" style="font-size: 0.8125rem; color: #0D9488; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.375rem;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                            <span>Konsultasi Apoteker via WA (Opsional)</span>
                        </a>
                        <span style="font-size: 0.75rem; color: #94A3B8;">Pemesanan dapat langsung di web</span>
                    </div>

                    <p style="font-size: 0.75rem; color: #64748B; margin: 0.75rem 0 0; line-height: 1.5;">
                        {{ $apotek['disclaimer'] }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Information Tabs Section -->
<section style="padding: 3rem 0; background: #FFFFFF; border-top: 1px solid #E2E8F0;" x-data="{ activeTab: 'deskripsi' }">
    <div class="container">
        <div style="display: flex; gap: 1rem; border-bottom: 2px solid #E2E8F0; margin-bottom: 2rem; overflow-x: auto; white-space: nowrap;" role="tablist">
            <button type="button" role="tab" @click="activeTab = 'deskripsi'"
                    style="padding: 0.75rem 1.25rem; font-size: 0.9375rem; font-weight: 700; background: none; border: none; cursor: pointer; border-bottom: 3px solid transparent; margin-bottom: -2px; transition: all 0.2s;"
                    :style="activeTab === 'deskripsi' ? 'color: #1E40AF; border-color: #1E40AF;' : 'color: #64748B;'">
                Deskripsi
            </button>
            <button type="button" role="tab" @click="activeTab = 'aturan'"
                    style="padding: 0.75rem 1.25rem; font-size: 0.9375rem; font-weight: 700; background: none; border: none; cursor: pointer; border-bottom: 3px solid transparent; margin-bottom: -2px; transition: all 0.2s;"
                    :style="activeTab === 'aturan' ? 'color: #1E40AF; border-color: #1E40AF;' : 'color: #64748B;'">
                Aturan Pakai
            </button>
            <button type="button" role="tab" @click="activeTab = 'peringatan'"
                    style="padding: 0.75rem 1.25rem; font-size: 0.9375rem; font-weight: 700; background: none; border: none; cursor: pointer; border-bottom: 3px solid transparent; margin-bottom: -2px; transition: all 0.2s;"
                    :style="activeTab === 'peringatan' ? 'color: #1E40AF; border-color: #1E40AF;' : 'color: #64748B;'">
                Peringatan
            </button>
            <button type="button" role="tab" @click="activeTab = 'ulasan'"
                    style="padding: 0.75rem 1.25rem; font-size: 0.9375rem; font-weight: 700; background: none; border: none; cursor: pointer; border-bottom: 3px solid transparent; margin-bottom: -2px; transition: all 0.2s;"
                    :style="activeTab === 'ulasan' ? 'color: #1E40AF; border-color: #1E40AF;' : 'color: #64748B;'">
                Ulasan Pembeli ({{ $produk->reviews->count() }})
            </button>
        </div>

        <div x-show="activeTab === 'deskripsi'" style="max-width: 800px; font-size: 0.9375rem; color: #475569; line-height: 1.8;">
            <h3 style="font-size: 1.125rem; font-weight: 700; color: #0F172A; margin-bottom: 0.75rem;">Deskripsi Produk</h3>
            <p>{{ $produk->deskripsi }}</p>
        </div>

        <div x-show="activeTab === 'aturan'" style="display: none; max-width: 800px; font-size: 0.9375rem; color: #475569; line-height: 1.8;">
            <h3 style="font-size: 1.125rem; font-weight: 700; color: #0F172A; margin-bottom: 0.75rem;">Petunjuk Penggunaan</h3>
            <ul style="padding-left: 1.25rem; margin-bottom: 1rem;">
                <li>Gunakan sesuai dosis yang tertera pada kemasan atau anjuran dokter/apoteker.</li>
                <li>Gunakan air putih matang saat menelan tablet/kapsul.</li>
                <li>Bila keluhan belum mereda, konsultasikan kembali dengan apoteker atau dokter Anda.</li>
            </ul>
        </div>

        <div x-show="activeTab === 'peringatan'" style="display: none; max-width: 800px; font-size: 0.9375rem; color: #475569; line-height: 1.8;">
            <h3 style="font-size: 1.125rem; font-weight: 700; color: #991B1B; margin-bottom: 0.75rem;">Perhatian Khusus</h3>
            <div style="background: #FEF2F2; border-left: 4px solid #DC2626; padding: 1rem 1.25rem; border-radius: 6px; margin-bottom: 1rem;">
                Simpan pada suhu sejuk (15&deg;C - 25&deg;C), terlindung dari cahaya matahari langsung dan jauh dari jangkauan anak-anak. Jangan gunakan jika segel kemasan rusak atau telah melewati tanggal kedaluwarsa.
            </div>
        </div>

        <!-- Tab Ulasan & Rating -->
        <div x-show="activeTab === 'ulasan'" style="display: none; max-width: 800px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h3 style="font-size: 1.125rem; font-weight: 700; color: #0F172A; margin: 0 0 0.25rem;">Ulasan & Pengalaman Pelanggan</h3>
                    <div style="font-size: 0.875rem; color: #64748B;">
                        Rata-rata Rating: <b style="color: #D97706; font-size: 1rem;">★ {{ $produk->rata_rata_rating }}</b> dari 5 ({{ $produk->reviews->count() }} ulasan)
                    </div>
                </div>
            </div>

            <!-- Form Tulis Ulasan jika Login -->
            @auth
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem;">
                <h4 style="font-size: 0.9375rem; font-weight: 700; color: #0F172A; margin: 0 0 0.75rem;">Tulis Ulasan Obat</h4>
                <form action="{{ route('produk.review', $produk->id) }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 1rem;">
                        <label style="font-size: 0.8125rem; font-weight: 600; color: #475569; display: block; margin-bottom: 0.35rem;">Beri Rating Bintang:</label>
                        <select name="rating" style="padding: 0.4rem 0.75rem; border: 1px solid #CBD5E1; border-radius: 6px; font-size: 0.875rem; color: #B45309; font-weight: 700;">
                            <option value="5">★★★★★ - Sangat Bagus / Manjur</option>
                            <option value="4">★★★★☆ - Bagus / Sesuai Ekspektasi</option>
                            <option value="3">★★★☆☆ - Cukup</option>
                            <option value="2">★★☆☆☆ - Kurang Memuaskan</option>
                            <option value="1">★☆☆☆☆ - Tidak Puas</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="font-size: 0.8125rem; font-weight: 600; color: #475569; display: block; margin-bottom: 0.35rem;">Pengalaman Anda:</label>
                        <textarea name="komentar" rows="3" class="form-control" placeholder="Ceritakan khasiat, kecepatan pelayanan, atau kondisi kemasan obat..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm" style="background: #1A1F6E; color: white; font-weight: 700;">
                        Kirim Ulasan Saya
                    </button>
                </form>
            </div>
            @else
            <div style="background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 2rem; font-size: 0.875rem; color: #1E40AF;">
                Ingin memberikan ulasan? <a href="{{ route('login') }}" style="font-weight: 700; text-decoration: underline;">Masuk ke akun</a> terlebih dahulu.
            </div>
            @endauth

            <!-- Daftar Ulasan -->
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @forelse($produk->reviews as $rev)
                <div style="padding: 1rem 1.25rem; border: 1px solid #E2E8F0; border-radius: 10px; background: white;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.35rem;">
                        <span style="font-weight: 700; color: #0F172A; font-size: 0.875rem;">{{ $rev->user->name ?? 'Pelanggan Apotek' }}</span>
                        <span style="color: #D97706; font-size: 0.875rem;">{{ str_repeat('★', $rev->rating) }}{{ str_repeat('☆', 5 - $rev->rating) }}</span>
                    </div>
                    <p style="font-size: 0.875rem; color: #475569; margin: 0 0 0.5rem; line-height: 1.5;">{{ $rev->komentar }}</p>
                    <div style="font-size: 0.75rem; color: #94A3B8;">{{ $rev->created_at->diffForHumans() }}</div>
                </div>
                @empty
                <div style="padding: 2rem; text-align: center; color: #94A3B8; border: 1px dashed #CBD5E1; border-radius: 10px;">
                    Belum ada ulasan untuk obat ini. Jadilah yang pertama memberikan ulasan!
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- Related Products Section -->
@if($related->count() > 0)
<section style="padding: 3.5rem 0; background: #F8FAFC; border-top: 1px solid #E2E8F0;">
    <div class="container">
        <h2 style="font-size: 1.5rem; font-weight: 800; color: #0F172A; margin: 0 0 1.75rem; letter-spacing: -0.02em;">
            Produk Terkait
        </h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 1.25rem;">
            @foreach($related as $rel)
            <div class="product-card">
                <a href="{{ route('produk.show', $rel->slug ?: $rel->id) }}" class="product-card-img-wrap" style="padding: 1rem;" aria-label="{{ $rel->nama_produk }}">
                    @if($rel->gambar)
                        <img src="{{ asset('storage/' . $rel->gambar) }}" alt="{{ $rel->image_alt ?? $rel->nama_produk }}" width="150" height="150" loading="lazy">
                    @else
                        <span style="color: #0D9488;" aria-hidden="true">
                            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg>
                        </span>
                    @endif
                </a>
                <div class="product-card-body">
                    <a href="{{ route('produk.show', $rel->id) }}" style="font-size: 0.875rem; font-weight: 700; color: #0F172A; line-height: 1.35; margin-bottom: 0.5rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 2.7em;">
                        {{ $rel->nama_produk }}
                    </a>
                    <div style="margin-top: auto; padding-top: 0.5rem; display: flex; flex-direction: column; gap: 0.5rem;">
                        @if(!empty($rel->harga))
                        <div style="font-size: 1rem; font-weight: 800; color: #1E40AF;">
                            Rp {{ number_format($rel->harga, 0, ',', '.') }}
                        </div>
                        @endif
                        <a href="{{ route('produk.show', $rel->id) }}" class="btn btn-outline btn-sm" style="width: 100%; justify-content: center; font-size: 0.75rem;">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
