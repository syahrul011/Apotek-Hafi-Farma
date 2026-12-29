@extends('layouts.admin')

@section('title', isset($produk) ? 'Edit Produk Obat' : 'Tambah Produk Obat')
@section('page-title', isset($produk) ? 'Edit Produk Obat' : 'Tambah Produk Obat Baru')

@section('content')
<div class="card" style="max-width: 800px;">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">
            {{ isset($produk) ? 'Form Edit Produk Obat #' . $produk->id : 'Form Tambah Produk Obat' }}
        </h3>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-outline btn-sm">← Kembali ke Daftar</a>
    </div>
    <div class="card-body">
        <form action="{{ isset($produk) ? route('admin.produk.update', $produk->id) : route('admin.produk.store') }}" 
              method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($produk))
                @method('PUT')
            @endif

            <div class="form-group">
                <label class="form-label">Nama Produk Obat <span style="color: #DC2626;">*</span></label>
                <input type="text" name="nama_produk" class="form-control" 
                       value="{{ old('nama_produk', $produk->nama_produk ?? '') }}" required placeholder="Contoh: Paracetamol 500 mg Strip 10 Kaplet">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                <div class="form-group">
                    <label class="form-label">Kategori Produk <span style="color: #DC2626;">*</span></label>
                    <select name="kategori_produk_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ old('kategori_produk_id', $produk->kategori_produk_id ?? '') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Harga Official (Rp) <span style="color: #DC2626;">*</span></label>
                    <input type="number" step="0.01" name="harga" class="form-control" 
                           value="{{ old('harga', $produk->harga ?? '') }}" required placeholder="Contoh: 6500">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi, Dosis & Indikasi Obat <span style="color: #DC2626;">*</span></label>
                <textarea name="deskripsi" class="form-control" rows="5" required placeholder="Tuliskan indikasi umum, dosis, dan petunjuk pemakaian obat...">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Status Ketersediaan Stok</label>
                <select name="tersedia" class="form-control">
                    <option value="1" {{ old('tersedia', $produk->tersedia ?? 1) == 1 ? 'selected' : '' }}>Tersedia (Ready Stock)</option>
                    <option value="0" {{ old('tersedia', $produk->tersedia ?? 1) == 0 ? 'selected' : '' }}>Stok Habis / Kosong</option>
                </select>
            </div>

            <div class="form-group" style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 1.25rem; border-radius: 10px;">
                <label class="form-label" style="font-weight: 700; color: #0F172A; display: block; margin-bottom: 0.5rem;">
                    Foto Produk Obat (Packshot Asli)
                </label>
                <div style="font-size: 0.8125rem; color: #64748B; margin-bottom: 0.875rem;">
                    Format didukung: <b>JPG, JPEG, PNG, WEBP</b>. Ukuran maksimal: <b>2 MB</b>. Gambar otomatis di-resize (maks. 800px) & dikonversi ke WebP ramah web (&lt; 150 KB).
                </div>

                <!-- Preview Area -->
                <div style="display: flex; gap: 1.25rem; align-items: flex-start; flex-wrap: wrap;">
                    <div id="previewContainer" style="width: 140px; height: 140px; border-radius: 10px; background: #FFFFFF; border: 2px dashed #CBD5E1; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; flex-shrink: 0;">
                        @if(isset($produk) && $produk->gambar)
                            <img id="imagePreview" src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->image_alt ?? $produk->nama_produk }}" style="width: 100%; height: 100%; object-fit: contain; padding: 6px;">
                        @else
                            <div id="placeholderText" style="text-align: center; color: #94A3B8; font-size: 0.75rem; padding: 0.5rem;">
                                <div style="font-size: 2rem; margin-bottom: 0.25rem;">💊</div>
                                Belum ada foto
                            </div>
                            <img id="imagePreview" src="" alt="Pratinjau Foto" style="display: none; width: 100%; height: 100%; object-fit: contain; padding: 6px;">
                        @endif
                    </div>

                    <div style="flex: 1; min-width: 240px;">
                        <input type="file" id="gambarInput" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <div id="fileError" style="display: none; color: #DC2626; font-size: 0.8125rem; font-weight: 600; margin-top: 0.375rem;"></div>

                        @if(isset($produk) && $produk->gambar)
                        <div style="margin-top: 0.875rem; padding: 0.625rem 0.875rem; background: #FEF2F2; border: 1px solid #FECACA; border-radius: 8px;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; margin: 0; font-size: 0.8125rem; font-weight: 600; color: #991B1B;">
                                <input type="checkbox" name="hapus_gambar" value="1" id="hapusGambarCheckbox" style="accent-color: #DC2626;">
                                Hapus foto produk saat ini (gunakan placeholder obat)
                            </label>
                            <div style="margin-top: 0.25rem; font-size: 0.75rem; color: #64748B;">
                                File tersimpan: <code>{{ $produk->gambar }}</code>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                    <div>
                        <label class="form-label" style="font-size: 0.8125rem;">Alt Text Gambar (SEO & Aksesibilitas)</label>
                        <input type="text" name="image_alt" class="form-control" style="font-size: 0.8125rem;"
                               value="{{ old('image_alt', $produk->image_alt ?? '') }}" placeholder="Contoh: Panadol Extra 10 Kaplet Kemasan Merah">
                    </div>
                    <div>
                        <label class="form-label" style="font-size: 0.8125rem;">URL Sumber Foto Asli (Opsional)</label>
                        <input type="text" name="image_source_url" class="form-control" style="font-size: 0.8125rem;"
                               value="{{ old('image_source_url', $produk->image_source_url ?? '') }}" placeholder="https://k24klik.com/p/...">
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #E2E8F0;">
                <button type="submit" class="btn btn-primary btn-md" id="submitBtn">
                    {{ isset($produk) ? 'Simpan Perubahan' : 'Tambah Produk' }}
                </button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline btn-md">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('gambarInput');
    const preview = document.getElementById('imagePreview');
    const placeholder = document.getElementById('placeholderText');
    const errorDiv = document.getElementById('fileError');
    const submitBtn = document.getElementById('submitBtn');
    const hapusCheckbox = document.getElementById('hapusGambarCheckbox');

    if (fileInput) {
        fileInput.addEventListener('change', function () {
            errorDiv.style.display = 'none';
            errorDiv.textContent = '';
            submitBtn.disabled = false;

            const file = this.files[0];
            if (!file) return;

            // Validate file size (2 MB max = 2097152 bytes)
            if (file.size > 2 * 1024 * 1024) {
                errorDiv.textContent = 'Ukuran file melebihi batas maksimal 2 MB (' + (file.size / 1024 / 1024).toFixed(2) + ' MB). Pilih gambar lain.';
                errorDiv.style.display = 'block';
                this.value = '';
                submitBtn.disabled = true;
                return;
            }

            // Validate format
            const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
            if (!validTypes.includes(file.type)) {
                errorDiv.textContent = 'Format tidak didukung (' + (file.type || 'unknown') + '). Hanya boleh JPG, PNG, atau WEBP.';
                errorDiv.style.display = 'block';
                this.value = '';
                submitBtn.disabled = true;
                return;
            }

            // Live preview
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                if (placeholder) placeholder.style.display = 'none';
                if (hapusCheckbox) hapusCheckbox.checked = false;
            };
            reader.readAsDataURL(file);
        });
    }

    if (hapusCheckbox) {
        hapusCheckbox.addEventListener('change', function () {
            if (this.checked) {
                if (preview) preview.style.opacity = '0.3';
                if (fileInput) fileInput.value = '';
            } else {
                if (preview) preview.style.opacity = '1.0';
            }
        });
    }
});
</script>
@endsection
