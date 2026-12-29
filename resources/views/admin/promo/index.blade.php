@extends('layouts.admin')

@section('title', 'Manajemen Promo')
@section('page-title', 'Kelola Promo Spesial Apotek')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Daftar Promo</h3>
        <a href="{{ route('admin.promo.create') }}" class="btn btn-primary btn-sm">+ Tambah Promo Baru</a>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul Promo</th>
                        <th>Periode Promo</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promos as $p)
                    <tr>
                        <td style="font-size: 0.8125rem; color: #64748B;">#{{ $p->id }}</td>
                        <td style="font-weight: 600; color: #0F172A;">{{ $p->judul }}</td>
                        <td style="font-size: 0.8125rem; color: #475569;">
                            {{ $p->tgl_mulai }} s/d {{ $p->tgl_selesai ?? 'Selesai' }}
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.375rem;">
                                <a href="{{ route('admin.promo.edit', $p->id) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form id="del-promo-{{ $p->id }}" action="{{ route('admin.promo.destroy', $p->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('del-promo-{{ $p->id }}')" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #64748B; padding: 2rem;">Belum ada promo.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
