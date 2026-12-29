<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register Admin - Sore Bakery</title>
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700;800&family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#fff8f6;color:#4a1f2b;font-family:'Poppins',Arial,sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.kotak{background:white;border:1px solid #ffe0e9;border-radius:24px;padding:36px;width:min(420px,100%);box-shadow:0 10px 30px rgba(217,106,139,.16);text-align:center}
.ikon{font-size:52px}
h1{font-family:'Playfair Display',serif;color:#7c2d42;font-size:30px;margin-top:6px}
.script{font-family:'Great Vibes',cursive;color:#d16a8a;font-size:26px;margin-bottom:22px}
label{font-weight:700;font-size:14px;display:block;text-align:left;margin-bottom:6px}
input{width:100%;padding:13px 15px;border:1px solid #ffd0de;border-radius:12px;margin-bottom:15px;font-family:inherit;background:#fff8f6}
button{width:100%;background:#d96a8b;color:white;border:none;padding:15px;border-radius:999px;font-weight:800;font-size:16px;cursor:pointer;font-family:inherit}
.error{background:#fde8e8;color:#a33;border-radius:12px;padding:12px;margin-bottom:16px;font-size:14px;text-align:left}
.bawah{margin-top:18px;font-size:14px;color:#8a5a68}
.bawah a{color:#d96a8b;font-weight:700;text-decoration:none}
</style>
</head>
<body>
<div class="kotak">
    <div class="ikon">🥐</div>
    <h1>Register Admin</h1>
    <p class="script">Sore Bakery</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>⚠️ {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.register.store') }}">
        @csrf
        <label>Nama</label>
        <input name="name" value="{{ old('name') }}" required placeholder="Nama kamu">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@contoh.com">
        <label>Password</label>
        <input type="password" name="password" required placeholder="Minimal 6 karakter">
        <label>Ulangi Password</label>
        <input type="password" name="password_confirmation" required placeholder="Ketik ulang password">
        <button type="submit">Daftar & Masuk 🎉</button>
    </form>

    <p class="bawah">Udah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
</div>
</body>
</html>