@extends('layouts.app')

@section('title', 'Produk')
@section('description', 'Jelajahi kategori produk kesehatan Apotek Hafi Farma. Pemesanan dan pertanyaan produk melalui WhatsApp.')

@section('content')
<!-- Page Header -->
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 2.5rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <!-- Breadcrumb -->
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #64748B; margin-bottom: 0.75rem;">
            <a href="{{ route('beranda') }}" style="color: #1E40AF;">Beranda</a>
            <span>/</span>
            <span style="color: #0F172A; font-weight: 600;">Produk</span>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="font-size: 2rem; font-weight: 800; color: #0F172A; margin: 0 0 0.375rem; letter-spacing: -0.02em; text-wrap: balance;">
                    Produk Kesehatan
                </h1>
                <p style="font-size: 0.9375rem; color: #64748B; margin: 0;">
                    Menampilkan {{ $produks->total() }} produk — pemesanan melalui WhatsApp
                </p>
            </div>

            <!-- Kirim resep CTA -->
            <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo ' . $apotek['nama'] . ', saya ingin mengirim foto resep dokter.') }}" target="_blank" rel="noopener" class="btn btn-emerald btn-sm">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M9 15h6"/><path d="M12 18v-6"/></svg>
                Kirim Resep via WhatsApp
            </a>
        </div>
    </div>
</section>

<!-- Main Catalog Area -->
<section style="padding: 2.5rem 0 4rem;" x-data="{ mobileFilter: false }">
    <div class="container">
        <div style="display: grid; grid-template-columns: 260px 1fr; gap: 2rem; align-items: start;" id="catalogGrid">

            <!-- Desktop Sidebar Filter -->
            <aside style="background: white; border: 1px solid #E2E8F0; border-radius: 14px; padding: 1.5rem; position: sticky; top: 110px;" id="desktopFilterSidebar">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; border-bottom: 1px solid #F1F5F9; padding-bottom: 0.75rem;">
                    <div style="font-size: 0.9375rem; font-weight: 700; color: #0F172A;">Filter Produk</div>
                    @if(request('kategori') || request('search') || request('status') || request('harga_min') || request('harga_max') || request('sort'))
                    <a href="{{ route('produk.index') }}" style="font-size: 0.75rem; color: #DC2626; font-weight: 600;">Reset Filter</a>
                    @endif
                </div>

                <!-- Search & Price Range inside catalog -->
                <form action="{{ route('produk.index') }}" method="GET" style="margin-bottom: 1.5rem;" role="search">
                    @if(request('kategori')) <input type="hidden" name="kategori" value="{{ request('kategori') }}"> @endif
                    @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif
                    <label for="catalog-search" class="sr-only">Cari produk</label>
                    <div style="position: relative; margin-bottom: 0.75rem;">
                        <input id="catalog-search" type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..."
                               style="width: 100%; padding: 0.5rem 0.75rem 0.5rem 2rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.8125rem; box-sizing: border-box;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2" stroke-linecap="round" aria-hidden="true" style="position: absolute; left: 0.625rem; top: 0.75rem;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </div>

                    <div style="margin-bottom: 0.75rem;">
                        <div style="font-size: 0.75rem; font-weight: 700; color: #475569; margin-bottom: 0.35rem;">Rentang Harga (Rp)</div>
                        <div style="display: flex; gap: 0.4rem; align-items: center;">
                            <input type="number" name="harga_min" value="{{ request('harga_min') }}" placeholder="Min"
                                   style="width: 50%; padding: 0.35rem 0.5rem; border: 1px solid #CBD5E1; border-radius: 6px; font-size: 0.75rem; box-sizing: border-box;">
                            <span style="color:#94A3B8; font-size:0.75rem;">-</span>
                            <input type="number" name="harga_max" value="{{ request('harga_max') }}" placeholder="Maks"
                                   style="width: 50%; padding: 0.35rem 0.5rem; border: 1px solid #CBD5E1; border-radius: 6px; font-size: 0.75rem; box-sizing: border-box;">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm" style="width: 100%; background: #1E3A8A; color: white; font-size: 0.75rem; padding: 0.4rem; border-radius: 6px; justify-content: center;">
                        Terapkan Filter
                    </button>
                </form>

                <!-- Category Filter -->
                <div style="margin-bottom: 1.5rem;">
                    <div style="font-size: 0.8125rem; font-weight: 700; color: #334155; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">
                        Kategori Produk
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.375rem;">
                        <a href="{{ route('produk.index', request()->only('search')) }}"
                           style="display: flex; align-items: center; justify-content: space-between; padding: 0.4rem 0.625rem; border-radius: 6px; font-size: 0.875rem; {{ !request('kategori') ? 'background: #EFF6FF; color: #1E40AF; font-weight: 600;' : 'color: #475569;' }}">
                            <span>Semua Kategori</span>
                        </a>
                        @foreach($kategoris as $kat)
                        <a href="{{ route('produk.index', array_merge(request()->only('search'), ['kategori' => $kat->id])) }}"
                           style="display: flex; align-items: center; justify-content: space-between; padding: 0.4rem 0.625rem; border-radius: 6px; font-size: 0.875rem; {{ request('kategori') == $kat->id ? 'background: #EFF6FF; color: #1E40AF; font-weight: 600;' : 'color: #475569;' }}">
                            <span>{{ $kat->nama_kategori }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Info: obat resep tidak ditampilkan -->
                <div style="padding: 1rem; background: #F8FAFC; border-radius: 10px; border: 1px solid #E2E8F0; font-size: 0.75rem; line-height: 1.6; color: #64748B;">
                    <div style="font-weight: 700; color: #0F172A; margin-bottom: 0.375rem;">Perlu obat dengan resep dokter?</div>
                    <div>Obat dengan resep dokter tidak ditampilkan di katalog. Silakan kirim foto resep via WhatsApp.</div>
                    <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo ' . $apotek['nama'] . ', saya ingin mengirim foto resep dokter.') }}" target="_blank" rel="noopener" style="color: #0D9488; font-weight: 700;">Kirim resep &rarr;</a>
                </div>
            </aside>

            <!-- Product Grid Column -->
            <div>
                <!-- Top Toolbar -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 0.75rem;">
                    <div style="font-size: 0.875rem; color: #64748B;">
                        @if(request('search'))
                            Hasil pencarian untuk "<b>{{ request('search') }}</b>"
                        @elseif(request('kategori'))
                            Kategori: <b>{{ $kategoris->firstWhere('id', request('kategori'))?->nama_kategori }}</b>
                        @else
                            Menampilkan seluruh produk
                        @endif
                    </div>

                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <form action="{{ route('produk.index') }}" method="GET" id="sortForm" style="margin: 0;">
                            @foreach(request()->except('sort', 'page') as $key => $val)
                                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                            @endforeach
                            <select name="sort" onchange="document.getElementById('sortForm').submit()"
                                    style="padding: 0.4rem 0.75rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.8125rem; color: #334155; background: white; cursor: pointer;">
                                <option value="" {{ !request('sort') ? 'selected' : '' }}>Urutkan: Terbaru</option>
                                <option value="harga_asc" {{ request('sort') === 'harga_asc' ? 'selected' : '' }}>Harga: Terendah ke Tertinggi</option>
                                <option value="harga_desc" {{ request('sort') === 'harga_desc' ? 'selected' : '' }}>Harga: Tertinggi ke Terendah</option>
                                <option value="nama_asc" {{ request('sort') === 'nama_asc' ? 'selected' : '' }}>Nama: A - Z</option>
                            </select>
                        </form>

                        <!-- Mobile Filter Trigger -->
                        <button type="button" @click="mobileFilter = true" class="btn btn-outline btn-sm" style="display: none;" id="mobileFilterBtn">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="4" x2="4" y1="21" y2="14"/><line x1="4" x2="4" y1="10" y2="3"/><line x1="12" x2="12" y1="21" y2="12"/><line x1="12" x2="12" y1="8" y2="3"/><line x1="20" x2="20" y1="21" y2="16"/><line x1="20" x2="20" y1="12" y2="3"/><line x1="2" x2="6" y1="14" y2="14"/><line x1="10" x2="14" y1="8" y2="8"/><line x1="18" x2="22" y1="16" y2="16"/></svg>
                            Filter Kategori
                        </button>
                    </div>
                </div>

                <!-- Active Filter Tags -->
                @if(request('search') || request('kategori'))
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
                    @if(request('search'))
                    <span style="display: inline-flex; align-items: center; gap: 0.375rem; background: #EFF6FF; border: 1px solid #BFDBFE; color: #1E40AF; padding: 0.25rem 0.625rem; border-radius: 6px; font-size: 0.75rem; font-weight: 500;">
                        Pencarian: {{ request('search') }}
                        <a href="{{ route('produk.index', request()->except('search')) }}" style="color: #1E40AF; font-weight: 700; margin-left: 0.25rem;" aria-label="Hapus filter pencarian">&times;</a>
                    </span>
                    @endif
                    @if(request('kategori'))
                    <span style="display: inline-flex; align-items: center; gap: 0.375rem; background: #EFF6FF; border: 1px solid #BFDBFE; color: #1E40AF; padding: 0.25rem 0.625rem; border-radius: 6px; font-size: 0.75rem; font-weight: 500;">
                        Kategori: {{ $kategoris->firstWhere('id', request('kategori'))?->nama_kategori }}
                        <a href="{{ route('produk.index', request()->except('kategori')) }}" style="color: #1E40AF; font-weight: 700; margin-left: 0.25rem;" aria-label="Hapus filter kategori">&times;</a>
                    </span>
                    @endif
                </div>
                @endif

                <!-- Product Cards Grid -->
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 1.25rem;">
                    @forelse($produks as $produk)
                    <div class="product-card">
                        <div style="position: absolute; top: 10px; left: 10px; right: 10px; display: flex; justify-content: space-between; align-items: center; z-index: 2;">
                            <span class="badge" style="background: #DCFCE7; color: #166534; font-size: 0.6875rem; font-weight: 700; display: inline-flex; align-items: center; gap: 0.25rem;">
                                <span class="badge-obat-bebas" aria-hidden="true"></span> {{ $produk->kategori ? $produk->kategori->nama_kategori : 'Kesehatan' }}
                            </span>
                            @if($produk->isStokHabis())
                            <span class="badge" style="background: #FEE2E2; color: #DC2626; font-size: 0.6875rem; font-weight: 700;">
                                Stok Habis
                            </span>
                            @else
                            <span class="badge" style="background: white; border: 1px solid #E2E8F0; color: #0D9488; font-size: 0.6875rem; font-weight: 600;">
                                Stok: {{ $produk->stok }}
                            </span>
                            @endif
                        </div>

                        <!-- Image Area -->
                        <a href="{{ route('produk.show', $produk->slug ?: $produk->id) }}" class="product-card-img-wrap" aria-label="{{ $produk->nama_produk }}">
                            @if($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->image_alt ?? $produk->nama_produk }}" width="140" height="140" loading="lazy">
                            @else
                                <span style="color: #0D9488;" aria-hidden="true">
                                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg>
                                </span>
                            @endif
                        </a>

                        <!-- Body -->
                        <div class="product-card-body">
                            <div style="font-size: 0.6875rem; font-weight: 600; color: #64748B; margin-bottom: 0.25rem; text-transform: uppercase;">
                                {{ $produk->kategori ? $produk->kategori->nama_kategori : 'Kesehatan' }}
                            </div>

                            <a href="{{ route('produk.show', $produk->slug ?: $produk->id) }}" style="font-size: 0.875rem; font-weight: 700; color: #0F172A; line-height: 1.35; margin-bottom: 0.5rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 2.7em;">
                                {{ $produk->nama_produk }}
                            </a>

                            <div style="margin-top: auto; padding-top: 0.5rem; display: flex; flex-direction: column; gap: 0.5rem;">
                                @if(!empty($produk->harga))
                                <div style="font-size: 1.0625rem; font-weight: 800; color: #1E40AF;">
                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </div>
                                @endif

                                @if($produk->isStokHabis())
                                <button type="button" disabled class="btn btn-sm" style="width: 100%; justify-content: center; font-size: 0.8125rem; background: #E2E8F0; color: #94A3B8; cursor: not-allowed; border: none;">
                                    Stok Habis
                                </button>
                                @else
                                <form method="POST" action="{{ route('cart.add') }}" style="margin: 0;">
                                    @csrf
                                    <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" class="btn btn-sm" style="width: 100%; justify-content: center; font-size: 0.8125rem; background: var(--navy, #1A1F6E); color: white; border: none; font-weight: 700;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                                        </svg>
                                        + Keranjang
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div style="grid-column: 1 / -1; padding: 4rem 2rem; text-align: center; background: white; border-radius: 14px; border: 1px solid #E2E8F0;">
                        <div style="color: #94A3B8; margin-bottom: 1rem;" aria-hidden="true">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" style="margin: 0 auto;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        </div>
                        <h3 style="font-size: 1.25rem; font-weight: 700; color: #0F172A; margin: 0 0 0.5rem;">Produk Tidak Ditemukan</h3>
                        <p style="font-size: 0.9375rem; color: #64748B; max-width: 420px; margin: 0 auto 1.5rem;">
                            Kami tidak menemukan produk yang sesuai dengan kata kunci atau filter Anda. Tanyakan langsung ketersediaan produk kepada apoteker kami.
                        </p>
                        <div style="display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap;">
                            <a href="{{ route('produk.index') }}" class="btn btn-outline btn-md">Reset Filter</a>
                            <a href="{{ $apotek['wa_link'] }}?text={{ rawurlencode('Halo Apoteker, apakah produk ini tersedia?') }}" target="_blank" rel="noopener" class="btn btn-wa btn-md">Tanya Apoteker via WhatsApp</a>
                        </div>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($produks->hasPages())
                <div style="margin-top: 2.5rem; display: flex; justify-content: center;">
                    {{ $produks->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Mobile Filter Drawer -->
    <div x-show="mobileFilter" class="cart-drawer-overlay" style="display: none;" @click="mobileFilter = false"></div>
    <div x-show="mobileFilter" class="cart-drawer-panel" style="display: none;" role="dialog" aria-label="Filter kategori produk">
        <div style="padding: 1.25rem; border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between;">
            <h3 style="font-size: 1.125rem; font-weight: 700; margin: 0;">Filter Kategori</h3>
            <button type="button" @click="mobileFilter = false" style="background: none; border: none; cursor: pointer; color: #64748B; padding: 0.25rem;" aria-label="Tutup filter">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>
        <div style="padding: 1.5rem; flex: 1; overflow-y: auto;">
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="{{ route('produk.index') }}" @click="mobileFilter = false" class="btn btn-outline btn-sm" style="justify-content: flex-start;">Semua Produk</a>
                @foreach($kategoris as $kat)
                <a href="{{ route('produk.index', ['kategori' => $kat->id]) }}" @click="mobileFilter = false" class="btn btn-outline btn-sm" style="justify-content: flex-start; {{ request('kategori') == $kat->id ? 'background: #EFF6FF; border-color: #1E40AF; color: #1E40AF;' : '' }}">
                    {{ $kat->nama_kategori }}
                </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

<script>
function checkCatalogResponsive() {
    const isDesktop = window.innerWidth >= 1024;
    const grid = document.getElementById('catalogGrid');
    const sidebar = document.getElementById('desktopFilterSidebar');
    const mobileBtn = document.getElementById('mobileFilterBtn');

    if (grid) grid.style.gridTemplateColumns = isDesktop ? '260px 1fr' : '1fr';
    if (sidebar) sidebar.style.display = isDesktop ? 'block' : 'none';
    if (mobileBtn) mobileBtn.style.display = isDesktop ? 'none' : 'inline-flex';
}
checkCatalogResponsive();
window.addEventListener('resize', checkCatalogResponsive);
</script>
@endsection
