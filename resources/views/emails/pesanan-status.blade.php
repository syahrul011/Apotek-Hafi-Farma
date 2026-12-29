<x-mail::message>
# Halo, {{ $order->nama_penerima }}!

Status pesanan obat Anda dengan kode **`{{ $order->kode_order }}`** telah diperbarui menjadi:

## 🏷️ {{ $order->status_label }}

@if($order->catatan_apoteker)
> **Pesan / Catatan Apoteker:**  
> {{ $order->catatan_apoteker }}
@endif

<x-mail::button :url="route('tracking.show', $order->kode_order)">
Lihat Rincian & Lacak Pesanan
</x-mail::button>

Jika ada pertanyaan mengenai aturan pakai atau dosis obat, Anda dapat langsung berkonsultasi dengan apoteker kami melalui WhatsApp.

Salam Hangat,<br>
**Apotek Hafi Farma**
</x-mail::message>
