@extends('layouts.admin')

@section('title', 'Tim Apoteker')
@section('page-title', 'Kelola Tim Tenaga Kefarmasian')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Daftar Apoteker & Tenaga Teknis Farmasi</h3>
        <a href="{{ route('admin.tim.create') }}" class="btn btn-primary btn-sm">+ Tambah Anggota Tim</a>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Apoteker</th>
                        <th>Jabatan</th>
                        <th>Nomor SIPA / STR</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tim as $t)
                    <tr>
                        <td style="font-weight: 600; color: #0F172A;">{{ $t->nama }}</td>
                        <td><span class="badge badge-info">{{ $t->jabatan }}</span></td>
                        <td style="font-size: 0.8125rem; color: #64748B;">{{ $t->no_sipa ?? '-' }}</td>
                        <td>
                            <div style="display: flex; gap: 0.375rem;">
                                <a href="{{ route('admin.tim.edit', $t->id) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form id="del-tim-{{ $t->id }}" action="{{ route('admin.tim.destroy', $t->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('del-tim-{{ $t->id }}')" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #64748B; padding: 2rem;">Belum ada anggota tim terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
