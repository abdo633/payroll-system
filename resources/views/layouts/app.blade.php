<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام المرتبات والشئون</title>
    @php
        $icon = '🏠';
        if (request()->is('branches*')) $icon = '🏬';
        elseif (request()->is('departments*')) $icon = '🏢';
        elseif (request()->is('job-titles*')) $icon = '💼';
        elseif (request()->is('employees*')) $icon = '👥';
        elseif (request()->is('salary-months*')) $icon = '💰';
        elseif (request()->is('search*')) $icon = '🔍';
    @endphp
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>{{ $icon }}</text></svg>">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Cairo',sans-serif; }
        body { background:#f0f4f8; min-height:100vh; }
        nav { background:linear-gradient(135deg,#1e3a8a,#2563eb,#38bdf8); padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
        nav .brand a { color:#fff; font-size:22px; font-weight:700; text-decoration:none; }
        nav ul { list-style:none; display:flex; gap:10px; align-items:center; }
        nav ul a { color:#fff; text-decoration:none; padding:8px 16px; border-radius:10px; font-weight:600; transition:background .2s; }
        nav ul a:hover { background:rgba(255,255,255,.2); }
        .container { max-width:1000px; margin:40px auto; padding:0 20px; }
    </style>
</head>
<body>
    <nav>
        <div class="brand"><a href="/">{{ $icon }} نظام المرتبات والشئون</a></div>
        <ul>
            <li><a href="/">🏠 الرئيسية</a></li>
            @if(auth()->user()->isAdmin())
                <li><a href="/branches">🏬 الفروع</a></li>
                <li><a href="/departments">🏢 الأقسام</a></li>
                <li><a href="/job-titles">💼 الوظائف</a></li>
                <li><a href="/employees">👥 الموظفين</a></li>
            @endif
            <li><a href="{{ route('search.index') }}">🔍 بحث</a></li>
            <li><a href="/salary-months">💰 المرتبات</a></li>
            <li>
                <form method="POST" action="/logout" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:rgba(255,255,255,.15); color:#fff; border:none; padding:8px 16px; border-radius:10px; font-weight:600; cursor:pointer;">🚪 خروج</button>
                </form>
            </li>
        </ul>
    </nav>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>