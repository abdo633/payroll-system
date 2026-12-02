@extends('layouts.app')

@section('content')
<div style="background:#fff; padding:30px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,.08); max-width:500px; margin:0 auto;">
    <h2 style="color:#1e3a8a; margin-bottom:20px;">تعديل مرتب - {{ $salaryMonth->monthName }}</h2>
    <form action="{{ route('emp-salaries.update', $empSalary) }}" method="POST">
        @csrf
        @method('PUT')
        <label style="display:block; margin-bottom:8px; font-weight:600; color:#334155;">الموظف</label>
        <select name="employee_id" style="width:100%; padding:10px; border:2px solid #e2e8f0; border-radius:10px; margin-bottom:15px;">
            @foreach($employees as $employee)
                <option value="{{ $employee->id }}" @if($empSalary->employee_id == $employee->id) selected @endif>{{ $employee->name }}</option>
            @endforeach
        </select>
        <label style="display:block; margin-bottom:8px; font-weight:600; color:#334155;">المرتب الأساسي</label>
        <input type="number" step="0.01" name="basic_salary" value="{{ $empSalary->basic_salary }}" style="width:100%; padding:10px; border:2px solid #e2e8f0; border-radius:10px; margin-bottom:15px;">
        <label style="display:block; margin-bottom:8px; font-weight:600; color:#334155;">الإضافي</label>
        <input type="number" step="0.01" name="additions" value="{{ $empSalary->additions }}" style="width:100%; padding:10px; border:2px solid #e2e8f0; border-radius:10px; margin-bottom:15px;">
        <label style="display:block; margin-bottom:8px; font-weight:600; color:#334155;">الخصومات</label>
        <input type="number" step="0.01" name="deductions" value="{{ $empSalary->deductions }}" style="width:100%; padding:10px; border:2px solid #e2e8f0; border-radius:10px; margin-bottom:15px;">
        <label style="display:block; margin-bottom:8px; font-weight:600; color:#334155;">ملاحظات</label>
        <input type="text" name="notes" value="{{ $empSalary->notes }}" style="width:100%; padding:10px; border:2px solid #e2e8f0; border-radius:10px; margin-bottom:15px;">
        <button type="submit" style="background:#2563eb; color:#fff; padding:10px 25px; border:none; border-radius:10px; font-weight:600; cursor:pointer;">تحديث</button>
    </form>
</div>
@endsection