@extends('layouts.app')

@section('title', 'Alamat Pengiriman - Apotek Hafi Farma')
@section('description', 'Kelola buku alamat pengiriman obat dan produk kesehatan Anda di Apotek Hafi Farma.')

@section('content')
<!-- Header Page -->
<section style="background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); padding: 2.25rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; color: #64748B; margin-bottom: 0.75rem;">
            <a href="{{ route('beranda') }}" style="color: var(--navy, #1A1F6E); text-decoration: none;">Beranda</a>
            <span>/</span>
            <a href="{{ route('akun.index') }}" style="color: var(--navy, #1A1F6E); text-decoration: none;">Akun Saya</a>
            <span>/</span>
            <span style="color: #0F172A; font-weight: 600;">Alamat Pengiriman</span>
        </div>
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="font-size: 1.75rem; font-weight: 800; color: #0F172A; margin: 0;">Buku Alamat</h1>
                <p style="font-size: 0.875rem; color: #64748B; margin: 0.25rem 0 0;">Kelola alamat tujuan untuk pengiriman obat langsung ke rumah Anda</p>
            </div>
            <button type="button" onclick="openAddModal()"
                style="padding: 0.75rem 1.25rem; background: var(--navy, #1A1F6E); color: #FFFFFF; font-size: 0.875rem; font-weight: 700; border: none; border-radius: 8px; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; box-shadow: 0 4px 12px rgba(26, 31, 110, 0.2);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span>Tambah Alamat Baru</span>
            </button>
        </div>
    </div>
</section>

<section style="padding: 3rem 0; background: #F8FAFC;">
    <div class="container">

        @if($addresses->isEmpty())
        <div style="background: #FFFFFF; border-radius: 14px; border: 1px dashed #CBD5E1; padding: 4rem 1.5rem; text-align: center; max-width: 520px; margin: 0 auto;">
            <div style="width: 64px; height: 64px; border-radius: 50%; background: #EFF6FF; color: var(--navy, #1A1F6E); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                </svg>
            </div>
            <h2 style="font-size: 1.25rem; font-weight: 800; color: #0F172A; margin-bottom: 0.5rem;">Belum Ada Alamat Pengiriman</h2>
            <p style="font-size: 0.875rem; color: #64748B; margin-bottom: 1.5rem;">Tambahkan alamat rumah atau kantor Anda untuk mempermudah proses pemesanan dengan metode antar.</p>
            <button type="button" onclick="openAddModal()"
                style="padding: 0.75rem 1.5rem; background: var(--navy, #1A1F6E); color: #FFFFFF; font-size: 0.875rem; font-weight: 700; border: none; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span>Tambah Alamat Sekarang</span>
            </button>
        </div>
        @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(360px, 1fr)); gap: 1.5rem;">
            @foreach($addresses as $addr)
            <div style="background: #FFFFFF; border-radius: 12px; border: 1.5px solid {{ $addr->is_utama ? 'var(--navy, #1A1F6E)' : '#E2E8F0' }}; padding: 1.5rem; position: relative; box-shadow: 0 2px 6px rgba(0,0,0,0.02); display: flex; flex-direction: column; justify-content: space-between;">
                
                <div>
                    <!-- Top Info: Label & Badge Utama -->
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.75rem;">
                        <span style="font-weight: 800; font-size: 1rem; color: #0F172A; display: inline-flex; align-items: center; gap: 0.375rem;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            {{ $addr->label }}
                        </span>
                        @if($addr->is_utama)
                        <span style="background: #DCFCE7; color: #166534; font-size: 0.6875rem; font-weight: 800; padding: 0.25rem 0.625rem; border-radius: 100px; text-transform: uppercase; letter-spacing: 0.04em;">
                            Utama
                        </span>
                        @endif
                    </div>

                    <!-- Penerima & Kontak -->
                    <div style="font-size: 0.9375rem; font-weight: 700; color: #1E293B; margin-bottom: 0.25rem;">
                        {{ $addr->nama_penerima }}
                    </div>
                    <div style="font-size: 0.8125rem; color: #64748B; margin-bottom: 0.75rem;">
                        {{ \App\Support\PhoneNumberHelper::formatDisplay($addr->no_wa) }}
                    </div>

                    <!-- Alamat Lengkap -->
                    <div style="font-size: 0.875rem; color: #334155; line-height: 1.6; margin-bottom: 0.75rem;">
                        {{ $addr->alamat_lengkap }}
                    </div>

                    @if($addr->catatan)
                    <div style="font-size: 0.75rem; color: #64748B; background: #F8FAFC; border-radius: 6px; padding: 0.5rem 0.75rem; margin-bottom: 1.25rem; border: 1px solid #F1F5F9;">
                        <b>Patokan/Catatan:</b> {{ $addr->catatan }}
                    </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div style="display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #F1F5F9; padding-top: 1rem; margin-top: 0.5rem; flex-wrap: wrap; gap: 0.5rem;">
                    <div>
                        @if(!$addr->is_utama)
                        <form method="POST" action="{{ route('akun.alamat.utama', $addr->id) }}" style="display: inline;">
                            @csrf
                            <button type="submit" style="background: none; border: none; padding: 0; color: var(--navy, #1A1F6E); font-size: 0.8125rem; font-weight: 700; cursor: pointer; text-decoration: underline;">
                                Jadikan Alamat Utama
                            </button>
                        </form>
                        @endif
                    </div>

                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <button type="button" onclick='openEditModal(@json($addr))'
                            style="background: #F1F5F9; border: 1px solid #E2E8F0; border-radius: 6px; padding: 0.375rem 0.75rem; font-size: 0.8125rem; font-weight: 600; color: #334155; cursor: pointer;">
                            Ubah
                        </button>
                        <form method="POST" action="{{ route('akun.alamat.destroy', $addr->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus alamat ini?');" style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: #FEF2F2; border: 1px solid #FECACA; border-radius: 6px; padding: 0.375rem 0.75rem; font-size: 0.8125rem; font-weight: 600; color: #DC2626; cursor: pointer;">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

            </div>
            @endforeach
        </div>
        @endif

    </div>
</section>

<!-- Modal Tambah Alamat -->
<div id="addModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 1rem;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 520px; max-height: 90vh; overflow-y: auto; padding: 2rem; position: relative; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #E2E8F0;">
            <h2 style="font-size: 1.25rem; font-weight: 800; color: #0F172A; margin: 0;">Tambah Alamat Pengiriman</h2>
            <button type="button" onclick="closeAddModal()" style="background: none; border: none; font-size: 1.25rem; cursor: pointer; color: #64748B;">&times;</button>
        </div>

        <form method="POST" action="{{ route('akun.alamat.store') }}">
            @csrf

            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                    Label Alamat <span style="color: #DC2626;">*</span>
                </label>
                <input type="text" name="label" required placeholder="Contoh: Rumah, Kantor, Kos"
                    style="width: 100%; padding: 0.75rem; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        Nama Penerima <span style="color: #DC2626;">*</span>
                    </label>
                    <input type="text" name="nama_penerima" required placeholder="Nama penerima"
                        style="width: 100%; padding: 0.75rem; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        No. WhatsApp Penerima <span style="color: #DC2626;">*</span>
                    </label>
                    <input type="tel" name="no_wa" required placeholder="08xxxxxxxx"
                        style="width: 100%; padding: 0.75rem; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem;">
                </div>
            </div>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                    Alamat Lengkap <span style="color: #DC2626;">*</span>
                </label>
                <textarea name="alamat_lengkap" rows="3" required placeholder="Nama jalan, RT/RW, nomor rumah, kelurahan, kecamatan, kota/kabupaten"
                    style="width: 100%; padding: 0.75rem; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem; resize: vertical;"></textarea>
            </div>

            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                    Patokan / Catatan (Opsional)
                </label>
                <input type="text" name="catatan" placeholder="Contoh: Rumah pagar hijau depan warung"
                    style="width: 100%; padding: 0.75rem; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem;">
            </div>

            <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <input type="checkbox" id="addIsUtama" name="is_utama" value="1"
                    style="width: 16px; height: 16px; accent-color: var(--navy, #1A1F6E); cursor: pointer;">
                <label for="addIsUtama" style="font-size: 0.8125rem; color: #475569; cursor: pointer;">
                    Jadikan sebagai alamat utama
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
                <button type="button" onclick="closeAddModal()"
                    style="padding: 0.75rem 1.25rem; background: #F1F5F9; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem; font-weight: 600; cursor: pointer; color: #334155;">
                    Batal
                </button>
                <button type="submit"
                    style="padding: 0.75rem 1.5rem; background: var(--navy, #1A1F6E); color: #FFFFFF; border: none; border-radius: 8px; font-size: 0.875rem; font-weight: 700; cursor: pointer;">
                    Simpan Alamat
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Alamat -->
<div id="editModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 1rem;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 520px; max-height: 90vh; overflow-y: auto; padding: 2rem; position: relative; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #E2E8F0;">
            <h2 style="font-size: 1.25rem; font-weight: 800; color: #0F172A; margin: 0;">Ubah Alamat Pengiriman</h2>
            <button type="button" onclick="closeEditModal()" style="background: none; border: none; font-size: 1.25rem; cursor: pointer; color: #64748B;">&times;</button>
        </div>

        <form id="editAddressForm" method="POST" action="">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                    Label Alamat <span style="color: #DC2626;">*</span>
                </label>
                <input type="text" id="editLabel" name="label" required
                    style="width: 100%; padding: 0.75rem; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        Nama Penerima <span style="color: #DC2626;">*</span>
                    </label>
                    <input type="text" id="editNama" name="nama_penerima" required
                        style="width: 100%; padding: 0.75rem; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                        No. WhatsApp Penerima <span style="color: #DC2626;">*</span>
                    </label>
                    <input type="tel" id="editWa" name="no_wa" required
                        style="width: 100%; padding: 0.75rem; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem;">
                </div>
            </div>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                    Alamat Lengkap <span style="color: #DC2626;">*</span>
                </label>
                <textarea id="editAlamat" name="alamat_lengkap" rows="3" required
                    style="width: 100%; padding: 0.75rem; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem; resize: vertical;"></textarea>
            </div>

            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-size: 0.8125rem; font-weight: 700; color: #334155; margin-bottom: 0.4rem;">
                    Patokan / Catatan (Opsional)
                </label>
                <input type="text" id="editCatatan" name="catatan"
                    style="width: 100%; padding: 0.75rem; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem;">
            </div>

            <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <input type="checkbox" id="editIsUtama" name="is_utama" value="1"
                    style="width: 16px; height: 16px; accent-color: var(--navy, #1A1F6E); cursor: pointer;">
                <label for="editIsUtama" style="font-size: 0.8125rem; color: #475569; cursor: pointer;">
                    Jadikan sebagai alamat utama
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
                <button type="button" onclick="closeEditModal()"
                    style="padding: 0.75rem 1.25rem; background: #F1F5F9; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem; font-weight: 600; cursor: pointer; color: #334155;">
                    Batal
                </button>
                <button type="submit"
                    style="padding: 0.75rem 1.5rem; background: var(--navy, #1A1F6E); color: #FFFFFF; border: none; border-radius: 8px; font-size: 0.875rem; font-weight: 700; cursor: pointer;">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openAddModal() {
        const modal = document.getElementById('addModal');
        modal.style.display = 'flex';
    }
    function closeAddModal() {
        const modal = document.getElementById('addModal');
        modal.style.display = 'none';
    }

    function openEditModal(addr) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editAddressForm');
        form.action = "{{ url('/akun/alamat') }}/" + addr.id;

        document.getElementById('editLabel').value = addr.label || '';
        document.getElementById('editNama').value = addr.nama_penerima || '';
        document.getElementById('editWa').value = addr.no_wa || '';
        document.getElementById('editAlamat').value = addr.alamat_lengkap || '';
        document.getElementById('editCatatan').value = addr.catatan || '';
        document.getElementById('editIsUtama').checked = !!addr.is_utama;

        modal.style.display = 'flex';
    }
    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.style.display = 'none';
    }

    // Tutup modal jika klik di luar
    window.addEventListener('click', function(e) {
        const addModal = document.getElementById('addModal');
        const editModal = document.getElementById('editModal');
        if (e.target === addModal) closeAddModal();
        if (e.target === editModal) closeEditModal();
    });
</script>
@endpush
@endsection
