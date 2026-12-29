@extends('layouts.admin')

@section('title', 'Manajemen Kontak')
@section('page-title', 'Kelola Kontak & Media Sosial')

@section('content')
<div class="card" style="max-width: 800px;">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Saluran Kontak Resmi</h3>
        <a href="{{ route('admin.kontak.create') }}" class="btn btn-primary btn-sm">+ Tambah Kontak</a>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Jenis Saluran</th>
                        <th>Nomor / Akun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kontaks as $k)
                    <tr>
                        <td style="font-weight: 700; color: #0F172A;">{{ $k->jenis }}</td>
                        <td style="font-size: 0.875rem; color: #1E40AF;">{{ $k->nilai }}</td>
                        <td>
                            <div style="display: flex; gap: 0.375rem;">
                                <a href="{{ route('admin.kontak.edit', $k->id) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form id="del-k-{{ $k->id }}" action="{{ route('admin.kontak.destroy', $k->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('del-k-{{ $k->id }}')" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: #64748B; padding: 2rem;">Belum ada kontak.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
