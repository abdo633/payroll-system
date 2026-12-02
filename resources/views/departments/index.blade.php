@extends('layouts.app')

@section('content')
<div style="background: #fff; border-radius: 16px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,.08);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="color: #1e3a8a;">الأقسام</h2>
        <a href="{{ route('departments.create') }}" style="background: #2563eb; color: #fff; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: 600;">+ إضافة قسم جديد</a>
    </div>

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 10px; margin-bottom: 15px;">{{ session('success') }}</div>
    @endif

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #eff6ff; color: #1e3a8a;">
                <th style="padding: 12px; text-align: right;">#</th>
                <th style="padding: 12px; text-align: right;">اسم القسم</th>
                <th style="padding: 12px; text-align: right;">إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($departments as $department)
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 12px;">{{ $loop->iteration }}</td>
                    <td style="padding: 12px;">{{ $department->name }}</td>
                    <td style="padding: 12px;">
                        <a href="{{ route('departments.edit', $department) }}" style="color: #2563eb; text-decoration: none; font-weight: 600;">تعديل</a>
                        <form action="{{ route('departments.destroy', $department) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: #dc2626; font-weight: 600; cursor: pointer;">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="padding: 20px; text-align: center; color: #94a3b8;">مفيش أقسام لسه، ضيف أول قسم</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection