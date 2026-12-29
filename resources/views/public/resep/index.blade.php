@extends('layouts.app')

@section('title', 'Layanan Upload Resep Dokter Online - Apotek Hafi Farma')
@section('description', 'Unggah foto resep dokter Anda secara aman dan mudah. Apoteker Hafi Farma akan segera memverifikasi ketersediaan dan dosis obat Anda.')

@section('content')
<!-- Header -->
<section style="background: linear-gradient(135deg, #F0FDF4 0%, #EFF6FF 100%); padding: 3rem 0; border-bottom: 1px solid #E2E8F0;">
    <div class="container" style="max-width: 820px; text-align: center;">
        <span class="section-badge" style="background: #DCFCE7; color: #15803D;">Layanan Resep Digital</span>
        <h1 style="font-size: 2.25rem; font-weight: 800; color: #0F172A; margin: 0 0 0.75rem; letter-spacing: -0.02em;">
            Unggah Resep Dokter Online
        </h1>
        <p style="font-size: 1rem; color: #475569; margin: 0; line-height: 1.7;">
            Kirimkan foto resep dokter Anda. Apoteker berlisensi SIPA kami akan memverifikasi keabsahan, dosis, dan stok sediaan obat secara teliti & cepat.
        </p>
    </div>
</section>

<!-- Form & Dropzone Area -->
<section style="padding: 3.5rem 0; background: #F8FAFC;">
    <div class="container" style="max-width: 860px;" x-data="{ fileName: '', fileSize: '', isDragging: false, filePreview: null }">
        <div style="background: white; border-radius: 16px; border: 1px solid #E2E8F0; padding: 2.5rem; box-shadow: 0 4px 20px -2px rgba(0,0,0,0.04);">
            
            <form action="{{ route('resep.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- 1. Drag & Drop File Upload Area -->
                <div style="margin-bottom: 2rem;">
                    <label class="form-label" style="font-size: 1rem; font-weight: 700; color: #0F172A; margin-bottom: 0.5rem; display: block;">
                        1. Unggah Foto Resep Dokter <span style="color: #DC2626;">*</span>
                    </label>
                    <div style="font-size: 0.8125rem; color: #64748B; margin-bottom: 1rem;">
                        Pastikan nama dokter, tanggal resep, nama obat, dan aturan pakai terlihat jelas & tidak buram.
                    </div>

                    <div style="border: 2px dashed #93C5FD; border-radius: 14px; padding: 2.5rem 1.5rem; text-align: center; background: #F8FAFC; transition: all 0.2s; cursor: pointer;"
                         :style="isDragging ? 'background: #EFF6FF; border-color: #1E40AF;' : ''"
                         @dragover.prevent="isDragging = true"
                         @dragleave.prevent="isDragging = false"
                         @drop.prevent="
                            isDragging = false; 
                            if ($event.dataTransfer.files.length > 0) {
                                $refs.fileInput.files = $event.dataTransfer.files;
                                fileName = $event.dataTransfer.files[0].name;
                                fileSize = ($event.dataTransfer.files[0].size / 1024 / 1024).toFixed(2) + ' MB';
                                if ($event.dataTransfer.files[0].type.startsWith('image/')) {
                                    filePreview = URL.createObjectURL($event.dataTransfer.files[0]);
                                }
                            }
                         "
                         @click="$refs.fileInput.click()">
                        
                        <input type="file" name="foto_resep" x-ref="fileInput" style="display: none;" accept="image/*,.pdf"
                               @change="
                                  if ($refs.fileInput.files.length > 0) {
                                      fileName = $refs.fileInput.files[0].name;
                                      fileSize = ($refs.fileInput.files[0].size / 1024 / 1024).toFixed(2) + ' MB';
                                      if ($refs.fileInput.files[0].type.startsWith('image/')) {
                                          filePreview = URL.createObjectURL($refs.fileInput.files[0]);
                                      }
                                  }
                               ">

                        <template x-if="!fileName">
                            <div>
                                <div style="width: 56px; height: 56px; border-radius: 50%; background: #EFF6FF; color: #1E40AF; display: inline-flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 1rem;">
                                    📋
                                </div>
                                <div style="font-size: 1rem; font-weight: 700; color: #0F172A; margin-bottom: 0.25rem;">
                                    Tarik & Lepas Foto Resep Di Sini, atau <span style="color: #1E40AF; text-decoration: underline;">Pilih File</span>
                                </div>
                                <div style="font-size: 0.8125rem; color: #64748B;">
                                    Mendukung format JPG, PNG, atau PDF (Maksimal 5MB)
                                </div>
                            </div>
                        </template>

                        <!-- File Selected Preview Card -->
                        <template x-if="fileName">
                            <div style="background: white; border: 1px solid #CBD5E1; border-radius: 10px; padding: 1rem; display: flex; align-items: center; justify-content: space-between; text-align: left;" @click.stop>
                                <div style="display: flex; align-items: center; gap: 0.875rem;">
                                    <template x-if="filePreview">
                                        <img :src="filePreview" style="width: 48px; height: 48px; border-radius: 6px; object-fit: cover; border: 1px solid #E2E8F0;">
                                    </template>
                                    <template x-if="!filePreview">
                                        <div style="width: 48px; height: 48px; border-radius: 6px; background: #EFF6FF; color: #1E40AF; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">📄</div>
                                    </template>
                                    <div>
                                        <div style="font-size: 0.875rem; font-weight: 700; color: #0F172A;" x-text="fileName"></div>
                                        <div style="font-size: 0.75rem; color: #10B981; font-weight: 600;" x-text="'File Siap • ' + fileSize"></div>
                                    </div>
                                </div>
                                <button type="button" @click="fileName = ''; fileSize = ''; filePreview = null; $refs.fileInput.value = ''" style="background: #FEE2E2; color: #991B1B; border: none; padding: 0.375rem 0.75rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600; cursor: pointer;">
                                    Hapus / Ganti
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- 2. Patient Information Form -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; margin-bottom: 1.5rem;">
                    <div>
                        <label class="form-label">Nama Pasien <span style="color: #DC2626;">*</span></label>
                        <input type="text" name="nama_pasien" class="form-control" required placeholder="Nama lengkap sesuai resep">
                    </div>

                    <div>
                        <label class="form-label">Nomor WhatsApp Aktif <span style="color: #DC2626;">*</span></label>
                        <input type="tel" name="no_whatsapp" class="form-control" required placeholder="Contoh: 081234567890">
                    </div>

                    <div>
                        <label class="form-label">Usia / Tanggal Lahir Pasien</label>
                        <input type="text" name="usia" class="form-control" placeholder="Contoh: 35 Tahun">
                    </div>

                    <div>
                        <label class="form-label">Alamat Pengiriman (Bila Dikirim)</label>
                        <input type="text" name="alamat" class="form-control" placeholder="Alamat rumah lengkap">
                    </div>
                </div>

                <!-- 3. Medical Allergy Notes -->
                <div style="margin-bottom: 2rem;">
                    <label class="form-label">Catatan Alergi Obat / Keluhan Tambahan</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Sebutkan jika pasien memiliki riwayat alergi obat tertentu (cth: Alergi Penisilin) atau instruksi khusus..."></textarea>
                </div>

                <!-- Privacy & Safety Guarantee -->
                <div style="background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.875rem;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.2" style="flex-shrink: 0;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <div style="font-size: 0.8125rem; color: #166534; line-height: 1.5;">
                        <b>Jaminan Privasi & Kerahasiaan Medis:</b> Data resep dan identitas kesehatan Anda dilindungi dengan standar etika kerahasiaan kefarmasian dan tidak akan disebarluaskan.
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-emerald btn-lg" style="width: 100%; justify-content: center; font-size: 1rem;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                    Kirim Resep ke Apoteker via WhatsApp
                </button>
            </form>

        </div>

        <!-- Verification Status Stepper Indicator -->
        <div style="margin-top: 3rem; background: white; border-radius: 16px; border: 1px solid #E2E8F0; padding: 2rem;">
            <h3 style="font-size: 1.125rem; font-weight: 700; color: #0F172A; text-align: center; margin-bottom: 1.5rem;">
                Tahapan Verifikasi Resep Oleh Apoteker
            </h3>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; text-align: center;">
                <div style="padding: 1rem; background: #FEF3C7; border-radius: 10px; border: 1px solid #FCD34D;">
                    <div style="font-size: 0.75rem; font-weight: 800; color: #B45309; text-transform: uppercase;">Langkah 1</div>
                    <div style="font-size: 0.875rem; font-weight: 700; color: #78350F; margin: 0.25rem 0;">🟡 Menunggu Verifikasi</div>
                    <div style="font-size: 0.75rem; color: #92400E;">Apoteker mengecek keabsahan & kelengkapan resep.</div>
                </div>

                <div style="padding: 1rem; background: #DCFCE7; border-radius: 10px; border: 1px solid #86EFAC;">
                    <div style="font-size: 0.75rem; font-weight: 800; color: #15803D; text-transform: uppercase;">Langkah 2</div>
                    <div style="font-size: 0.875rem; font-weight: 700; color: #14532D; margin: 0.25rem 0;">🟢 Resep Disetujui</div>
                    <div style="font-size: 0.75rem; color: #166534;">Dosis dikonfirmasi & rincian harga diberikan.</div>
                </div>

                <div style="padding: 1rem; background: #EFF6FF; border-radius: 10px; border: 1px solid #93C5FD;">
                    <div style="font-size: 0.75rem; font-weight: 800; color: #1E40AF; text-transform: uppercase;">Langkah 3</div>
                    <div style="font-size: 0.875rem; font-weight: 700; color: #1E3A8A; margin: 0.25rem 0;">🔵 Penyiapan & Peracikan</div>
                    <div style="font-size: 0.75rem; color: #1D4ED8;">Obat dikemas higienis dengan etiket pemakaian.</div>
                </div>

                <div style="padding: 1rem; background: #F0FDF4; border-radius: 10px; border: 1px solid #86EFAC;">
                    <div style="font-size: 0.75rem; font-weight: 800; color: #047857; text-transform: uppercase;">Langkah 4</div>
                    <div style="font-size: 0.875rem; font-weight: 700; color: #064E3B; margin: 0.25rem 0;">🚀 Siap Diambil / Dikirim</div>
                    <div style="font-size: 0.75rem; color: #065F46;">Obat siap diambil di apotek atau dikirim kurir.</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
