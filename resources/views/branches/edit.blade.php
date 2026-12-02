@extends('layouts.app')

@section('content')
<div style="background:#fff; padding:30px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,.08); max-width:500px; margin:0 auto;">
    <h2 style="color:#1e3a8a; margin-bottom:20px;">تعديل الفرع</h2>
    <form action="{{ route('branches.update', $branch) }}" method="POST">
        @csrf
        @method('PUT')
        <label style="display:block; margin-bottom:8px; font-weight:600; color:#334155;">اسم الفرع</label>
        <input type="text" name="name" value="{{ $branch->name }}" style="width:100%; padding:10px; border:2px solid #e2e8f0; border-radius:10px; margin-bottom:15px;">
        @error('name') <div style="background:#fee2e2; color:#b91c1c; padding:10px; border-radius:10px; margin-bottom:15px;">{{ $message }}</div> @enderror
        <label style="display:block; margin-bottom:8px; font-weight:600; color:#334155;">العنوان</label>
        <input type="text" name="address" value="{{ $branch->address }}" style="width:100%; padding:10px; border:2px solid #e2e8f0; border-radius:10px; margin-bottom:15px;">
        @error('address') <div style="background:#fee2e2; color:#b91c1c; padding:10px; border-radius:10px; margin-bottom:15px;">{{ $message }}</div> @enderror
        <button type="submit" style="background:#2563eb; color:#fff; padding:10px 25px; border:none; border-radius:10px; font-weight:600; cursor:pointer;">تحديث</button>
    </form>
</div>
@endsection