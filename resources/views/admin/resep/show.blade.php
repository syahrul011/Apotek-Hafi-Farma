@extends('layouts.admin')

@section('title', 'Detail Resep ' . $resep->kode_resep)
@section('page-title', 'Detail Resep Dokter')

@section('content')

<div class="adm-page-header">
    <div>
        <h2 class="adm-page-header-title">Detail Resep: {{ $resep->kode_resep }}</h2>
        <p class="adm-page-header-sub">Verifikasi dan update status pengajuan resep pasien.</p>
    </div>
    <a href="{{ route('admin.resep.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">
        ← Kembali ke Daftar
    </a>
</div>

@if(session('success'))
<div class="adm-alert adm-alert-success" style="margin-bottom: 1.5rem;">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
    {{ session('success') }}
</div>
@endif

<div style="display: grid; grid-template-columns: 1fr 340px; gap: 1.5rem; align-items: start;">

    {{-- Info Resep --}}
    <div class="adm-card">
        <div class="adm-card-header">
            <h3 class="adm-card-title">Informasi Pasien & Resep</h3>
            <span style="font-family: monospace; font-weight: 700; font-size: 1rem; color: #1E3A8A;">
                {{ $resep->kode_resep }}
            </span>
        </div>

        <div style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1.25rem;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <div style="font-size: 0.75rem; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">Nama Pasien</div>
                    <div style="font-weight: 700; color: #0F172A;">{{ $resep->nama_pasien }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">No. WhatsApp</div>
                    <div>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $resep->no_whatsapp) }}" target="_blank"
                           style="font-weight: 700; color: #059669; text-decoration: none;">
                            {{ $resep->no_whatsapp }}
                        </a>
                    </div>
                </div>
                @if($resep->usia)
                <div>
                    <div style="font-size: 0.75rem; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">Usia / Tgl Lahir</div>
                    <div style="font-weight: 600; color: #0F172A;">{{ $resep->usia }}</div>
                </div>
                @endif
                @if($resep->alamat)
                <div>
                    <div style="font-size: 0.75rem; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">Alamat Pengiriman</div>
                    <div style="font-weight: 600; color: #0F172A;">{{ $resep->alamat }}</div>
                </div>
                @endif
                <div>
                    <div style="font-size: 0.75rem; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">Tanggal Pengajuan</div>
                    <div style="font-weight: 600; color: #0F172A;">{{ $resep->created_at->format('d M Y, H:i') }} WIB</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">Status Saat Ini</div>
                    <div>
                        @if($resep->status === 'menunggu')
                            <span class="adm-badge" style="background:#FEF3C7; color:#92400E; border:1px solid #FCD34D; font-size:0.8125rem; padding: 0.35rem 0.875rem;">● Menunggu Verifikasi</span>
                        @elseif($resep->status === 'disetujui')
                            <span class="adm-badge adm-badge-green" style="font-size:0.8125rem; padding: 0.35rem 0.875rem;">● Disetujui</span>
                        @else
                            <span class="adm-badge adm-badge-red" style="font-size:0.8125rem; padding: 0.35rem 0.875rem;">● Ditolak</span>
                        @endif
                    </div>
                </div>
            </div>

            @if($resep->catatan)
            <div style="background: #FFF7ED; border: 1px solid #FED7AA; border-radius: 10px; padding: 1rem;">
                <div style="font-size: 0.75rem; font-weight: 700; color: #C2410C; text-transform: uppercase; margin-bottom: 0.5rem;">⚠ Catatan Alergi / Instruksi Pasien</div>
                <div style="font-size: 0.875rem; color: #431407; line-height: 1.6;">{{ $resep->catatan }}</div>
            </div>
            @endif

            {{-- Foto Resep --}}
            @if($resep->foto_resep)
            <div>
                <div style="font-size: 0.75rem; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Foto Resep Dokter</div>
                @php $ext = pathinfo($resep->foto_resep, PATHINFO_EXTENSION); @endphp
                @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                    <img src="{{ asset('storage/' . $resep->foto_resep) }}" alt="Foto Resep"
                         style="max-width: 100%; border-radius: 10px; border: 1px solid #E2E8F0; max-height: 400px; object-fit: contain;">
                @else
                    <a href="{{ asset('storage/' . $resep->foto_resep) }}" target="_blank"
                       class="adm-btn adm-btn-outline adm-btn-sm">
                        📄 Buka File PDF Resep
                    </a>
                @endif
            </div>
            @else
            <div style="background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 10px; padding: 2rem; text-align: center; color: #94A3B8;">
                Pasien tidak melampirkan foto resep. Konfirmasi via WhatsApp.
            </div>
            @endif
        </div>
    </div>

    {{-- Sidebar: Update Status & WA --}}
    <div style="display: flex; flex-direction: column; gap: 1.25rem;">

        {{-- Update Status --}}
        <div class="adm-card">
            <div class="adm-card-header">
                <h3 class="adm-card-title">Update Status Resep</h3>
            </div>
            <div style="padding: 1.25rem;">
                <form method="POST" action="{{ route('admin.resep.status', $resep) }}">
                    @csrf
                    @method('PUT')
                    <div style="margin-bottom: 1rem;">
                        <label class="adm-label">Status Verifikasi</label>
                        <select name="status" class="adm-select" required>
                            <option value="menunggu" {{ $resep->status === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                            <option value="disetujui" {{ $resep->status === 'disetujui' ? 'selected' : '' }}>Disetujui Apoteker</option>
                            <option value="ditolak" {{ $resep->status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <button type="submit" class="adm-btn adm-btn-primary" style="width: 100%; justify-content: center;">
                        Simpan Status
                    </button>
                </form>
            </div>
        </div>

        {{-- Hubungi via WA --}}
        <div class="adm-card">
            <div class="adm-card-header">
                <h3 class="adm-card-title">Hubungi Pasien</h3>
            </div>
            <div style="padding: 1.25rem;">
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $resep->no_whatsapp) }}?text={{ rawurlencode('Halo ' . $resep->nama_pasien . ', kami dari Apotek Hafi Farma ingin menginformasikan mengenai resep Anda dengan kode ' . $resep->kode_resep . '.') }}"
                   target="_blank"
                   class="adm-btn adm-btn-teal" style="width: 100%; justify-content: center;">
                    💬 Hubungi via WhatsApp
                </a>
            </div>
        </div>

    </div>
</div>

@endsection

