@extends('layouts.app')

@section('content')
<div style="background:#fff; padding:30px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,.08); max-width:500px; margin:0 auto;">
    <h2 style="color:#1e3a8a; margin-bottom:20px;">إنشاء شهر مرتبات</h2>
    <form action="{{ route('salary-months.store') }}" method="POST">
        @csrf
        <label style="display:block; margin-bottom:8px; font-weight:600; color:#334155;">اسم الشهر</label>
        <input type="text" name="monthName" value="{{ old('monthName') }}" placeholder="مثال: مرتبات نوفمبر 2026" style="width:100%; padding:10px; border:2px solid #e2e8f0; border-radius:10px; margin-bottom:15px;">
        @error('monthName')
            <div style="color:#dc2626; margin-bottom:15px; font-size:14px;">{{ $message }}</div>
        @enderror
        <button type="submit" style="background:#2563eb; color:#fff; padding:10px 25px; border:none; border-radius:10px; font-weight:600; cursor:pointer;">حفظ</button>
    </form>
</div>
@endsection