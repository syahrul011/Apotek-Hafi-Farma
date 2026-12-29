@extends('layouts.app')

@section('title', 'Jam Operasional Apotek - Apotek Hafi Farma')
@section('description', 'Informasi jam buka dan pelayanan Apotek Hafi Farma setiap hari.')

@section('content')
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 3rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container" style="max-width: 820px; text-align: center;">
        <span class="section-badge">Jadwal Layanan</span>
        <h1 style="font-size: 2.25rem; font-weight: 800; color: #0F172A; margin: 0 0 0.5rem; letter-spacing: -0.02em;">
            Jam Operasional Apotek
        </h1>
        <p style="font-size: 1rem; color: #64748B; margin: 0;">
            Jadwal operasional harian apoteker dan layanan kesehatan di Apotek Hafi Farma.
        </p>
    </div>
</section>

<section style="padding: 4rem 0; background: white;">
    <div class="container" style="max-width: 680px;">
        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 16px; padding: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #E2E8F0;">
                <div style="width: 42px; height: 42px; border-radius: 10px; background: #DCFCE7; color: #166534; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                    ⏰
                </div>
                <div>
                    <h3 style="font-size: 1.125rem; font-weight: 700; color: #0F172A; margin: 0;">Status Layanan Hari Ini</h3>
                    <div style="font-size: 0.8125rem; color: #10B981; font-weight: 600;">● Buka & Siap Melayani Pembelian / Resep Dokter</div>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 0.875rem;">
                @forelse($jadwal as $j)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 1rem; background: white; border-radius: 10px; border: 1px solid #E2E8F0;">
                    <span style="font-size: 0.9375rem; font-weight: 700; color: #0F172A;">{{ $j->hari }}</span>
                    @if($j->libur)
                        <span style="font-size: 0.875rem; font-weight: 700; color: #DC2626; background: #FEE2E2; padding: 0.25rem 0.75rem; border-radius: 9999px;">Tutup (Libur)</span>
                    @else
                        <span style="font-size: 0.875rem; font-weight: 700; color: #059669; background: #DCFCE7; padding: 0.25rem 0.75rem; border-radius: 9999px;">
                            {{ substr($j->jam_buka, 0, 5) }} - {{ substr($j->jam_tutup, 0, 5) }} WIB
                        </span>
                    @endif
                </div>
                @empty
                <p style="color: #64748B; text-align: center;">Jadwal operasional apotek.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
