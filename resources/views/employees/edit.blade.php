[4:56 pm, 23/11/2026] Instinct: @extends('layouts.app')

@section('content')
<div style="background: #fff; border-radius: 16px; padding: 30px; max-width: 600px; margin: 0 auto; box-shadow: 0 4px 15px rgba(0,0,0,.08);">
    <h2 style="color: #1e3a8a; margin-bottom: 25px;">تعديل الموظف</h2>

    @if($errors->any())
        <div style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 10px; margin-bottom: 15px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label style="display: block; margin-bottom: 5px; font-weight: 600;">الاسم</label>
        <input type="text" name="name" value="{{ old('name', $employee->name) }}" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 10px; margin-bottom: 15px; font-family: inherit;">

        <label style="display: block; margin-bottom: 5px; font-weight: 600;">التليفون</label>
        <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 10px; margin-bottom: 15px; font-family: inherit;">

        <label style="display: block; margin-bottom: 5px; font-weight: 600;">الإيميل</label>
        <input type="email" name="email" value="{{ old('email', $employee->email) }}" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 10px; margin-bottom: 15px; font-family: inherit;">

        <label style="display: block; margin-bottom: 5px; font-weight: 600;">الفرع</label>
        <select name="branch_id" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 10px; margin-bottom: 15px; font-family: inherit; background: #fff;">
            <option value="">اختار الفرع</option>
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}" {{ old('branch_id', $employee->branch_id) == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
            @endforeach
        </select>

        <label style="display: block; margin-bottom: 5px; font-weight: 600;">القسم</label>
        <select name="department_id" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 10px; margin-bottom: 15px; font-family: inherit; background: #fff;">
            <option value="">اختار القسم</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}" {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
            @endforeach
        </select>

        <label style="display: block; margin-bottom: 5px; font-weight: 600;">الوظيفة</label>
        <select name="job_title_id" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 10px; margin-bottom: 15px; font-family: inherit; background: #fff;">
            <option value="">اختار الوظيفة</option>
            @foreach($jobTitles as $jobTitle)
                <option value="{{ $jobTitle->id }}" {{ old('job_title_id', $employee->job_title_id) == $jobTitle->id ? 'selected' : '' }}>{{ $jobTitle->name }}</option>
            @endforeach
        </select>

        <label style="display: block; margin-bottom: 5px; font-weight: 600;">الصورة</label>
        @if($employee->photo)
            <div style="margin-bottom: 10px;">
                <img src="{{ asset('storage/' . $employee->photo) }}" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;">
            </div>
        @endif
        <input type="file" name="photo" accept="image/*" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 10px; margin-bottom: 20px; font-family: inherit; background: #fff;">
 <button type="submit" style="width: 100%; background: #2563eb; color: #fff; padding: 12px; border: none; border-radius: 10px; font-size: 16px; font-weight: 700; cursor: pointer; font-family: inherit;">حفظ التعديل</button>
    </form>
</div>
@endsection