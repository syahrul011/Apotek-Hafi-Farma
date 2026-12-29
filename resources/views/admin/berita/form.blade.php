@extends('layouts.admin')

@section('title', isset($berita) ? 'Edit Berita' : 'Tambah Berita')
@section('page-title', isset($berita) ? 'Edit Berita' : 'Tambah Berita Baru')

@section('content')
<div class="card" style="max-width: 800px;">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Form Berita</h3>
        <a href="{{ route('admin.berita.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ isset($berita) ? route('admin.berita.update', $berita->id) : route('admin.berita.store') }}" method="POST">
            @csrf
            @if(isset($berita)) @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">Judul Berita <span style="color: #DC2626;">*</span></label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul', $berita->judul ?? '') }}" required placeholder="Masukkan judul berita...">
            </div>

            <div class="form-group">
                <label class="form-label">Tanggal <span style="color: #DC2626;">*</span></label>
                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $berita->tanggal ?? date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Isi Berita <span style="color: #DC2626;">*</span></label>
                <textarea name="isi" class="form-control" rows="6" required placeholder="Tuliskan berita atau kegiatan apotek...">{{ old('isi', $berita->isi ?? '') }}</textarea>
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #E2E8F0;">
                <button type="submit" class="btn btn-primary btn-md">Simpan Berita</button>
                <a href="{{ route('admin.berita.index') }}" class="btn btn-outline btn-md">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
