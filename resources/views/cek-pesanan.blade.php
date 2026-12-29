<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cek Pesanan - Sore Bakery</title>
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700;800&family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#fff8f6;color:#4a1f2b;font-family:'Poppins',Arial,sans-serif;padding:28px 4% 60px}
.bungkus{width:min(760px,100%);margin:0 auto}
a.kembali{color:#d96a8b;font-weight:700;text-decoration:none}
h1{font-family:'Playfair Display',serif;color:#7c2d42;font-size:34px;margin:16px 0 6px}
.script{font-family:'Great Vibes',cursive;color:#d16a8a;font-size:26px}
.sub{color:#8a5a68;margin:8px 0 24px;line-height:1.7}
.kartu{background:white;border:1px solid #ffe0e9;border-radius:20px;padding:24px;margin-bottom:18px;box-shadow:0 6px 18px rgba(217,106,139,.12)}
label{font-weight:700;font-size:14px;display:block;margin-bottom:8px}
.baris{display:flex;gap:10px;flex-wrap:wrap}
input{flex:1;min-width:220px;padding:14px 16px;border:1px solid #ffd0de;border-radius:999px;font-family:inherit;background:#fff8f6}
button{background:#d96a8b;color:white;border:none;padding:14px 28px;border-radius:999px;font-weight:800;cursor:pointer;font-family:inherit}
.atas{display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:10px}
.badge{background:#ffe3ec;color:#7c2d42;font-weight:700;padding:6px 14px;border-radius:999px;font-size:13px}
p{line-height:1.7;color:#6b3a49}
.langkah{display:flex;gap:8px;margin:18px 0;flex-wrap:wrap}
.langkah span{flex:1;min-width:100px;text-align:center;background:#fff0f4;color:#c08a9c;font-weight:700;font-size:13px;padding:10px 6px;border-radius:999px}
.langkah span.aktif{background:#d96a8b;color:white}
.item{display:flex;justify-content:space-between;border-top:1px solid #ffe0e9;padding:10px 0;font-size:14px}
.total{display:flex;justify-content:space-between;font-weight:800;color:#7c2d42;border-top:2px solid #ffe0e9;padding-top:12px;margin-top:4px}
.kosong{text-align:center;color:#8a5a68;line-height:1.8}
</style>
</head>
<body>
<div class="bungkus">
    <a class="kembali" href="/">← Kembali ke Beranda</a>
    <h1>Cek Pesanan 🧾</h1>
    <div class="script">Hangatnya Roti, Manisnya Hari.</div>
    <p class="sub">Masukkan nomor WhatsApp yang kamu pakai waktu pesan, nanti status pesananmu muncul di sini.</p>

    <div class="kartu">
        <form method="GET" action="{{ route('orders.track') }}">
            <label>Nomor WhatsApp</label>
            <div class="baris">
                <input name="phone" value="{{ $phone }}" required placeholder="Contoh: 081234567890">
                <button type="submit">Cek Pesanan 🔍</button>
            </div>
        </form>
    </div>

    @if ($phone !== '' && $orders->isEmpty())
        <div class="kartu kosong">
            😢 Pesanan dengan nomor <b>{{ $phone }}</b> belum ketemu.<br>
            Cek lagi nomornya, harus sama persis kayak waktu checkout ya.
        </div>
    @endif

    @foreach ($orders as $order)
        @php
            $bayar = ['cod' => '💵 COD', 'transfer' => '🏦 Transfer Bank', 'qris' => '📱 QRIS'];
            $urutan = ['baru' => 1, 'diproses' => 2, 'selesai' => 3];
            $posisi = $urutan[$order->status] ?? 0;
        @endphp
        <div class="kartu">
            <div class="atas">
                <b>Pesanan #{{ $order->id }} - {{ $order->customer_name }}</b>
                <span class="badge">{{ ucfirst($order->status) }}</span>
            </div>
            <p>🕐 {{ $order->created_at->format('d-m-Y H:i') }}<br>
            📍 {{ $order->address }}<br>
            💳 {{ $bayar[$order->payment_method] ?? $order->payment_method }}
            @if ($order->note)<br>📝 {{ $order->note }}@endif</p>

            @if ($order->status === 'dibatalkan')
                <div class="langkah"><span class="aktif">❌ Pesanan Dibatalkan</span></div>
            @else
                <div class="langkah">
                    <span class="{{ $posisi >= 1 ? 'aktif' : '' }}">🧾 Pesanan Masuk</span>
                    <span class="{{ $posisi >= 2 ? 'aktif' : '' }}">🥐 Sedang Diproses</span>
                    <span class="{{ $posisi >= 3 ? 'aktif' : '' }}">✅ Selesai</span>
                </div>
            @endif

            @foreach ($order->items as $item)
                <div class="item">
                    <span>{{ $item->product_name }} × {{ $item->qty }}</span>
                    <span>Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</span>
                </div>
            @endforeach

            <div class="total"><span>Total</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
        </div>
    @endforeach
</div>
</body>
</html>