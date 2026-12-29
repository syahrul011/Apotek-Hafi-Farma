<x-mail::message>
# Halo, {{ $order->nama_penerima }}!

Terima kasih telah mempercayakan kebutuhan obat dan kesehatan Anda pada **Apotek Hafi Farma**. Pesanan Anda telah berhasil dibuat dengan rincian sebagai berikut:

**Nomor Pesanan:** `{{ $order->kode_order }}`  
**Waktu Transaksi:** {{ $order->created_at->format('d M Y, H:i') }} WIB  
**Metode Pembayaran:** {{ $order->metode_pembayaran_label }}  
**Metode Pengiriman:** {{ $order->metode_pengiriman_label }}  
**Alamat Tujuan:** {{ $order->alamat_pengiriman }}

---

### Rincian Produk:
@foreach($order->items as $item)
- **{{ $item->nama_produk }}**  
  {{ $item->qty }} pcs &times; Rp {{ number_format($item->harga, 0, ',', '.') }} = **Rp {{ number_format($item->subtotal, 0, ',', '.') }}**
@endforeach

---

**Subtotal:** Rp {{ number_format($order->subtotal, 0, ',', '.') }}  
@if($order->diskon > 0)
**Diskon Promo ({{ $order->kode_promo }}):** -Rp {{ number_format($order->diskon, 0, ',', '.') }}  
@endif
**Ongkos Kirim:** Rp {{ number_format($order->ongkir, 0, ',', '.') }}  
**Total Pembayaran:** **Rp {{ number_format($order->total_bayar, 0, ',', '.') }}**

<x-mail::button :url="route('tracking.show', $order->kode_order)">
Lacak Status Pesanan
</x-mail::button>

Tim apoteker kami akan segera memverifikasi ketersediaan dan etiket dosis pemakaian obat Anda.

Salam Sehat,<br>
**Apotek Hafi Farma**  
Jl. KH. Agus Salim No. 45
</x-mail::message>
