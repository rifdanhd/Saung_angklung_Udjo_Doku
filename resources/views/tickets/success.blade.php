@extends('layouts.app')
@section('title', 'Tiket Saya | Saung Angklung Udjo')

@push('styles')
<style>
  #navbar,
  footer,
  #mobile-nav {
    display: none !important;
  }

  html,
  body,
  main {
    background: #f4f4f0 !important;
  }

  main {
    min-height: 100vh !important;
  }

  .ticket-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px 12px;
  }

  .ticket-wrap {
    width: 100%;
    max-width: 430px;
    font-family: 'Inter', sans-serif;
    border-radius: 18px;
    overflow: hidden;
    border: 1px solid #e8e7df;
    background: #fff;
    box-shadow: 0 10px 32px rgba(20, 26, 56, 0.1);
  }

  .ticket-top {
    position: relative;
    background-image: linear-gradient(130deg, rgba(31,26,87,.82) 0%, rgba(31,26,87,.62) 55%, rgba(31,26,87,.45) 100%), url("{{ asset('img/Angklungmasal.webp') }}");
    background-size: cover;
    background-position: center;
    color: #fff;
    padding: 16px;
    min-height: 210px;
  }

  .ticket-brand {
    font-size: 10px;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #d8be82;
    font-weight: 700;
    margin-bottom: 6px;
  }

  .ticket-title {
    font-family: 'Libre Baskerville', serif;
    font-size: 24px;
    line-height: 1;
    font-weight: 700;
    margin-bottom: 6px;
    color: rgba(255, 255, 255, 0.9);
  }

  .ticket-subtitle {
    font-family: 'Libre Baskerville', serif;
    font-size: 18px;
    line-height: 1.2;
    color: #ffd885;
    margin-bottom: 8px;
  }

  .ticket-meta {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.92);
    font-weight: 600;
  }

  .ticket-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 8px;
    background: #2e7d5e;
    border-radius: 20px;
    padding: 5px 10px;
    font-size: 11px;
    color: #fff;
    font-weight: 700;
  }

  .ticket-mid {
    background: #efc468;
    padding: 14px 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
  }

  .ticket-mid-left {
    flex: 1;
  }

  .ticket-mid-row {
    display: flex;
    justify-content: space-between;
    gap: 8px;
    margin: 4px 0;
    font-size: 14px;
    color: #7d6a39;
  }

  .ticket-mid-row strong {
    color: #1f2a50;
    font-weight: 800;
    text-align: right;
  }

  .ticket-stamp {
    border: 2px solid #7e7f87;
    border-radius: 999px;
    padding: 8px 10px;
    color: #63656f;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    transform: rotate(-10deg);
    white-space: nowrap;
    opacity: 0.9;
  }

  .ticket-perf {
    background: #efc468;
    border-bottom: 2px solid #d8d8d8;
    height: 12px;
    display: flex;
    align-items: flex-end;
    overflow: hidden;
  }

  .ticket-perf span {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #fff;
    margin-right: 8px;
    margin-bottom: -7px;
    flex-shrink: 0;
  }

  .ticket-bottom {
    padding: 14px 16px 12px;
    background: #fff;
  }

  .detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 8px 0;
    border-bottom: 1px solid #efeff1;
  }

  .detail-row:last-child {
    border-bottom: none;
  }

  .detail-label {
    color: #888b95;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    font-weight: 700;
  }

  .detail-value {
    font-size: 14px;
    color: #22242a;
    font-weight: 800;
    text-align: right;
  }

  .detail-value.wrap {
    font-size: 12px;
    line-height: 1.35;
    max-width: 62%;
    text-align: right;
  }

  .detail-value.total {
    font-family: 'Libre Baskerville', serif;
    font-size: 34px;
    line-height: 1;
    color: #1f2330;
  }

  .scan-row {
    margin-top: 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }

  .barcode-box {
    background: #fff;
    border: 1px solid #ececef;
    border-radius: 8px;
    padding: 8px 10px;
    flex: 1;
  }

  #barcode {
    height: 42px;
    display: flex;
    gap: 1px;
    align-items: flex-end;
  }

  .barcode-code {
    margin-top: 5px;
    font-size: 10px;
    color: #8b8ca1;
    letter-spacing: 0.06em;
  }

  .qr-box {
    width: 72px;
    height: 72px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #ececef;
    border-radius: 8px;
    background: #fff;
    flex-shrink: 0;
  }

  .ticket-actions {
    margin-top: 12px;
    display: grid;
    gap: 8px;
  }

  .ticket-action {
    margin-top: 0;
    display: block;
    width: 100%;
    text-align: center;
    text-decoration: none;
    padding: 12px;
    background: #1f1a57;
    color: #fff;
    border-radius: 10px;
    font-size: 11px;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    font-weight: 800;
  }

  .ticket-action.pay {
    background: #efc468;
    color: #1f1a57;
    border: 1px solid #d0aa5a;
  }

  .ticket-action.home {
    background: #1f1a57;
    color: #fff;
  }

  @media (max-width: 430px) {
    .ticket-title { font-size: 22px; }
    .ticket-subtitle { font-size: 16px; }
    .ticket-top { min-height: 190px; }
    .detail-value.total { font-size: 30px; }
  }
</style>
@endpush

@section('content')
@php
  $tanggalKunjungan = $order->tanggal_kunjungan
      ? \Carbon\Carbon::parse($order->tanggal_kunjungan)->translatedFormat('l, d M Y')
      : '-';

  $sesiLabel = match(strtolower((string) $order->sesi)) {
      'pagi', 'morning'  => '09.00 - 11.00 WIB',
      'siang', 'noon', 'reg' => '13.00 - 14.30 WIB',
      'sore', 'evening'  => '15.30 - 17.00 WIB',
      default            => (string) $order->sesi,
  };

  $statusLabel = match($order->status) {
      'paid' => 'Pembayaran berhasil',
      'pending' => 'Menunggu pembayaran',
      'cancelled' => 'Pembayaran dibatalkan',
      'expired' => 'Pembayaran kedaluwarsa',
      default => ucfirst((string) $order->status),
  };

  $items = collect($order->items ?? []);
  $totalQty = (int) $items->sum(fn ($item) => (int) ($item['quantity'] ?? $item['qty'] ?? 1));
  if ($totalQty <= 0) {
      $totalQty = (int) ($order->total_tiket ?: $order->jumlah_tiket ?: 0);
  }

  $ticketDetail = $items->map(function ($item) {
      $name = trim((string) ($item['name'] ?? 'Pertunjukan reguler'));
      $qty = (int) ($item['quantity'] ?? $item['qty'] ?? 1);
      $price = (int) ($item['price'] ?? 0);
      return "{$name} Rp" . number_format($price, 0, ',', '.') . " x{$qty}";
  })->filter()->implode(' • ');

  if ($ticketDetail === '') {
      $safeQty = max(1, $totalQty);
      $priceEach = (int) round(((int) $order->total_bayar) / $safeQty);
      $ticketDetail = 'Pertunjukan reguler Rp' . number_format($priceEach, 0, ',', '.') . ' x' . $safeQty;
  }

  $paymentMethodLabel = strtoupper(str_replace('_', ' ', (string) ($order->payment_type ?? 'DOKU')));

@endphp

<div class="ticket-page">
  <article class="ticket-wrap">
    <section class="ticket-top">
      <div>
        <div class="ticket-brand">Saung Angklung Udjo</div>
        <div class="ticket-title">LIVE</div>
        <div class="ticket-subtitle">Pertunjukan Angklung</div>
        <div class="ticket-meta">{{ $tanggalKunjungan }}</div>
        <div class="ticket-meta">{{ $sesiLabel }}</div>
        <span class="ticket-status">
          <svg width="12" height="12" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <polyline points="20 6 9 17 4 12"></polyline>
          </svg>
          {{ $statusLabel }}
        </span>
      </div>
    </section>

    <section class="ticket-mid">
      <div class="ticket-mid-left">
        <div class="ticket-mid-row"><span>Kode Booking</span><strong>{{ $order->order_code }}</strong></div>
        <div class="ticket-mid-row"><span>Jumlah Tiket</span><strong>{{ $totalQty }} tiket</strong></div>
      </div>
      <div class="ticket-stamp">TIKET VALID</div>
    </section>

    <div class="ticket-perf">
      @for($i = 0; $i < 30; $i++)
        <span></span>
      @endfor
    </div>

    <section class="ticket-bottom">
      <div class="detail-row">
        <span class="detail-label">Metode Pembayaran</span>
        <span class="detail-value">{{ $paymentMethodLabel }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Pertunjukan Reguler</span>
        <span class="detail-value wrap">{{ $ticketDetail }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Total Pembayaran</span>
        <span class="detail-value total">Rp{{ number_format($order->total_bayar, 0, ',', '.') }}</span>
      </div>

      <div class="scan-row">
        <div class="barcode-box">
          <div id="barcode"></div>
          <div class="barcode-code">{{ $order->order_code }}</div>
        </div>
        <div class="qr-box">
          <div id="qr-code"></div>
        </div>
      </div>

      <div class="ticket-actions">
        @if($order->status === 'pending')
          @if($order->gateway_checkout_url)
            <a href="{{ $order->gateway_checkout_url }}" class="ticket-action pay">Lanjutkan Pembayaran</a>
          @elseif(auth()->check() && (int) auth()->id() === (int) $order->user_id)
            <a href="{{ route('tickets.resume-payment', $order) }}" class="ticket-action pay">Lanjutkan Pembayaran</a>
          @endif
        @endif
        <a href="{{ route('home') }}" class="ticket-action home">Kembali ke Beranda</a>
      </div>
    </section>
  </article>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
  const orderCode = @json($order->order_code);
  const barcodeEl = document.getElementById('barcode');
  const chars = Array.from(orderCode).map(c => c.charCodeAt(0));

  chars.forEach((code, i) => {
    const bar = document.createElement('span');
    const width = (code % 3) + 1;
    const height = 18 + ((code + i) % 5) * 5;
    bar.style.cssText = `display:inline-block;width:${width}px;height:${height}px;background:#1f1a57;border-radius:1px;`;
    barcodeEl.appendChild(bar);
  });

  const qrEl = document.getElementById('qr-code');
  if (qrEl && window.QRCode) {
    new QRCode(qrEl, {
      text: `BOOKING:${orderCode}`,
      width: 60,
      height: 60,
      colorDark: '#1f1a57',
      colorLight: '#ffffff',
      correctLevel: QRCode.CorrectLevel.M
    });
  }
</script>
@endpush
@endsection
