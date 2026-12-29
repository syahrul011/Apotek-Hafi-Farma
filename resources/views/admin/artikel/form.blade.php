@extends('layouts.admin')

@section('title', isset($artikel) ? 'Edit Artikel' : 'Tambah Artikel')
@section('page-title', isset($artikel) ? 'Edit Artikel Edukasi' : 'Tambah Artikel Edukasi Baru')

@section('content')
<div class="card" style="max-width: 800px;">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">
            {{ isset($artikel) ? 'Form Edit Artikel #' . $artikel->id : 'Form Tambah Artikel Baru' }}
        </h3>
        <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ isset($artikel) ? route('admin.artikel.update', $artikel->id) : route('admin.artikel.store') }}" method="POST">
            @csrf
            @if(isset($artikel)) @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">Judul Artikel <span style="color: #DC2626;">*</span></label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul', $artikel->judul ?? '') }}" required placeholder="Ketik judul artikel kesehatan...">
            </div>

            <div class="form-group">
                <label class="form-label">Tanggal Terbit <span style="color: #DC2626;">*</span></label>
                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $artikel->tanggal ?? date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Isi Artikel <span style="color: #DC2626;">*</span></label>
                <textarea name="isi" class="form-control" rows="8" required placeholder="Tuliskan materi edukasi obat & kesehatan secara komprehensif...">{{ old('isi', $artikel->isi ?? '') }}</textarea>
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #E2E8F0;">
                <button type="submit" class="btn btn-primary btn-md">Simpan Artikel</button>
                <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline btn-md">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
