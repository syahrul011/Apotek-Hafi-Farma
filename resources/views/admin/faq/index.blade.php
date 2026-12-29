@extends('layouts.admin')

@section('title', 'Manajemen FAQ')
@section('page-title', 'Kelola FAQ Pasien')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Daftar FAQ Terdaftar</h3>
        <a href="{{ route('admin.faq.create') }}" class="btn btn-primary btn-sm">+ Tambah FAQ Baru</a>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pertanyaan</th>
                        <th>Jawaban</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($faqs as $f)
                    <tr>
                        <td style="font-size: 0.8125rem; color: #64748B;">#{{ $f->id }}</td>
                        <td style="font-weight: 600; color: #0F172A; max-width: 300px;">{{ $f->pertanyaan }}</td>
                        <td style="color: #475569; max-width: 400px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $f->jawaban }}</td>
                        <td>
                            <div style="display: flex; gap: 0.375rem;">
                                <a href="{{ route('admin.faq.edit', $f->id) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form id="del-faq-{{ $f->id }}" action="{{ route('admin.faq.destroy', $f->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('del-faq-{{ $f->id }}')" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #64748B; padding: 2rem;">Belum ada FAQ.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
