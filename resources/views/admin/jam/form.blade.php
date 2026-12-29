@extends('layouts.admin')

@section('title', 'Edit Jam Operasional')
@section('page-title', 'Edit Jam Operasional: ' . $jam->hari)

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Pengaturan Jam: {{ $jam->hari }}</h3>
        <a href="{{ route('admin.jam.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.jam.update', $jam->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem;">
                <div class="form-group">
                    <label class="form-label">Jam Buka</label>
                    <input type="time" name="jam_buka" class="form-control" value="{{ old('jam_buka', $jam->jam_buka ? substr($jam->jam_buka, 0, 5) : '') }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Jam Tutup</label>
                    <input type="time" name="jam_tutup" class="form-control" value="{{ old('jam_tutup', $jam->jam_tutup ? substr($jam->jam_tutup, 0, 5) : '') }}">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 600; cursor: pointer;">
                    <input type="checkbox" name="libur" value="1" {{ old('libur', $jam->libur) ? 'checked' : '' }}>
                    <span>Tandai Hari Ini Libur (Tutup)</span>
                </label>
            </div>

            <div style="display: flex; gap: 0.75rem; padding-top: 1rem; border-top: 1px solid #E2E8F0;">
                <button type="submit" class="btn btn-primary btn-md">Simpan Perubahan</button>
                <a href="{{ route('admin.jam.index') }}" class="btn btn-outline btn-md">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
