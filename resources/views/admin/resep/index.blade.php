@extends('layouts.admin')

@section('title', 'Manajemen Resep Dokter')
@section('page-title', 'Resep Dokter')

@section('content')

<div class="adm-page-header">
    <div>
        <h2 class="adm-page-header-title">Pengajuan Resep Dokter</h2>
        <p class="adm-page-header-sub">Kelola dan verifikasi pengajuan resep dokter dari pasien.</p>
    </div>
</div>

{{-- Flash Messages --}}
@if(session('success'))
<div class="adm-alert adm-alert-success" style="margin-bottom: 1.5rem;">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
    {{ session('success') }}
</div>
@endif

{{-- Stat Counts --}}
<div class="adm-stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); margin-bottom: 1.5rem;">
    <a href="{{ route('admin.resep.index') }}" class="adm-stat-card" style="--stat-accent:#1E3A8A; --stat-bg:#EFF6FF; --stat-color:#1E3A8A; text-decoration:none;">
        <div class="adm-stat-number">{{ $counts['semua'] }}</div>
        <div class="adm-stat-label">Total Pengajuan</div>
    </a>
    <a href="{{ route('admin.resep.index', ['status' => 'menunggu']) }}" class="adm-stat-card" style="--stat-accent:#D97706; --stat-bg:#FEF9C3; --stat-color:#92400E; text-decoration:none;">
        <div class="adm-stat-number">{{ $counts['menunggu'] }}</div>
        <div class="adm-stat-label">Menunggu Verifikasi</div>
    </a>
    <a href="{{ route('admin.resep.index', ['status' => 'disetujui']) }}" class="adm-stat-card" style="--stat-accent:#059669; --stat-bg:#DCFCE7; --stat-color:#065F46; text-decoration:none;">
        <div class="adm-stat-number">{{ $counts['disetujui'] }}</div>
        <div class="adm-stat-label">Disetujui</div>
    </a>
    <a href="{{ route('admin.resep.index', ['status' => 'ditolak']) }}" class="adm-stat-card" style="--stat-accent:#DC2626; --stat-bg:#FEE2E2; --stat-color:#991B1B; text-decoration:none;">
        <div class="adm-stat-number">{{ $counts['ditolak'] }}</div>
        <div class="adm-stat-label">Ditolak</div>
    </a>
</div>

{{-- Table --}}
<div class="adm-card">
    <div class="adm-card-header">
        <h3 class="adm-card-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
            </svg>
            Daftar Pengajuan Resep
            @if($status)
                <span class="adm-badge adm-badge-blue">Filter: {{ ucfirst($status) }}</span>
            @endif
        </h3>
        @if($status)
        <a href="{{ route('admin.resep.index') }}" class="adm-btn adm-btn-outline adm-btn-sm">Tampilkan Semua</a>
        @endif
    </div>

    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Kode Resep</th>
                    <th>Nama Pasien</th>
                    <th>No. WhatsApp</th>
                    <th>Foto Resep</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reseps as $resep)
                <tr>
                    <td style="font-weight: 700; color: #1E3A8A; font-family: monospace;">
                        {{ $resep->kode_resep }}
                    </td>
                    <td style="font-weight: 600;">{{ $resep->nama_pasien }}</td>
                    <td>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $resep->no_whatsapp) }}" target="_blank"
                           style="color: #059669; font-weight: 600; text-decoration: none;">
                            {{ $resep->no_whatsapp }}
                        </a>
                    </td>
                    <td>
                        @if($resep->foto_resep)
                            <a href="{{ asset('storage/' . $resep->foto_resep) }}" target="_blank"
                               class="adm-btn adm-btn-outline adm-btn-xs">
                                Lihat Foto
                            </a>
                        @else
                            <span style="color: #94A3B8; font-size: 0.8125rem;">— Tidak ada —</span>
                        @endif
                    </td>
                    <td>
                        @if($resep->status === 'menunggu')
                            <span class="adm-badge" style="background:#FEF3C7; color:#92400E; border:1px solid #FCD34D;">● Menunggu</span>
                        @elseif($resep->status === 'disetujui')
                            <span class="adm-badge adm-badge-green">● Disetujui</span>
                        @else
                            <span class="adm-badge adm-badge-red">● Ditolak</span>
                        @endif
                    </td>
                    <td style="color: #64748B; font-size: 0.8125rem;">
                        {{ $resep->created_at->format('d M Y, H:i') }}
                    </td>
                    <td>
                        <a href="{{ route('admin.resep.show', $resep) }}"
                           class="adm-btn adm-btn-outline adm-btn-xs">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="adm-table-empty">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            Belum ada pengajuan resep dokter.
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="adm-pagination">
        {{ $reseps->withQueryString()->links() }}
    </div>
</div>

@endsection

