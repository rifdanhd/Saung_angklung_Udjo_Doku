<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Tiket – Saung Angklung Udjo</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --coklat:    #4A2C0A;
            --emas:      #C9922A;
            --emas-muda: #F0C060;
            --hijau:     #2D5016;
            --krem:      #F5EDD8;
            --krem-tua:  #E8D8B8;
            --putih:     #FDFAF4;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: var(--putih);
            font-family: 'DM Sans', sans-serif;
            color: var(--coklat);
            min-height: 100vh;
        }

        .header {
            background: var(--coklat);
            padding: 24px;
            text-align: center;
        }
        .header h1 {
            font-family: 'Playfair Display', serif;
            color: var(--krem);
            font-size: 22px;
        }
        .header p { color: var(--krem-tua); font-size: 13px; margin-top: 4px; }

        .steps {
            display: flex;
            justify-content: center;
            background: var(--krem-tua);
        }
        .step {
            flex: 1;
            max-width: 200px;
            text-align: center;
            padding: 12px 8px;
            font-size: 12px;
            color: #9A7A50;
        }
        .step.active { background: var(--emas); color: var(--coklat); font-weight: 700; }
        .step-num { display: block; font-size: 18px; font-weight: 700; }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
        }
        @media (max-width: 640px) { .container { grid-template-columns: 1fr; } }

        .card {
            background: #fff;
            border: 1px solid var(--krem-tua);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(74,44,10,.07);
        }
        .card-header {
            background: var(--krem);
            border-bottom: 1px solid var(--krem-tua);
            padding: 16px 22px;
        }
        .card-header h2 { font-family: 'Playfair Display', serif; font-size: 18px; }
        .card-body { padding: 22px; }

        .order-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed var(--krem-tua);
            font-size: 14px;
        }
        .order-row:last-child { border: none; }
        .label { color: #7A5C30; }
        .val { font-weight: 600; }

        .total-box {
            background: var(--krem);
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: center;
        }
        .total-label { font-size: 12px; color: #7A5C30; text-transform: uppercase; }
        .total-amount { 
            display: block; 
            font-family: 'Playfair Display', serif; 
            font-size: 24px; 
            color: var(--emas); 
            margin-top: 5px;
        }

        .payment-info {
            text-align: center;
            padding: 20px 0;
        }
        .gateway-logo {
            width: 120px;
            margin-bottom: 15px;
            opacity: 0.8;
        }
        .instruction {
            font-size: 13px;
            color: #8A6830;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .btn-bayar {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--emas) 0%, #B87820 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 15px rgba(201, 146, 42, 0.3);
        }
        .btn-bayar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(201, 146, 42, 0.4);
        }

        .footer { text-align: center; padding: 24px; background: var(--coklat); color: var(--krem-tua); font-size: 12px; margin-top: 40px; }
    </style>
</head>
<body>

<header class="header">
    <h1>Saung Angklung Udjo</h1>
    <p>Gerbang Budaya Bambu Jawa Barat</p>
</header>

<div class="steps">
    <div class="step"><span class="step-num">✓</span>Pesan</div>
    <div class="step active"><span class="step-num">2</span>Bayar</div>
    <div class="step"><span class="step-num">3</span>Selesai</div>
</div>

<main class="container">
    <div class="card">
        <div class="card-header"><h2>Ringkasan Pesanan</h2></div>
        <div class="card-body">
            <div class="order-row">
                <span class="label">Nama</span>
                <span class="val">{{ $order->nama_pemesan }}</span>
            </div>
            <div class="order-row">
                <span class="label">Email</span>
                <span class="val">{{ $order->email }}</span>
            </div>
            <div class="order-row">
                <span class="label">Jumlah Tiket</span>
                <span class="val">{{ $order->total_tiket }} Tiket</span>
            </div>
            
            <div class="total-box">
                <span class="total-label">Total Pembayaran</span>
                <span class="total-amount">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2>Metode Pembayaran</h2></div>
        <div class="card-body">
            <div class="payment-info">
                <div class="gateway-logo" style="margin:0 auto 15px;display:flex;align-items:center;justify-content:center;border:1px solid var(--krem-tua);border-radius:999px;padding:10px 18px;font-weight:700;color:var(--coklat);">
                    DOKU Checkout
                </div>
                <p class="instruction">
                    Pembayaran aman dan otomatis menggunakan DOKU.<br>
                    Anda akan diarahkan ke halaman checkout DOKU untuk memilih metode pembayaran.
                </p>
                
                <button id="pay-button" class="btn-bayar">
                    BAYAR SEKARANG
                </button>
            </div>
        </div>
    </div>
</main>

<footer class="footer">
    © {{ date('Y') }} Saung Angklung Udjo — Jl. Padasuka No.118, Bandung
</footer>

<script type="text/javascript">
    const payButton = document.getElementById('pay-button');
    payButton.addEventListener('click', function () {
        const paymentUrl = @json($order->gateway_checkout_url);

        if (!paymentUrl) {
            alert('Link pembayaran DOKU belum tersedia.');
            return;
        }

        window.location.href = paymentUrl;
    });
</script>

</body>
</html>
