@extends('layouts.admin')

@section('title', isset($legalita) ? 'Edit Legalitas' : 'Tambah Legalitas')
@section('page-title', isset($legalita) ? 'Edit Dokumen Izin' : 'Tambah Dokumen Izin Baru')

@section('content')
<div class="card" style="max-width: 720px;">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Form Dokumen Legalitas</h3>
        <a href="{{ route('admin.legalitas.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ isset($legalita) ? route('admin.legalitas.update', $legalita->id) : route('admin.legalitas.store') }}" method="POST">
            @csrf
            @if(isset($legalita)) @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">Nama Dokumen Izin <span style="color: #DC2626;">*</span></label>
                <input type="text" name="nama_dokumen" class="form-control" value="{{ old('nama_dokumen', $legalita->nama_dokumen ?? '') }}" required placeholder="Contoh: Surat Izin Apotek (SIA)">
            </div>

            <div class="form-group">
                <label class="form-label">Nomor Registrasi / Perizinan</label>
                <input type="text" name="nomor" class="form-control" value="{{ old('nomor', $legalita->nomor ?? '') }}" placeholder="Contoh: 503/0142/SIA/DPMPTSP/2023">
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #E2E8F0;">
                <button type="submit" class="btn btn-primary btn-md">Simpan Dokumen</button>
                <a href="{{ route('admin.legalitas.index') }}" class="btn btn-outline btn-md">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
