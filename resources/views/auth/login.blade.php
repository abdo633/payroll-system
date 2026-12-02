<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Cairo',sans-serif; }
        body { background:linear-gradient(135deg,#1e3a8a,#2563eb,#38bdf8); min-height:100vh; display:flex; justify-content:center; align-items:center; }
        .card { background:#fff; padding:40px; border-radius:20px; width:100%; max-width:400px; box-shadow:0 20px 60px rgba(0,0,0,.3); text-align:center; }
        h1 { color:#1e3a8a; margin-bottom:5px; }
        p.sub { color:#64748b; margin-bottom:25px; }
        input { width:100%; padding:12px; margin-bottom:15px; border:2px solid #e2e8f0; border-radius:10px; font-size:15px; }
        input:focus { outline:none; border-color:#2563eb; }
        button { width:100%; padding:12px; background:#2563eb; color:#fff; border:none; border-radius:10px; font-size:16px; font-weight:600; cursor:pointer; }
        button:hover { background:#1e3a8a; }
        .error { background:#fee2e2; color:#b91c1c; padding:10px; border-radius:10px; margin-bottom:15px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>💼 نظام المرتبات والشئون</h1>
        <p class="sub">سجّل دخولك عشان تكمّل</p>

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <form method="POST" action="/login">
            @csrf
            <input type="email" name="email" placeholder="الإيميل" value="{{ old('email') }}">
            <input type="password" name="password" placeholder="الباسورد">
            <button type="submit">دخول</button>
        </form>
    </div>
</body>
</html>