@extends('layouts.admin')

@section('title', $kontak ? 'Edit Kontak' : 'Tambah Kontak')
@section('page-title', $kontak ? 'Edit Saluran Kontak' : 'Tambah Saluran Kontak Baru')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">{{ $kontak ? 'Edit Kontak: ' . $kontak->jenis : 'Form Tambah Kontak' }}</h3>
        <a href="{{ route('admin.kontak.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ $kontak ? route('admin.kontak.update', $kontak->id) : route('admin.kontak.store') }}" method="POST">
            @csrf
            @if($kontak)
                @method('PUT')
            @endif

            <div class="form-group" style="margin-bottom: 1.25rem;">
                <label class="form-label">Jenis Saluran <span style="color: #EF4444;">*</span></label>
                <input type="text" name="jenis" class="form-control" list="jenis-list" value="{{ old('jenis', $kontak->jenis ?? '') }}" placeholder="Contoh: WhatsApp, Telepon, Email, Instagram" required>
                <datalist id="jenis-list">
                    <option value="WhatsApp">
                    <option value="Telepon">
                    <option value="Email">
                    <option value="Instagram">
                    <option value="Facebook">
                    <option value="Google Maps">
                </datalist>
                <small style="color: #64748B; font-size: 0.75rem;">Nama platform atau jenis kontak.</small>
            </div>

            <div class="form-group" style="margin-bottom: 1.25rem;">
                <label class="form-label">Nilai / Label Kontak <span style="color: #EF4444;">*</span></label>
                <input type="text" name="nilai" class="form-control" value="{{ old('nilai', $kontak->nilai ?? '') }}" placeholder="Contoh: 0812-3456-7890 / info@hafifarma.com / @apotekhafifarma" required>
                <small style="color: #64748B; font-size: 0.75rem;">Teks yang ditampilkan kepada pengunjung.</small>
            </div>

            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label class="form-label">URL / Tautan Direct (Opsional)</label>
                <input type="url" name="url" class="form-control" value="{{ old('url', $kontak->url ?? '') }}" placeholder="https://wa.me/6281234567890 atau https://instagram.com/...">
                <small style="color: #64748B; font-size: 0.75rem;">Tautan langsung ketika pengunjung mengklik kontak ini.</small>
            </div>

            <div style="display: flex; gap: 0.75rem; padding-top: 1rem; border-top: 1px solid #E2E8F0;">
                <button type="submit" class="btn btn-primary btn-md">{{ $kontak ? 'Simpan Perubahan' : 'Tambah Kontak' }}</button>
                <a href="{{ route('admin.kontak.index') }}" class="btn btn-outline btn-md">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
