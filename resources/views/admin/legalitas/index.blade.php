@extends('layouts.admin')

@section('title', 'Dokumen Legalitas')
@section('page-title', 'Kelola Legalitas & Izin Apotek')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Dokumen Perizinan Resmi Apotek</h3>
        <a href="{{ route('admin.legalitas.create') }}" class="btn btn-primary btn-sm">+ Tambah Dokumen Izin</a>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Dokumen Izin</th>
                        <th>Nomor Registrasi / SK</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($legalitas as $leg)
                    <tr>
                        <td style="font-weight: 600; color: #0F172A;">{{ $leg->nama_dokumen }}</td>
                        <td style="font-weight: 700; color: #1E40AF;">{{ $leg->nomor ?? '-' }}</td>
                        <td>
                            <div style="display: flex; gap: 0.375rem;">
                                <a href="{{ route('admin.legalitas.edit', $leg->id) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form id="del-leg-{{ $leg->id }}" action="{{ route('admin.legalitas.destroy', $leg->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('del-leg-{{ $leg->id }}')" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: #64748B; padding: 2rem;">Belum ada dokumen izin terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
