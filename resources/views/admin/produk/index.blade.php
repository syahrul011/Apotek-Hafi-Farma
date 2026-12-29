@extends('layouts.admin')

@section('title', 'Manajemen Produk Obat')
@section('page-title', 'Kelola Produk & Inventory Obat')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0 0 0.25rem;">Daftar Produk & Obat</h3>
            <div style="font-size: 0.8125rem; color: #64748B;">Kelola harga, kategori, dan ketersediaan stok obat</div>
        </div>
        <a href="{{ route('admin.produk.create') }}" class="btn btn-primary btn-sm">+ Tambah Obat Baru</a>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 50px;">ID</th>
                        <th style="width: 60px;">Foto</th>
                        <th>Nama Produk Obat</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produks as $p)
                    <tr>
                        <td style="font-size: 0.8125rem; color: #64748B;">#{{ $p->id }}</td>
                        <td>
                            <div style="width: 44px; height: 44px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                @if($p->gambar)
                                    <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->image_alt ?? $p->nama_produk }}" style="width: 100%; height: 100%; object-fit: contain; padding: 2px;" loading="lazy">
                                @else
                                    <span style="font-size: 1.25rem;">💊</span>
                                @endif
                            </div>
                        </td>
                        <td style="font-weight: 600; color: #0F172A;">
                            {{ $p->nama_produk }}
                            @if($p->image_source_url)
                                <div style="font-size: 0.6875rem; color: #64748B; font-weight: normal; margin-top: 2px;">
                                    <span title="{{ $p->image_source_url }}">📷 Foto Berizin/Katalog</span>
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-info">{{ $p->kategori ? $p->kategori->nama_kategori : '-' }}</span>
                        </td>
                        <td style="font-weight: 700; color: #1E40AF;">
                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                        </td>
                        <td>
                            @if($p->tersedia)
                                <span class="badge badge-success">● Tersedia</span>
                            @else
                                <span class="badge badge-danger">● Habis</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.375rem;">
                                <a href="{{ route('admin.produk.edit', $p->id) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form id="del-prod-{{ $p->id }}" action="{{ route('admin.produk.destroy', $p->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('del-prod-{{ $p->id }}')" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #64748B; padding: 2.5rem;">Belum ada produk obat yang terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($produks->hasPages())
    <div style="padding: 1rem 1.5rem; border-top: 1px solid #E2E8F0;">
        {{ $produks->links() }}
    </div>
    @endif
</div>
@endsection
