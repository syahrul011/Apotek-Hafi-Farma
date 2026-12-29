@extends('layouts.admin')

@section('title', 'Manajemen Berita')
@section('page-title', 'Kelola Berita Apotek')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Daftar Berita & Pengumuman</h3>
        <a href="{{ route('admin.berita.create') }}" class="btn btn-primary btn-sm">+ Tambah Berita Baru</a>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul Berita</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($beritas as $b)
                    <tr>
                        <td style="font-size: 0.8125rem; color: #64748B;">#{{ $b->id }}</td>
                        <td style="font-weight: 600; color: #0F172A;">{{ $b->judul }}</td>
                        <td>{{ \Carbon\Carbon::parse($b->tanggal)->translatedFormat('d F Y') }}</td>
                        <td>
                            <div style="display: flex; gap: 0.375rem;">
                                <a href="{{ route('admin.berita.edit', $b->id) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form id="del-berita-{{ $b->id }}" action="{{ route('admin.berita.destroy', $b->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('del-berita-{{ $b->id }}')" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #64748B; padding: 2rem;">Belum ada berita.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
