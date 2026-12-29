<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - Sore Bakery</title>
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700;800&family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#fff0f4;color:#4a1f2b;font-family:'Poppins',Arial,sans-serif}
header{display:flex;justify-content:space-between;align-items:center;padding:14px 4%;background:white;border-bottom:3px solid #e75480;position:sticky;top:0;z-index:10}
.logo{font-family:'Playfair Display',serif;font-weight:800;color:#7c2d42;font-size:20px;line-height:1.1}
.logo small{display:block;font-family:'Great Vibes',cursive;color:#d16a8a;font-size:19px;font-weight:400}
.kanan{display:flex;gap:12px;align-items:center}
.kanan a{color:#7c2d42;text-decoration:none;font-weight:700;font-size:14px}
.kanan a.pesanan{background:#ffc9da;padding:10px 20px;border-radius:999px}
.logout{background:#d96a8b;color:white;border:none;padding:10px 22px;border-radius:999px;font-weight:700;cursor:pointer;font-family:inherit}
main{width:min(1150px,94%);margin:28px auto 60px}
h1{font-family:'Playfair Display',serif;color:#7c2d42;font-size:32px}
.sub{color:#6b3a49;margin:4px 0 22px}
.sukses{background:#e3f7e8;color:#22703c;border-radius:14px;padding:14px 18px;margin-bottom:20px;font-weight:600}
.stat{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:26px}
.stat .kotak{border-radius:20px;padding:20px 22px;box-shadow:0 8px 20px rgba(217,106,139,.35);display:flex;align-items:center;gap:16px;color:white;border:3px solid rgba(255,255,255,.65)}
.stat .kotak:nth-child(1){background:linear-gradient(135deg,#c94f78,#e75480)}
.stat .kotak:nth-child(2){background:linear-gradient(135deg,#d96a8b,#f08cae)}
.stat .kotak:nth-child(3){background:linear-gradient(135deg,#b8577d,#d67ba0)}
.stat .kotak:nth-child(4){background:linear-gradient(135deg,#e8836b,#f5a08c)}
.stat .ikon{font-size:34px;background:rgba(255,255,255,.28);width:62px;height:62px;border-radius:18px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.stat .angka{font-size:30px;font-weight:800;line-height:1;color:white}
.stat .label{font-size:13px;margin-top:4px;font-weight:700;color:rgba(255,255,255,.95)}
.laporan{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:26px}
.laporan .kotak{background:white;border:3px solid #e75480;border-radius:20px;padding:20px 22px;box-shadow:0 6px 18px rgba(217,106,139,.35)}
.laporan .label{color:#6b3a49;font-size:13px;font-weight:700}
.laporan .uang{color:#c94f78;font-size:26px;font-weight:800;margin-top:6px}
.laporan .ket2{color:#6b3a49;font-size:12px;margin-top:4px}
.judul-bagian{font-family:'Playfair Display',serif;color:#7c2d42;font-size:24px;margin-bottom:14px}
.duakolom{display:grid;grid-template-columns:1fr 2fr;gap:26px;align-items:start}
.kartu{background:white;border:3px solid #e75480;border-radius:20px;padding:26px;margin-bottom:26px;box-shadow:0 6px 18px rgba(217,106,139,.35)}
.kartu h2{color:#7c2d42;font-size:20px;margin-bottom:6px}
.kartu .ket{color:#6b3a49;font-size:13px;margin-bottom:18px}
.form{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px}
label{font-weight:700;font-size:13px;display:block;margin-bottom:6px}
input,select,textarea{width:100%;padding:11px 14px;border:3px solid #d96a8b;border-radius:12px;font-family:inherit;background:#fff0f4;font-size:14px;color:#4a1f2b}
input:focus,select:focus,textarea:focus{outline:3px solid #f0a8c0;border-color:#c94f78;background:white}
textarea{resize:vertical}
.lebar{grid-column:1/-1}
.cek{display:flex;gap:8px;align-items:center;font-weight:600;font-size:14px}
.cek input{width:auto}
.simpan{background:#d96a8b;color:white;border:none;padding:13px 28px;border-radius:999px;font-weight:800;cursor:pointer;font-family:inherit}
.simpan:hover{background:#c2547a}
.chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:18px}
.chip{background:#ffd9e5;color:#7c2d42;padding:6px 14px;border-radius:999px;font-size:13px;font-weight:700;border:2px solid #e88cae}
table{width:100%;border-collapse:collapse;font-size:14px}
th{text-align:left;color:#7c2d42;padding:12px;border-bottom:3px solid #e75480;background:#fff0f4}
td{padding:14px 12px;border-bottom:2px solid #f0a8c0;vertical-align:top}
tr:hover td{background:#fff7f9}
.harga{color:#d96a8b;font-weight:800;white-space:nowrap}
.badge{background:#ffc9da;color:#7c2d42;padding:4px 12px;border-radius:999px;font-size:12px;font-weight:700;white-space:nowrap}
.sedia{color:#22703c;font-weight:700;white-space:nowrap}
.habis{color:#c0392b;font-weight:700;white-space:nowrap}
details{margin-top:8px}
summary{display:none}
.hapus{background:#fde8e8;border:none;color:#c0392b;font-weight:700;cursor:pointer;font-family:inherit;padding:7px 14px;border-radius:999px}
.edit{background:#fff3d6;border:none;color:#9a6200;font-weight:700;cursor:pointer;font-family:inherit;padding:7px 14px;border-radius:999px}
.aksi{display:flex;gap:8px;align-items:center;white-space:nowrap}
@media(max-width:900px){.duakolom{grid-template-columns:1fr}.bungkus{overflow-x:auto}.kanan a.web{display:none}}
</style>
</head>
<body>
<header>
    <div class="logo">🥐 SORE BAKERY<small>Dashboard Admin</small></div>
    <div class="kanan">
        <a href="{{ route('admin.orders.index') }}" class="pesanan">🧾 Pesanan Masuk</a>
        <a href="{{ route('home') }}" class="web">Lihat Website</a>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="logout" type="submit">Logout</button>
        </form>
    </div>
</header>

<main>
    <h1>Halo, {{ auth()->user()->name }} 👋</h1>
    <p class="sub">Selamat datang di dapur Sore Bakery. Kelola produk & kategorimu di sini ya.</p>

    @if (session('success'))
        <div class="sukses">✅ {{ session('success') }}</div>
    @endif

    <div class="stat">
        <div class="kotak">
            <div class="ikon">🍰</div>
            <div><div class="angka">{{ $products->count() }}</div><div class="label">Total Produk</div></div>
        </div>
        <div class="kotak">
            <div class="ikon">🏷️</div>
            <div><div class="angka">{{ $categories->count() }}</div><div class="label">Total Kategori</div></div>
        </div>
        <div class="kotak">
            <div class="ikon">✅</div>
            <div><div class="angka">{{ $products->where('is_available', true)->count() }}</div><div class="label">Produk Tersedia</div></div>
        </div>
        <div class="kotak">
            <div class="ikon">📦</div>
            <div><div class="angka">{{ $products->sum('stock') }}</div><div class="label">Total Stok</div></div>
        </div>
    </div>

    @php
        $selesai = \App\Models\Order::where('status', 'selesai');
        $hariIni = (clone $selesai)->whereDate('created_at', today())->sum('total');
        $bulanIni = (clone $selesai)->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total');
        $totalSemua = (clone $selesai)->sum('total');
        $jumlahSelesai = (clone $selesai)->count();
        $pesananBaru = \App\Models\Order::where('status', 'baru')->count();
    @endphp

    <h2 class="judul-bagian">📊 Laporan Penjualan</h2>
    <div class="laporan">
        <div class="kotak">
            <div class="label">💰 Pemasukan Hari Ini</div>
            <div class="uang">Rp {{ number_format($hariIni, 0, ',', '.') }}</div>
            <div class="ket2">Dari pesanan selesai hari ini</div>
        </div>
        <div class="kotak">
            <div class="label">🗓️ Pemasukan Bulan Ini</div>
            <div class="uang">Rp {{ number_format($bulanIni, 0, ',', '.') }}</div>
            <div class="ket2">Dari pesanan selesai bulan ini</div>
        </div>
        <div class="kotak">
            <div class="label">🏆 Total Pemasukan</div>
            <div class="uang">Rp {{ number_format($totalSemua, 0, ',', '.') }}</div>
            <div class="ket2">Semua pesanan selesai</div>
        </div>
        <div class="kotak">
            <div class="label">🧾 Pesanan</div>
            <div class="uang">{{ $jumlahSelesai }} selesai</div>
            <div class="ket2">{{ $pesananBaru }} pesanan baru menunggu diproses</div>
        </div>
    </div>

    <div class="duakolom">
        <section class="kartu">
            <h2>🏷️ Tambah Kategori</h2>
            <p class="ket">Contoh: Roti, Cake, Kue Kering, Minuman</p>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <label>Nama Kategori</label>
                <input name="name" required placeholder="Contoh: Kue Kering" style="margin-bottom:14px">
                <button class="simpan" type="submit">Simpan Kategori</button>
            </form>
            <div class="chips">
                @foreach ($categories as $category)
                    <span class="chip">{{ $category->name }}</span>
                @endforeach
            </div>
        </section>

        <section class="kartu">
            <h2>➕ Tambah Produk</h2>
            <p class="ket">Produk baru langsung muncul di halaman depan toko.</p>
            <form class="form" method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                @csrf
                <div>
                    <label>Nama Produk</label>
                    <input name="name" required placeholder="Contoh: Roti Keju">
                </div>
                <div>
                    <label>Kategori</label>
                    <select name="category_id" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Harga (Rp)</label>
                    <input type="number" name="price" min="0" required placeholder="12000">
                </div>
                <div>
                    <label>Stok</label>
                    <input type="number" name="stock" min="0" required placeholder="20">
                </div>
                <div class="lebar">
                    <label>Deskripsi</label>
                    <textarea name="description" rows="2" placeholder="Deskripsi produk"></textarea>
                </div>
                <div>
                    <label>Foto Produk</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                <label class="cek"><input type="checkbox" name="is_available" value="1" checked> Produk tersedia</label>
                <div class="lebar">
                    <button class="simpan" type="submit">Simpan Produk</button>
                </div>
            </form>
        </section>
    </div>

    <section class="kartu">
        <h2>📋 Daftar Produk</h2>
        <p class="ket">Klik Edit buat ubah harga, stok, atau foto produk.</p>
        <div class="bungkus">
        <table>
            <tr>
                <th>Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @foreach ($products as $product)
                <tr>
                    <td>
                        <b>{{ $product->name }}</b><br>
                        <span style="color:#6b3a49">{{ $product->description }}</span>
                        <details>
                            <summary>✏️ Edit produk</summary>
                            <form class="form" style="margin-top:14px" method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div>
                                    <label>Nama</label>
                                    <input name="name" value="{{ $product->name }}" required>
                                </div>
                                <div>
                                    <label>Kategori</label>
                                    <select name="category_id" required>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" @selected($product->category_id == $category->id)>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label>Harga</label>
                                    <input type="number" name="price" value="{{ $product->price }}" min="0" required>
                                </div>
                                <div>
                                    <label>Stok</label>
                                    <input type="number" name="stock" value="{{ $product->stock }}" min="0" required>
                                </div>
                                <div class="lebar">
                                    <label>Deskripsi</label>
                                    <textarea name="description" rows="2">{{ $product->description }}</textarea>
                                </div>
                                <div>
                                    <label>Ganti Foto</label>
                                    <input type="file" name="image" accept="image/*">
                                </div>
                                <label class="cek"><input type="checkbox" name="is_available" value="1" @checked($product->is_available)> Tersedia</label>
                                <div class="lebar">
                                    <button class="simpan" type="submit">Simpan Perubahan</button>
                                </div>
                            </form>
                        </details>
                    </td>
                    <td><span class="badge">{{ $product->category->name ?? '-' }}</span></td>
                    <td class="harga">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{!! $product->is_available ? '<span class="sedia">✅ Tersedia</span>' : '<span class="habis">❌ Habis</span>' !!}</td>
                    <td>
                        <div class="aksi">
                            <button class="edit" type="button" onclick="let d=this.closest('tr').querySelector('details');d.open=!d.open">✏️ Edit</button>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="hapus" type="submit">🗑 Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </table>
        </div>
    </section>
</main>
</body>
</html>