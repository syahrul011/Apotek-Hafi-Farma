@extends('layouts.admin')

@section('title', 'Manajemen Artikel Edukasi')
@section('page-title', 'Kelola Artikel Edukasi Kesehatan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Daftar Artikel Edukasi Farmasi</h3>
        <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary btn-sm">+ Tambah Artikel Baru</a>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul Artikel</th>
                        <th>Tanggal Terbit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($artikels as $art)
                    <tr>
                        <td style="font-size: 0.8125rem; color: #64748B;">#{{ $art->id }}</td>
                        <td style="font-weight: 600; color: #0F172A;">{{ $art->judul }}</td>
                        <td>{{ \Carbon\Carbon::parse($art->tanggal)->translatedFormat('d F Y') }}</td>
                        <td>
                            <div style="display: flex; gap: 0.375rem;">
                                <a href="{{ route('admin.artikel.edit', $art->id) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form id="del-art-{{ $art->id }}" action="{{ route('admin.artikel.destroy', $art->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('del-art-{{ $art->id }}')" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #64748B; padding: 2rem;">Belum ada artikel edukasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
