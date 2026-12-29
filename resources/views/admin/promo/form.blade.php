@extends('layouts.admin')

@section('title', isset($promo) ? 'Edit Promo' : 'Tambah Promo')
@section('page-title', isset($promo) ? 'Edit Promo' : 'Tambah Promo Baru')

@section('content')
<div class="card" style="max-width: 800px;">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Form Promo</h3>
        <a href="{{ route('admin.promo.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ isset($promo) ? route('admin.promo.update', $promo->id) : route('admin.promo.store') }}" method="POST">
            @csrf
            @if(isset($promo)) @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">Judul Promo <span style="color: #DC2626;">*</span></label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul', $promo->judul ?? '') }}" required placeholder="Contoh: Diskon Vitamin 15%">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                <div class="form-group">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tgl_mulai" class="form-control" value="{{ old('tgl_mulai', $promo->tgl_mulai ?? '') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tgl_selesai" class="form-control" value="{{ old('tgl_selesai', $promo->tgl_selesai ?? '') }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Promo <span style="color: #DC2626;">*</span></label>
                <textarea name="deskripsi" class="form-control" rows="4" required placeholder="Tuliskan syarat & ketentuan promo...">{{ old('deskripsi', $promo->deskripsi ?? '') }}</textarea>
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #E2E8F0;">
                <button type="submit" class="btn btn-primary btn-md">Simpan Promo</button>
                <a href="{{ route('admin.promo.index') }}" class="btn btn-outline btn-md">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
