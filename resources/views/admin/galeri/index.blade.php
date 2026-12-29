@extends('layouts.admin')

@section('title', 'Manajemen Galeri Foto')
@section('page-title', 'Kelola Galeri Foto Apotek')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Galeri Dokumentasi</h3>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary btn-sm">+ Tambah Foto Galeri</a>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul Foto</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($galeris as $g)
                    <tr>
                        <td style="font-size: 0.8125rem; color: #64748B;">#{{ $g->id }}</td>
                        <td style="font-weight: 600; color: #0F172A;">{{ $g->judul }}</td>
                        <td>{{ \Carbon\Carbon::parse($g->tanggal)->translatedFormat('d F Y') }}</td>
                        <td>
                            <div style="display: flex; gap: 0.375rem;">
                                <a href="{{ route('admin.galeri.edit', $g->id) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form id="del-gal-{{ $g->id }}" action="{{ route('admin.galeri.destroy', $g->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('del-gal-{{ $g->id }}')" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #64748B; padding: 2rem;">Belum ada foto galeri.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
