@extends('layouts.app')

@section('content')
<div style="background:#fff; padding:30px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,.08);">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 style="color:#1e3a8a;">
            {{ $salaryMonth->monthName }}
            @if($salaryMonth->opened)
                <span style="background:#dcfce7; color:#166534; padding:4px 12px; border-radius:20px; font-size:13px; font-weight:600;">مفتوح</span>
            @else
                <span style="background:#fee2e2; color:#dc2626; padding:4px 12px; border-radius:20px; font-size:13px; font-weight:600;">مقفول</span>
            @endif
        </h2>
        <div style="display:flex; gap:10px; align-items:center;">
            <a href="{{ route('search.index', ['salary_month_id' => $salaryMonth->id, 'searched' => 1]) }}" style="background:#1e3a8a; color:#fff; padding:10px 20px; border-radius:10px; text-decoration:none; font-weight:600;">🔍 بحث</a>
            @if(auth()->user()->role === 'salaryEditor' && $salaryMonth->opened)
                <a href="{{ route('emp-salaries.create', $salaryMonth) }}" style="background:#2563eb; color:#fff; padding:10px 20px; border-radius:10px; text-decoration:none; font-weight:600;">+ إضافة مرتب</a>
                <form action="{{ route('salary-months.close', $salaryMonth) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" onclick="return confirm('متأكد إنك عايز تقفل الشهر؟ مش هتقدر تعدل فيه بعد كده')" style="background:#dc2626; color:#fff; padding:10px 20px; border:none; border-radius:10px; font-weight:600; cursor:pointer;">قفل الشهر</button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:12px; border-radius:10px; margin-bottom:15px;">{{ session('success') }}</div>
    @endif

    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background:#eff6ff; color:#1e3a8a;">
                <th style="padding:12px; text-align:right;">الموظف</th>
                <th style="padding:12px; text-align:right;">الأساسي</th>
                <th style="padding:12px; text-align:right;">الإضافي</th>
                <th style="padding:12px; text-align:right;">الخصومات</th>
                <th style="padding:12px; text-align:right;">الصافي</th>
                <th style="padding:12px; text-align:right;">ملاحظات</th>
                @if(auth()->user()->role === 'salaryEditor' && $salaryMonth->opened)
                    <th style="padding:12px; text-align:right;">إجراءات</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($salaryMonth->empSalaries as $salary)
            <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:12px;">{{ $salary->employee->name }}</td>
                <td style="padding:12px;">{{ $salary->basic_salary }}</td>
                <td style="padding:12px;">{{ $salary->additions }}</td>
                <td style="padding:12px;">{{ $salary->deductions }}</td>
                <td style="padding:12px; font-weight:700; color:#166534;">{{ $salary->net_salary }}</td>
                <td style="padding:12px;">{{ $salary->notes ?? '-' }}</td>
                @if(auth()->user()->role === 'salaryEditor' && $salaryMonth->opened)
                <td style="padding:12px;">
                    <a href="{{ route('emp-salaries.edit', $salary) }}" style="color:#2563eb; text-decoration:none; font-weight:600;">تعديل</a>
                    <form action="{{ route('emp-salaries.destroy', $salary) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background:none; border:none; color:#dc2626; font-weight:600; cursor:pointer;">حذف</button>
                    </form>
                </td>
                @endif
            </tr>
            @empty
            <tr><td colspan="7" style="padding:20px; text-align:center; color:#94a3b8;">مفيش مرتبات في الشهر ده لسه</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
