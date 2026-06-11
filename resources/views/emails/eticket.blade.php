@component('mail::message')
# 🎵 E-Tiket Saung Angklung Udjo

Halo **{{ $order->nama_pemesan }}**,

Pembayaran kamu berhasil! Berikut detail tiket kunjungan kamu:

@component('mail::panel')
**Kode Order:** {{ $order->order_code }}  
**Tanggal Kunjungan:** {{ \Carbon\Carbon::parse($order->tanggal_kunjungan)->format('d M Y') }}  
**Sesi:** {{ $order->sesi }}  
**Jumlah Tiket:** {{ $order->total_tiket }} tiket  
**Total Bayar:** Rp {{ number_format($order->total_bayar, 0, ',', '.') }}
@endcomponent

**Rincian Tiket:**

@if($order->items)
@foreach($order->items as $item)
- {{ $item['name'] }} x{{ $item['quantity'] ?? $item['qty'] ?? 1 }} = Rp {{ number_format($item['price'] * ($item['quantity'] ?? $item['qty'] ?? 1), 0, ',', '.') }}
@endforeach
@endif

Tunjukkan email ini atau kode order kamu di pintu masuk Saung Angklung Udjo.

**Alamat:** Jl. Padasuka No.118, Pasirlayung, Bandung

Sampai jumpa! 🎶

@component('mail::button', ['url' => route('tickets.success.query', ['order_id' => $order->order_code])])
Lihat Tiket Saya
@endcomponent

Salam,  
**Saung Angklung Udjo**
@endcomponent
