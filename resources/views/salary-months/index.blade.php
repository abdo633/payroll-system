@extends('layouts.app')

@section('content')
<div style="background:#fff; padding:30px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,.08);">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 style="color:#1e3a8a;">شهور المرتبات</h2>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('salary-months.create') }}" style="background:#2563eb; color:#fff; padding:10px 20px; border-radius:10px; text-decoration:none; font-weight:600;">+ شهر جديد</a>
        @endif
    </div>

    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:12px; border-radius:10px; margin-bottom:15px;">{{ session('success') }}</div>
    @endif

    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:25px;">
        @foreach($months as $month)
            @continue(!$month->opened)
            <a href="{{ route('salary-months.show', $month) }}" style="background:#eff6ff; color:#1e3a8a; padding:8px 16px; border-radius:10px; text-decoration:none; font-weight:600;">
                {{ $month->monthName }}
                <span style="color:#166534;">(مفتوح)</span>
            </a>
        @endforeach
    </div>

    <p style="color:#64748b; text-align:center; padding:20px;">اختار شهر من فوق عشان تشوف مرتباته 👆</p>
</div>
@endsection
