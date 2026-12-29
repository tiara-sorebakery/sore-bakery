<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sore Bakery</title>
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:ital,wght@0,700;0,800;1,600&family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{background:#fff8f6;color:#4a1f2b;font-family:'Poppins',Arial,sans-serif}
header{display:flex;justify-content:space-between;align-items:center;padding:12px 4%;background:#fff8f6;position:sticky;top:0;z-index:10}
.logo{display:flex;gap:10px;align-items:center;font-family:'Playfair Display',serif;font-weight:800;font-size:21px;color:#7c2d42;letter-spacing:1px}
.logo .ikon{font-size:34px}
.logo small{display:block;font-family:'Great Vibes',cursive;font-size:18px;color:#d16a8a;letter-spacing:0}
nav{display:flex;gap:18px;align-items:center}
nav a{text-decoration:none;color:#4a1f2b;font-weight:600;font-size:14px;white-space:nowrap}
nav a.aktif{background:#d96a8b;color:white;padding:9px 24px;border-radius:999px}
.keranjang-atas{position:relative;font-size:24px;cursor:pointer;background:none;border:none}
.keranjang-atas b{position:absolute;top:-8px;right:-12px;background:#d96a8b;color:white;font-size:11px;width:20px;height:20px;border-radius:50%;display:flex;align-items:center;justify-content:center}
.btn-login{background:#d96a8b;color:white;padding:10px 22px;border-radius:999px;border:none;font-weight:700;font-family:inherit;font-size:15px;cursor:pointer}
.sukses{width:min(1150px,94%);margin:14px auto 0;background:#e3f7e8;color:#22703c;border-radius:14px;padding:14px 18px;font-weight:600;text-align:center}
.gagal{width:min(1150px,94%);margin:14px auto 0;background:#fde8e8;color:#a33;border-radius:14px;padding:14px 18px;font-weight:600;text-align:center}
.hero{width:min(1050px,94%);margin:6px auto;border-radius:26px;overflow:hidden;position:relative;background:#ffe3ec}
.hero img{width:100%;height:auto;display:block}
.hero .klik-produk{position:absolute;left:3%;bottom:3%;width:24%;height:13%;border-radius:999px;cursor:pointer}
.fitur{width:min(1150px,94%);margin:22px auto 6px;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}
.fitur>div{display:flex;gap:14px;align-items:center;background:white;border:1px solid #ffe0e9;border-radius:16px;padding:15px 18px}
.fitur .ikon{background:#ffe3ec;width:50px;height:50px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0}
.fitur p{font-size:13px;color:#a06a7a}
.katalog{width:min(1150px,94%);margin:0 auto;text-align:center;padding:34px 0 60px;scroll-margin-top:90px}
.katalog h2,.tentang h2,.kontak h2{font-family:'Playfair Display',serif;font-size:38px;color:#7c2d42}
.katalog h2 span,.tentang h2 span,.kontak h2 span{color:#e58aa9;font-size:26px}
.katalog>p{color:#8a5a68;margin:10px 0 24px}
.cats{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-bottom:30px}
.cat{background:#ffe3ec;color:#7c2d42;padding:10px 28px;border-radius:999px;font-weight:700;cursor:pointer;border:none;font-family:inherit;font-size:15px}
.cat.aktif{background:#d96a8b;color:white}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:22px;text-align:left}
.card{background:white;border-radius:20px;overflow:hidden;border:1px solid #ffe0e9;box-shadow:0 6px 18px rgba(217,106,139,.14)}
.card .foto{height:210px;position:relative;overflow:hidden}
.card .foto img{width:100%;height:150%;object-fit:cover;object-position:center 30%;display:block}
.label{position:absolute;top:0;left:0;background:#d96a8b;color:white;font-weight:700;font-size:14px;padding:8px 16px;border-radius:0 0 16px 0;z-index:2}
.card .isi{padding:18px}
.card h3{font-size:19px}
.card .desc{font-size:14px;color:#8a5a68;margin:6px 0 18px;min-height:42px;line-height:1.5}
.bawah{display:flex;justify-content:space-between;align-items:center}
.harga{font-weight:800;color:#d96a8b;font-size:18px}
.tambah{background:#d96a8b;color:white;border:none;width:46px;height:42px;border-radius:12px;font-size:19px;cursor:pointer}
.kosong{display:none;color:#8a5a68;padding:30px}
.tentang{width:min(900px,94%);margin:0 auto;text-align:center;padding:30px 0 50px;scroll-margin-top:90px}
.tentang p{color:#8a5a68;line-height:1.9;margin-top:16px}
.tentang .script{font-family:'Great Vibes',cursive;font-size:34px;color:#d16a8a;margin-top:18px}
.kontak{width:min(900px,94%);margin:0 auto;text-align:center;padding:20px 0 70px;scroll-margin-top:90px}
.kontak .kotak{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-top:28px}
.kontak .kotak>div{background:white;border:1px solid #ffe0e9;border-radius:18px;padding:24px}
.kontak .kotak .ikon{font-size:32px}
.kontak .kotak p{color:#8a5a68;font-size:14px;margin-top:6px;line-height:1.7}
footer{background:#7c2d42;color:#ffd9e5;text-align:center;padding:34px 20px}
footer b{font-family:'Playfair Display',serif;color:white;letter-spacing:1px}
footer p{font-size:14px;margin-top:8px}
.panel{position:fixed;top:0;right:-380px;width:min(360px,90vw);height:100%;background:white;z-index:50;box-shadow:-8px 0 30px rgba(0,0,0,.15);transition:.3s;padding:24px;overflow:auto}
.panel.buka{right:0}
.panel h3{font-family:'Playfair Display',serif;color:#7c2d42;font-size:24px;margin-bottom:18px}
.tutup{float:right;background:#ffe3ec;border:none;width:36px;height:36px;border-radius:50%;font-size:17px;cursor:pointer}
.item{display:flex;justify-content:space-between;gap:10px;padding:12px 0;border-bottom:1px solid #ffe0e9;font-size:14px}
.item button{background:none;border:none;color:#d96a8b;font-weight:800;cursor:pointer;font-size:16px}
.qty{display:flex;gap:10px;align-items:center;margin-top:6px}
.qty button{background:#ffe3ec;width:28px;height:28px;border-radius:50%}
.total{display:flex;justify-content:space-between;font-weight:800;font-size:18px;margin:20px 0;color:#7c2d42}
.form-checkout label{font-weight:700;font-size:14px;display:block;margin-bottom:6px}
.form-checkout input,.form-checkout textarea,.form-checkout select{width:100%;padding:12px 14px;border:1px solid #ffd0de;border-radius:12px;margin-bottom:14px;font-family:inherit;background:#fff8f6}
.checkout{width:100%;background:#d96a8b;color:white;border:none;padding:15px;border-radius:999px;font-weight:800;font-size:16px;cursor:pointer}
@media(max-width:800px){nav a{display:none}}
</style>
</head>
<body>
<header>
    <div class="logo"><span class="ikon">🥐</span><div>SORE BAKERY<small>Hangatnya Roti, Manisnya Hari.</small></div></div>
    <nav>
        <a href="#" class="aktif">Home</a>
        <a href="#katalog">Katalog Produk</a>
        <a href="#tentang">Tentang Kami</a>
        <a href="#kontak">Kontak</a>
        <a href="{{ route('orders.track') }}">Cek Pesanan</a>
        <button class="keranjang-atas" id="bukaKeranjang">🛒<b id="jumlah">0</b></button>
        <a href="/admin/login" class="btn-login">👤 Login</a>
    </nav>
</header>

@if (session('success'))
    <div class="sukses">✅ {{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="gagal">⚠️ {{ session('error') }}</div>
@endif

<section class="hero">
    <img src="{{ asset('images/hero.jpeg') }}" alt="Sore Bakery">
    <a href="#katalog" class="klik-produk" aria-label="Lihat Produk"></a>
</section>

<section class="fitur">
    <div><span class="ikon">🚚</span><div><h4>Pengiriman Cepat</h4><p>Same day area kota</p></div></div>
    <div><span class="ikon">🌿</span><div><h4>Bahan Berkualitas</h4><p>Segar dan pilihan terbaik</p></div></div>
    <div><span class="ikon">♡</span><div><h4>Dibuat Setiap Hari</h4><p><i>Freshly baked daily</i></p></div></div>
    <div><span class="ikon">🏷</span><div><h4>Harga Bersahabat</h4><p>Rasa premium, harga hemat</p></div></div>
</section>

<section class="katalog" id="katalog">
    <h2><span>✦</span> Katalog Produk <span>✦</span></h2>
    <p>Pilih aneka roti, pastry, donat, dan dessert kesukaanmu di sini.</p>
    <div class="cats">
        <button class="cat aktif" data-filter="semua">Semua</button>
        @foreach ($categories as $category)
            <button class="cat" data-filter="{{ $category->id }}">{{ $category->name }}</button>
        @endforeach
    </div>
    <div class="grid">
        @foreach ($products as $product)
            @php
                $foto = [
                    'roti-cokelat' => asset('images/roti-cokelat.jpeg'),
                    'croissant-butter' => asset('images/croissant.jpeg'),
                    'donat-strawberry' => asset('images/donat.jpeg'),
                    'tiramisu-cup' => asset('images/tiramisu.jpeg'),
                ];
                $label = [
                    'roti-cokelat' => '🔥 Best Seller',
                    'croissant-butter' => '✨ Popular',
                    'tiramisu-cup' => '⭐ New',
                ];
            @endphp
            <div class="card" data-category="{{ $product->category_id }}">
                <div class="foto">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : ($foto[$product->slug] ?? $foto['roti-cokelat']) }}" alt="{{ $product->name }}">
                    @if (isset($label[$product->slug]))
                        <span class="label">{{ $label[$product->slug] }}</span>
                    @endif
                </div>
                <div class="isi">
                    <h3>{{ $product->name }}</h3>
                    <p class="desc">{{ $product->description }}</p>
                    <div class="bawah">
                        <span class="harga">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <button class="tambah" data-id="{{ $product->id }}" data-nama="{{ $product->name }}" data-harga="{{ $product->price }}">🛒</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <p class="kosong" id="kosong">Belum ada produk di kategori ini.</p>
</section>

<section class="tentang" id="tentang">
    <h2><span>✦</span> Tentang Kami <span>✦</span></h2>
    <p>Sore Bakery adalah toko roti yang menghadirkan aneka roti, pastry, donat, dan dessert yang dibuat segar setiap hari. Kami menggunakan bahan-bahan berkualitas pilihan agar setiap gigitan terasa hangat, lembut, dan manis, seperti sore yang menyenangkan.</p>
    <p class="script">Hangatnya Roti, Manisnya Hari.</p>
</section>

<section class="kontak" id="kontak">
    <h2><span>✦</span> Kontak <span>✦</span></h2>
    <div class="kotak">
        <div><div class="ikon">📍</div><h4>Alamat</h4><p>Jl. Mawar No. 12<br>Surabaya, Jawa Timur</p></div>
        <div><div class="ikon">📱</div><h4>WhatsApp</h4><p>0812-3456-7890<br>Fast respon setiap hari</p></div>
        <div><div class="ikon">🕐</div><h4>Jam Buka</h4><p>Senin - Minggu<br>07.00 - 21.00 WIB</p></div>
    </div>
</section>

<footer>
    <b>SORE BAKERY</b>
    <p>Hangatnya Roti, Manisnya Hari. © {{ date('Y') }} Sore Bakery</p>
</footer>

<aside class="panel" id="panel">
    <button class="tutup" id="tutupKeranjang">✕</button>
    <h3>Keranjang Kamu 🛍</h3>
    <div id="daftar"><p style="color:#8a5a68">Keranjang masih kosong.</p></div>
    <div class="total"><span>Total</span><span id="total">Rp 0</span></div>

    <form class="form-checkout" id="formCheckout" method="POST" action="{{ route('checkout.store') }}">
        @csrf
        <input type="hidden" name="items" id="items">
        <label>Nama</label>
        <input name="customer_name" required placeholder="Nama kamu">
        <label>Nomor WhatsApp</label>
        <input name="phone" required placeholder="08xxxxxxxxxx">
        <label>Alamat</label>
        <textarea name="address" rows="2" required placeholder="Alamat pengiriman"></textarea>
        <label>Pembayaran</label>
        <select name="payment_method" required>
            <option value="cod">💵 COD (bayar di tempat)</option>
            <option value="transfer">🏦 Transfer Bank</option>
            <option value="qris">📱 QRIS</option>
        </select>
        <label>Catatan (boleh kosong)</label>
        <textarea name="note" rows="2" placeholder="Contoh: jangan terlalu manis"></textarea>
        <button class="checkout" type="submit">Kirim Pesanan 🥐</button>
    </form>
</aside>

<script>
var keranjang = [];
function rupiah(angka){ return 'Rp ' + angka.toLocaleString('id-ID'); }
function tampilkan(){
    var daftar = document.getElementById('daftar');
    var total = 0;
    var jumlah = 0;
    keranjang.forEach(function(item){ jumlah += item.qty; });
    document.getElementById('jumlah').textContent = jumlah;
    if(keranjang.length === 0){
        daftar.innerHTML = '<p style="color:#8a5a68">Keranjang masih kosong.</p>';
    } else {
        daftar.innerHTML = '';
        keranjang.forEach(function(item, i){
            total += item.harga * item.qty;
            daftar.innerHTML += '<div class="item"><span>' + item.nama + '<br><b style="color:#d96a8b">' + rupiah(item.harga * item.qty) + '</b><span class="qty"><button type="button" onclick="ubah(' + i + ',-1)">−</button><b>' + item.qty + '</b><button type="button" onclick="ubah(' + i + ',1)">+</button></span></span><button type="button" onclick="hapus(' + i + ')">✕</button></div>';
        });
    }
    document.getElementById('total').textContent = rupiah(total);
}
function hapus(i){ keranjang.splice(i, 1); tampilkan(); }
function ubah(i, selisih){
    keranjang[i].qty += selisih;
    if(keranjang[i].qty < 1){ keranjang.splice(i, 1); }
    tampilkan();
}
document.querySelectorAll('.tambah').forEach(function(tombol){
    tombol.addEventListener('click', function(){
        var ada = keranjang.find(function(item){ return item.id === tombol.dataset.id; });
        if(ada){ ada.qty++; }
        else { keranjang.push({ id: tombol.dataset.id, nama: tombol.dataset.nama, harga: parseInt(tombol.dataset.harga), qty: 1 }); }
        tampilkan();
        document.getElementById('panel').classList.add('buka');
    });
});
document.getElementById('bukaKeranjang').addEventListener('click', function(){
    document.getElementById('panel').classList.add('buka');
});
document.getElementById('tutupKeranjang').addEventListener('click', function(){
    document.getElementById('panel').classList.remove('buka');
});
document.getElementById('formCheckout').addEventListener('submit', function(e){
    if(keranjang.length === 0){
        e.preventDefault();
        alert('Keranjang masih kosong, pilih produk dulu ya.');
        return;
    }
    document.getElementById('items').value = JSON.stringify(keranjang.map(function(item){
        return { id: item.id, qty: item.qty };
    }));
});
document.querySelectorAll('.cat').forEach(function(tombol){
    tombol.addEventListener('click', function(){
        document.querySelectorAll('.cat').forEach(function(t){ t.classList.remove('aktif'); });
        tombol.classList.add('aktif');
        var filter = tombol.dataset.filter;
        var ada = 0;
        document.querySelectorAll('.card').forEach(function(card){
            if(filter === 'semua' || card.dataset.category === filter){
                card.style.display = '';
                ada++;
            } else {
                card.style.display = 'none';
            }
        });
        document.getElementById('kosong').style.display = ada === 0 ? 'block' : 'none';
    });
});
</script>
</body>
</html>