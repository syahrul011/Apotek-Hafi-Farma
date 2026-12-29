@extends('layouts.admin')

@section('title', 'Profil Apotek')
@section('page-title', 'Pengaturan Profil Apotek')

@section('content')
<div class="card" style="max-width: 820px;">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Data Profil & Legalitas Lembaga Apotek</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.profil.update', $profil->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Nama Resmi Apotek <span style="color: #DC2626;">*</span></label>
                <input type="text" name="nama_apotek" class="form-control" value="{{ old('nama_apotek', $profil->nama_apotek) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Nama Pemilik Apotek</label>
                <input type="text" name="pemilik_apotek" class="form-control" value="{{ old('pemilik_apotek', $profil->pemilik_apotek) }}" placeholder="Contoh: apt. Haidar">
            </div>

            <div class="form-group">
                <label class="form-label">Tentang / Deskripsi Profil Singkat</label>
                <textarea name="profil" class="form-control" rows="4">{{ old('profil', $profil->profil) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Visi Apotek</label>
                <textarea name="visi" class="form-control" rows="2">{{ old('visi', $profil->visi) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Misi Apotek</label>
                <textarea name="misi" class="form-control" rows="4">{{ old('misi', $profil->misi) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat Fisik Apotek</label>
                <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $profil->alamat) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Tautan Google Maps</label>
                <input type="url" name="link_maps" class="form-control" value="{{ old('link_maps', $profil->link_maps) }}" placeholder="https://maps.google.com/...">
            </div>

            <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #E2E8F0;">
                <button type="submit" class="btn btn-primary btn-md">Simpan Perubahan Profil</button>
            </div>
        </form>
    </div>
</div>
@endsection
