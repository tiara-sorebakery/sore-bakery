<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin - Sore Bakery</title>
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700;800&family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:linear-gradient(135deg,#ffd9e5,#fff0f4 55%,#ffc9da);color:#4a1f2b;font-family:'Poppins',Arial,sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.kotak{background:white;width:min(400px,100%);border:2px solid #f0a8c0;border-radius:26px;padding:40px 36px;text-align:center;box-shadow:0 16px 40px rgba(217,106,139,.35)}
.ikon{font-size:52px;background:#ffd9e5;width:88px;height:88px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto}
h1{font-family:'Playfair Display',serif;color:#7c2d42;font-size:30px;margin-top:14px}
.script{font-family:'Great Vibes',cursive;color:#d16a8a;font-size:28px;margin-bottom:24px}
.error{background:#ffc9da;color:#8f2447;border-radius:12px;padding:12px;font-size:14px;margin-bottom:16px;font-weight:600}
label{display:block;text-align:left;font-weight:700;font-size:14px;margin-bottom:6px}
input{width:100%;padding:14px 18px;border:2px solid #e88cae;border-radius:14px;margin-bottom:16px;font-family:inherit;font-size:15px;background:#fff0f4;color:#4a1f2b}
input:focus{outline:2px solid #d96a8b;border-color:#d96a8b;background:white}
button{width:100%;background:linear-gradient(135deg,#c94f78,#e75480);color:white;border:none;padding:15px;border-radius:999px;font-weight:800;font-size:16px;cursor:pointer;font-family:inherit;box-shadow:0 8px 18px rgba(217,106,139,.4)}
button:hover{opacity:.92}
.bawah{margin-top:20px;font-size:14px;color:#6b3a49}
.bawah a{color:#c94f78;font-weight:800;text-decoration:none}
.kembali{display:inline-block;margin-top:14px;color:#6b3a49;text-decoration:none;font-size:14px;font-weight:600}
</style>
</head>
<body>
<div class="kotak">
    <div class="ikon">🥐</div>
    <h1>Login Admin</h1>
    <p class="script">Sore Bakery</p>

    @if ($errors->any())
        <div class="error">⚠️ {{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.authenticate') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@sorebakery.com" required>
        <label>Password</label>
        <input type="password" name="password" placeholder="Password admin" required>
        <button type="submit">Masuk 🎉</button>
    </form>

    <p class="bawah">Belum punya akun? <a href="{{ route('admin.register') }}">Register di sini</a></p>
    <a class="kembali" href="{{ route('home') }}">← Kembali ke Beranda</a>
</div>
</body>
</html>