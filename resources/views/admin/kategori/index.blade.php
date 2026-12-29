@extends('layouts.admin')

@section('title', 'Manajemen Kategori Produk')
@section('page-title', 'Kategori Produk')

@section('content')

<div class="adm-page-header">
    <div>
        <h2 class="adm-page-header-title">Manajemen Kategori Produk</h2>
        <p class="adm-page-header-sub">Kelola kategori obat dan produk kesehatan yang tersedia di apotek.</p>
    </div>
</div>

@if(session('success'))
<div class="adm-alert adm-alert-success" style="margin-bottom: 1.5rem;">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="adm-alert adm-alert-danger" style="margin-bottom: 1.5rem;">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    {{ session('error') }}
</div>
@endif

<div style="display: grid; grid-template-columns: 360px 1fr; gap: 1.5rem; align-items: start;">

    {{-- Form Tambah Kategori --}}
    <div class="adm-card">
        <div class="adm-card-header">
            <h3 class="adm-card-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Kategori Baru
            </h3>
        </div>
        <div style="padding: 1.25rem;">
            <form method="POST" action="{{ route('admin.kategori.store') }}">
                @csrf
                <div style="margin-bottom: 1rem;">
                    <label class="adm-label" for="nama_kategori">Nama Kategori <span style="color:#DC2626">*</span></label>
                    <input type="text" id="nama_kategori" name="nama_kategori"
                           class="adm-input {{ $errors->has('nama_kategori') ? 'is-invalid' : '' }}"
                           value="{{ old('nama_kategori') }}"
                           placeholder="cth: Obat Bebas, Vitamin, Alkes"
                           required>
                    @error('nama_kategori')
                        <div class="adm-invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div style="font-size: 0.75rem; color: #64748B; margin-top: 0.4rem;">
                        Kategori "Obat Keras" / "Resep" tidak bisa dibeli online secara langsung.
                    </div>
                </div>
                <button type="submit" class="adm-btn adm-btn-primary" style="width: 100%; justify-content: center;">
                    Tambah Kategori
                </button>
            </form>
        </div>
    </div>

    {{-- Daftar Kategori --}}
    <div class="adm-card">
        <div class="adm-card-header">
            <h3 class="adm-card-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 12h16M4 18h7"/></svg>
                Daftar Kategori ({{ $kategoris->count() }})
            </h3>
        </div>
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th class="text-center">Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategoris as $kategori)
                    <tr>
                        <td>
                            <span style="font-weight: 600; color: #0F172A;">{{ $kategori->nama_kategori }}</span>
                            @if(str_contains(strtolower($kategori->nama_kategori), 'keras') || str_contains(strtolower($kategori->nama_kategori), 'resep'))
                                <span class="adm-badge adm-badge-red" style="margin-left: 0.5rem; font-size: 0.6875rem;">Resep Only</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="adm-badge adm-badge-blue">{{ $kategori->produks_count }} produk</span>
                        </td>
                        <td>
                            <div class="adm-actions">
                                {{-- Edit Inline --}}
                                <button type="button"
                                        onclick="toggleEdit({{ $kategori->id }})"
                                        class="adm-btn adm-btn-outline adm-btn-xs">
                                    Edit
                                </button>
                                {{-- Delete --}}
                                <form method="POST" action="{{ route('admin.kategori.destroy', $kategori) }}"
                                      onsubmit="return confirm('Hapus kategori \'{{ $kategori->nama_kategori }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-xs"
                                            {{ $kategori->produks_count > 0 ? 'disabled title=Masih ada produk' : '' }}>
                                        Hapus
                                    </button>
                                </form>
                            </div>

                            {{-- Inline Edit Form (hidden by default) --}}
                            <div id="edit-form-{{ $kategori->id }}" style="display: none; margin-top: 0.75rem;">
                                <form method="POST" action="{{ route('admin.kategori.update', $kategori) }}"
                                      style="display: flex; gap: 0.5rem; align-items: center;">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="nama_kategori"
                                           value="{{ $kategori->nama_kategori }}"
                                           class="adm-input" style="flex: 1; padding: 0.4rem 0.75rem; font-size: 0.875rem;"
                                           required>
                                    <button type="submit" class="adm-btn adm-btn-primary adm-btn-xs">Simpan</button>
                                    <button type="button" onclick="toggleEdit({{ $kategori->id }})"
                                            class="adm-btn adm-btn-outline adm-btn-xs">Batal</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3">
                            <div class="adm-table-empty">
                                Belum ada kategori produk. Tambahkan kategori pertama Anda.
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
function toggleEdit(id) {
    const form = document.getElementById('edit-form-' + id);
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}
</script>

@endsection

