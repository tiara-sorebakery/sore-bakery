<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pesanan Masuk - Sore Bakery</title>
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700;800&family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#fff0f4;color:#4a1f2b;font-family:'Poppins',Arial,sans-serif}
header{display:flex;justify-content:space-between;align-items:center;padding:14px 4%;background:white;border-bottom:2px solid #f0a8c0;position:sticky;top:0;z-index:10}
.logo{font-family:'Playfair Display',serif;font-weight:800;color:#7c2d42;font-size:20px;line-height:1.1}
.logo small{display:block;font-family:'Great Vibes',cursive;color:#d16a8a;font-size:19px;font-weight:400}
header a{background:#ffc9da;color:#7c2d42;text-decoration:none;font-weight:700;font-size:14px;padding:10px 20px;border-radius:999px}
main{width:min(950px,94%);margin:28px auto 60px}
h1{font-family:'Playfair Display',serif;color:#7c2d42;font-size:32px}
.sub{color:#6b3a49;margin:4px 0 22px}
.sukses{background:#e3f7e8;color:#22703c;border-radius:14px;padding:14px 18px;margin-bottom:20px;font-weight:600}
.stat{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:16px;margin-bottom:26px}
.stat .kotak{border-radius:20px;padding:18px 20px;box-shadow:0 8px 20px rgba(217,106,139,.35);display:flex;align-items:center;gap:14px;color:white}
.stat .kotak:nth-child(1){background:linear-gradient(135deg,#c94f78,#e75480)}
.stat .kotak:nth-child(2){background:linear-gradient(135deg,#d96a8b,#f08cae)}
.stat .kotak:nth-child(3){background:linear-gradient(135deg,#b8577d,#d67ba0)}
.stat .kotak:nth-child(4){background:linear-gradient(135deg,#e8836b,#f5a08c)}
.stat .ikon{font-size:28px;background:rgba(255,255,255,.28);width:54px;height:54px;border-radius:16px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.stat .angka{font-size:26px;font-weight:800;line-height:1}
.stat .label{font-size:12px;margin-top:4px;font-weight:700}
.card{background:white;border:2px solid #f0a8c0;border-radius:20px;padding:24px;margin-bottom:18px;box-shadow:0 6px 18px rgba(217,106,139,.25)}
.atas{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:12px}
.atas b{color:#7c2d42;font-size:18px}
.badge{font-weight:800;padding:6px 16px;border-radius:999px;font-size:13px}
.badge.baru{background:#ffc9da;color:#8f2447}
.badge.diproses{background:#ffe3b3;color:#8a5a00}
.badge.selesai{background:#c8f0d8;color:#1d6b3d}
.badge.dibatalkan{background:#f3c2c2;color:#8f1d1d}
p{line-height:1.8;color:#6b3a49;font-size:14px}
.item{display:flex;justify-content:space-between;border-top:1px solid #ffc9da;padding:10px 0;font-size:14px}
.total{display:flex;justify-content:space-between;font-weight:800;color:#7c2d42;border-top:2px solid #f0a8c0;padding-top:12px;margin-top:4px;font-size:17px}
.total span:last-child{color:#c94f78}
.aksi{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px;align-items:center}
.aksi form{display:flex;gap:8px;align-items:center}
select{padding:10px 14px;border:2px solid #e88cae;border-radius:999px;font-family:inherit;background:#fff0f4;font-weight:600;color:#4a1f2b}
button{background:linear-gradient(135deg,#c94f78,#e75480);color:white;border:none;padding:11px 20px;border-radius:999px;font-weight:700;cursor:pointer;font-family:inherit}
button.hapus{background:#fde8e8;color:#c0392b}
a.wa{background:#25d366;color:white;text-decoration:none;padding:11px 20px;border-radius:999px;font-weight:700}
.kosong{text-align:center;color:#6b3a49;padding:50px;background:white;border-radius:20px;border:2px solid #f0a8c0;font-size:17px}
</style>
</head>
<body>
<header>
    <div class="logo">🥐 SORE BAKERY<small>Pesanan Masuk</small></div>
    <a href="/admin">← Kembali ke Dashboard</a>
</header>

<main>
    <h1>Pesanan Masuk 🧾</h1>
    <p class="sub">Semua pesanan dari pembeli terkumpul di sini.</p>

    @if (session('success'))
        <div class="sukses">✅ {{ session('success') }}</div>
    @endif

    <div class="stat">
        <div class="kotak"><div class="ikon">🧾</div><div><div class="angka">{{ $orders->count() }}</div><div class="label">Total Pesanan</div></div></div>
        <div class="kotak"><div class="ikon">🆕</div><div><div class="angka">{{ $orders->where('status', 'baru')->count() }}</div><div class="label">Baru</div></div></div>
        <div class="kotak"><div class="ikon">🥐</div><div><div class="angka">{{ $orders->where('status', 'diproses')->count() }}</div><div class="label">Diproses</div></div></div>
        <div class="kotak"><div class="ikon">✅</div><div><div class="angka">{{ $orders->where('status', 'selesai')->count() }}</div><div class="label">Selesai</div></div></div>
    </div>

    @forelse ($orders as $order)
        @php
            $bayar = ['cod' => '💵 COD', 'transfer' => '🏦 Transfer Bank', 'qris' => '📱 QRIS'];
            $nomor = preg_replace('/[^0-9]/', '', $order->phone);
            if (str_starts_with($nomor, '0')) {
                $nomor = '62' . substr($nomor, 1);
            }
            $pesan = urlencode('Halo ' . $order->customer_name . ', pesanan kamu di Sore Bakery (total Rp ' . number_format($order->total, 0, ',', '.') . ') sedang kami proses ya 🥐');
        @endphp
        <div class="card">
            <div class="atas">
                <b>#{{ $order->id }} - {{ $order->customer_name }}</b>
                <span class="badge {{ $order->status }}">{{ ucfirst($order->status) }}</span>
            </div>
            <p>📱 {{ $order->phone }}<br>📍 {{ $order->address }}
            <br>💳 {{ $bayar[$order->payment_method] ?? $order->payment_method }}
            @if ($order->note)<br>📝 {{ $order->note }}@endif
            <br>🕐 {{ $order->created_at->format('d-m-Y H:i') }}</p>

            <div style="margin-top:12px">
                @foreach ($order->items as $item)
                    <div class="item">
                        <span>{{ $item->product_name }} × {{ $item->qty }}</span>
                        <span>Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="total"><span>Total</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>

            <div class="aksi">
                <a class="wa" href="https://wa.me/{{ $nomor }}?text={{ $pesan }}" target="_blank">💬 Chat WA Pembeli</a>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                    @csrf
                    @method('PATCH')
                    <select name="status">
                        <option value="baru" @selected($order->status === 'baru')>Baru</option>
                        <option value="diproses" @selected($order->status === 'diproses')>Diproses</option>
                        <option value="selesai" @selected($order->status === 'selesai')>Selesai</option>
                        <option value="dibatalkan" @selected($order->status === 'dibatalkan')>Dibatalkan</option>
                    </select>
                    <button type="submit">Ubah Status</button>
                </form>
                <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" onsubmit="return confirm('Hapus pesanan ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="hapus" type="submit">🗑 Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <div class="kosong">😢 Belum ada pesanan masuk.</div>
    @endforelse
</main>
</body>
</html>