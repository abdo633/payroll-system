@extends('layouts.app')

@section('content')
<div style="background: #fff; border-radius: 16px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,.08);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="color: #1e3a8a;">الموظفين</h2>
        <a href="{{ route('employees.create') }}" style="background: #2563eb; color: #fff; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: 600;">+ إضافة موظف جديد</a>
    </div>

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 10px; margin-bottom: 15px;">{{ session('success') }}</div>
    @endif

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #eff6ff; color: #1e3a8a;">
                <th style="padding: 12px; text-align: right;">الصورة</th>
                <th style="padding: 12px; text-align: right;">الاسم</th>
                <th style="padding: 12px; text-align: right;">التليفون</th>
                <th style="padding: 12px; text-align: right;">الإيميل</th>
                <th style="padding: 12px; text-align: right;">الفرع</th>
                <th style="padding: 12px; text-align: right;">القسم</th>
                <th style="padding: 12px; text-align: right;">الوظيفة</th>
                <th style="padding: 12px; text-align: right;">إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $employee)
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 10px;">
                        @if($employee->photo)
                            <img src="{{ asset('storage/' . $employee->photo) }}" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover;">
                        @else
                            <div style="width: 45px; height: 45px; border-radius: 50%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; font-size: 20px;">👤</div>
                        @endif
                    </td>
                   <td style="padding: 12px;"><a href="{{ route('employees.show', $employee) }}" style="color: #1e3a8a; text-decoration: none; font-weight: 700;">{{ $employee->name }}</a></td>

                    <td style="padding: 12px;">{{ $employee->phone }}</td>
                    <td style="padding: 12px;">{{ $employee->email ?? '-' }}</td>
                    <td style="padding: 12px;">{{ $employee->branch?->name }}</td>
                    <td style="padding: 12px;">{{ $employee->department?->name }}</td>
                    <td style="padding: 12px;">{{ $employee->jobTitle?->name }}</td>
                    <td style="padding: 12px;">
                        <a href="{{ route('employees.edit', $employee) }}" style="color: #2563eb; text-decoration: none; font-weight: 600;">تعديل</a>
                        <form action="{{ route('employees.destroy', $employee) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: #dc2626; font-weight: 600; cursor: pointer;">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="padding: 20px; text-align: center; color: #94a3b8;">مفيش موظفين لسه، ضيف أول موظف</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection