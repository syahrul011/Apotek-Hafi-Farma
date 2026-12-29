@extends('layouts.admin')

@section('title', isset($faq) ? 'Edit FAQ' : 'Tambah FAQ')
@section('page-title', isset($faq) ? 'Edit FAQ' : 'Tambah FAQ Baru')

@section('content')
<div class="card" style="max-width: 800px;">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Form {{ isset($faq) ? 'Edit' : 'Tambah' }} FAQ</h3>
        <a href="{{ route('admin.faq.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ isset($faq) ? route('admin.faq.update', $faq->id) : route('admin.faq.store') }}" method="POST">
            @csrf
            @if(isset($faq)) @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">Pertanyaan <span style="color: #DC2626;">*</span></label>
                <input type="text" name="pertanyaan" class="form-control" value="{{ old('pertanyaan', $faq->pertanyaan ?? '') }}" required placeholder="Contoh: Bagaimana cara tebus resep dokter online?">
            </div>

            <div class="form-group">
                <label class="form-label">Jawaban Resmi Apoteker <span style="color: #DC2626;">*</span></label>
                <textarea name="jawaban" class="form-control" rows="5" required placeholder="Tuliskan jawaban yang jelas dan edukatif untuk pasien...">{{ old('jawaban', $faq->jawaban ?? '') }}</textarea>
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #E2E8F0;">
                <button type="submit" class="btn btn-primary btn-md">Simpan FAQ</button>
                <a href="{{ route('admin.faq.index') }}" class="btn btn-outline btn-md">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
