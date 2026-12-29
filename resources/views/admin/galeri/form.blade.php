@extends('layouts.admin')

@section('title', isset($galeri) ? 'Edit Galeri' : 'Tambah Galeri')
@section('page-title', isset($galeri) ? 'Edit Foto Galeri' : 'Tambah Foto Galeri Baru')

@section('content')
<div class="card" style="max-width: 800px;">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Form Foto Galeri</h3>
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ isset($galeri) ? route('admin.galeri.update', $galeri->id) : route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($galeri)) @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">Judul / Keterangan Foto <span style="color: #DC2626;">*</span></label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul', $galeri->judul ?? '') }}" required placeholder="Contoh: Layanan Konsultasi Apoteker">
            </div>

            <div class="form-group">
                <label class="form-label">Tanggal <span style="color: #DC2626;">*</span></label>
                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $galeri->tanggal ?? date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">File Gambar Dokumentasi</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #E2E8F0;">
                <button type="submit" class="btn btn-primary btn-md">Simpan Foto</button>
                <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline btn-md">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
