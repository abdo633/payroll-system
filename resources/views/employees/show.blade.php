@extends('layouts.app')

@section('content')
<div style="background: #fff; border-radius: 16px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,.08); max-width: 600px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 30px;">
        @if($employee->photo)
            <img src="{{ asset('storage/' . $employee->photo) }}" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #2563eb;">
        @else
            <div style="width: 120px; height: 120px; border-radius: 50%; background: #e2e8f0; display: inline-flex; align-items: center; justify-content: center; font-size: 50px;">👤</div>
        @endif
        <h2 style="color: #1e3a8a; margin-top: 15px;">{{ $employee->name }}</h2>
        <p style="color: #64748b;">{{ $employee->jobTitle?->name }}</p>
    </div>

    <div style="background: #f8fafc; border-radius: 12px; padding: 20px;">
        <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e2e8f0;">
            <span style="color: #64748b; font-weight: 600;">📱 التليفون</span>
            <span style="font-weight: 600;">{{ $employee->phone }}</span>
        </div>
        <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e2e8f0;">
            <span style="color: #64748b; font-weight: 600;">✉️ الإيميل</span>
            <span style="font-weight: 600;">{{ $employee->email ?? '-' }}</span>
        </div>
        <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e2e8f0;">
            <span style="color: #64748b; font-weight: 600;">🏬 الفرع</span>
            <span style="font-weight: 600;">{{ $employee->branch?->name }}</span>
        </div>
        <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e2e8f0;">
            <span style="color: #64748b; font-weight: 600;">🏢 القسم</span>
            <span style="font-weight: 600;">{{ $employee->department?->name }}</span>
        </div>
        <div style="display: flex; justify-content: space-between; padding: 12px 0;">
            <span style="color: #64748b; font-weight: 600;">💼 الوظيفة</span>
            <span style="font-weight: 600;">{{ $employee->jobTitle?->name }}</span>
        </div>
    </div>

    <div style="display: flex; gap: 10px; margin-top: 25px; justify-content: center;">
        <a href="{{ route('employees.edit', $employee) }}" style="background: #2563eb; color: #fff; padding: 10px 25px; border-radius: 10px; text-decoration: none; font-weight: 600;">✏️ تعديل</a>
        <a href="{{ route('employees.index') }}" style="background: #e2e8f0; color: #1e293b; padding: 10px 25px; border-radius: 10px; text-decoration: none; font-weight: 600;">رجوع</a>
    </div>
</div>
@endsection