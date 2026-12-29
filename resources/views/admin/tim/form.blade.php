@extends('layouts.admin')

@section('title', isset($tim) ? 'Edit Anggota Tim' : 'Tambah Anggota Tim')
@section('page-title', isset($tim) ? 'Edit Data Tenaga Kefarmasian' : 'Tambah Tenaga Kefarmasian Baru')

@section('content')
<div class="card" style="max-width: 720px;">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Form Tenaga Kefarmasian</h3>
        <a href="{{ route('admin.tim.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ isset($tim) ? route('admin.tim.update', $tim->id) : route('admin.tim.store') }}" method="POST">
            @csrf
            @if(isset($tim)) @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">Nama Lengkap & Gelar <span style="color: #DC2626;">*</span></label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $tim->nama ?? '') }}" required placeholder="Contoh: apt. Hafi Setiawan, S.Farm.">
            </div>

            <div class="form-group">
                <label class="form-label">Jabatan di Apotek <span style="color: #DC2626;">*</span></label>
                <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $tim->jabatan ?? '') }}" required placeholder="Contoh: Apoteker Pengelola Apotek (APA)">
            </div>

            <div class="form-group">
                <label class="form-label">Nomor Izin Praktik (SIPA / STRTTK)</label>
                <input type="text" name="no_sipa" class="form-control" value="{{ old('no_sipa', $tim->no_sipa ?? '') }}" placeholder="Contoh: SIPA: 19920815/SIPA_32.73/2023/2041">
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #E2E8F0;">
                <button type="submit" class="btn btn-primary btn-md">Simpan Data Tim</button>
                <a href="{{ route('admin.tim.index') }}" class="btn btn-outline btn-md">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
