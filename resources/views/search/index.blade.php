@extends('layouts.app')

@section('content')
<div style="background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
    <h2 style="color: #1e3a8a; margin-bottom: 20px;">🔍 بحث وتسجيل المرتبات</h2>

    @if(session('success'))
        <div style="background: #dcfce7; color: #16a34a; padding: 12px; border-radius: 10px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('search.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; margin-bottom: 25px; align-items: end;">
        <input type="hidden" name="searched" value="1">
        <div>
            <label style="color: #1e3a8a; font-weight: bold; display: block; margin-bottom: 5px;">الشهر</label>
            <select name="salary_month_id" required style="width: 100%; padding: 10px; border: 2px solid #e2e8f0; border-radius: 10px;">
                @foreach($salaryMonths as $m)
                    <option value="{{ $m->id }}" @selected($selectedMonth && $selectedMonth->id == $m->id)>{{ $m->monthName }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="color: #1e3a8a; font-weight: bold; display: block; margin-bottom: 5px;">الفرع</label>
            <select name="branch_id" style="width: 100%; padding: 10px; border: 2px solid #e2e8f0; border-radius: 10px;">
                <option value="">الكل</option>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}" @selected(request('branch_id') == $b->id)>{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="color: #1e3a8a; font-weight: bold; display: block; margin-bottom: 5px;">القسم</label>
            <select name="department_id" style="width: 100%; padding: 10px; border: 2px solid #e2e8f0; border-radius: 10px;">
                <option value="">الكل</option>
                @foreach($departments as $d)
                    <option value="{{ $d->id }}" @selected(request('department_id') == $d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="color: #1e3a8a; font-weight: bold; display: block; margin-bottom: 5px;">الوظيفة</label>
            <select name="job_title_id" style="width: 100%; padding: 10px; border: 2px solid #e2e8f0; border-radius: 10px;">
                <option value="">الكل</option>
                @foreach($jobTitles as $j)
                    <option value="{{ $j->id }}" @selected(request('job_title_id') == $j->id)>{{ $j->name }}</option>
                @endforeach
            </select>
        </div>
        <div style="position: relative;">
            <label style="color: #1e3a8a; font-weight: bold; display: block; margin-bottom: 5px;">الاسم</label>
            <input type="text" name="name" id="empName" autocomplete="off" value="{{ request('name') }}" placeholder="جزء من الاسم" style="width: 100%; padding: 10px; border: 2px solid #e2e8f0; border-radius: 10px; box-sizing: border-box;">
            <div id="nameSuggestions" style="display: none; position: absolute; top: 100%; right: 0; left: 0; background: #fff; border: 2px solid #e2e8f0; border-radius: 10px; margin-top: 4px; max-height: 220px; overflow-y: auto; z-index: 50; box-shadow: 0 4px 15px rgba(0,0,0,0.1);"></div>
        </div>
        <div style="display: flex; align-items: center; gap: 8px; padding-bottom: 10px;">
            <input type="checkbox" name="has_no_salary" value="1" id="has_no_salary" @checked(request('has_no_salary')) style="width: 18px; height: 18px;">
            <label for="has_no_salary" style="color: #1e3a8a; font-weight: bold;">لسه ماخدش مرتب</label>
        </div>
        <div>
            <button type="submit" style="width: 100%; padding: 12px; background: #1e3a8a; color: #fff; border: none; border-radius: 10px; cursor: pointer; font-weight: bold;">بحث</button>
        </div>
    </form>

    @if($selectedMonth && request('searched'))
        @if(!$selectedMonth->opened)
            <div style="background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 10px; margin-bottom: 15px;">
                ⚠️ الشهر ده مقفول، المرتبات للعرض بس ومش هتتحفظ
            </div>
        @endif

        @if(auth()->user()->role === 'admin')
            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-bottom: 12px;">
                <a href="{{ route('search.export', request()->query()) }}" style="background: #0f766e; color: #fff; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: bold; display: inline-flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg>
                    تصدير إكسل
                </a>
                <form action="{{ route('search.emails') }}" method="POST" onsubmit="return confirm('هيتبعت إيميل مرتب لكل موظف في الشهر ده. متأكد؟')" style="margin: 0;">
                    @csrf
                    <input type="hidden" name="salary_month_id" value="{{ $selectedMonth->id }}">
                    <button type="submit" style="background: #7c3aed; color: #fff; border: none; padding: 10px 20px; border-radius: 10px; font-weight: bold; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 7L2 7"/></svg>
                        إرسال الإيميلات
                    </button>
                </form>
            </div>
        @endif

        <form action="{{ route('search.update') }}" method="POST">
            @csrf
            <input type="hidden" name="salary_month_id" value="{{ $selectedMonth->id }}">
            <input type="hidden" name="name" value="{{ request('name') }}">
            <input type="hidden" name="branch_id" value="{{ request('branch_id') }}">
            <input type="hidden" name="department_id" value="{{ request('department_id') }}">
            <input type="hidden" name="job_title_id" value="{{ request('job_title_id') }}">
            <input type="hidden" name="has_no_salary" value="{{ request('has_no_salary') }}">

            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #1e3a8a; color: #fff;">
                        <th style="padding: 12px; border-radius: 0 10px 10px 0;">الموظف</th>
                        <th style="padding: 12px;">الفرع</th>
                        <th style="padding: 12px;">القسم</th>
                        <th style="padding: 12px;">الوظيفة</th>
                        <th style="padding: 12px; border-radius: 10px 0 0 10px;">المرتب ({{ $selectedMonth->monthName }})</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 12px; font-weight: bold;">{{ $employee->name }}</td>
                        <td style="padding: 12px; text-align: center;">{{ $employee->branch?->name }}</td>
                        <td style="padding: 12px; text-align: center;">{{ $employee->department?->name }}</td>
                        <td style="padding: 12px; text-align: center;">{{ $employee->jobTitle?->name }}</td>
                        <td style="padding: 12px; text-align: center;">
                            <input type="number" step="0.01" min="0" name="salaries[{{ $employee->id }}]"
                                   value="{{ $existing[$employee->id] ?? '' }}"
                                   @if(!$selectedMonth->opened || auth()->user()->role !== 'salaryEditor') disabled @endif
                                   style="width: 130px; padding: 8px; border: 2px solid #e2e8f0; border-radius: 10px; text-align: center;">
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding: 20px; text-align: center; color: #64748b;">مفيش موظفين مطابقين للبحث</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($selectedMonth->opened && $employees->count() && auth()->user()->role === 'salaryEditor')
                <div style="text-align: center; margin-top: 20px;">
                    <button type="submit" style="padding: 12px 40px; background: #16a34a; color: #fff; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; font-size: 16px;">💾 تحديث المرتبات</button>
                </div>
            @endif
        </form>
    @endif
</div>

<script>
const nameInput = document.getElementById('empName');
const suggestionsBox = document.getElementById('nameSuggestions');
let searchTimer;

nameInput.addEventListener('input', function () {
    clearTimeout(searchTimer);
    const q = this.value.trim();
    if (q.length === 0) {
        suggestionsBox.style.display = 'none';
        suggestionsBox.innerHTML = '';
        return;
    }
    searchTimer = setTimeout(() => {
        fetch("{{ route('search.names') }}?q=" + encodeURIComponent(q))
            .then(response => response.json())
            .then(data => {
                if (data.length === 0) {
                    suggestionsBox.style.display = 'none';
                    suggestionsBox.innerHTML = '';
                    return;
                }
                suggestionsBox.innerHTML = '';
                data.forEach(emp => {
                    const item = document.createElement('div');
                    item.textContent = emp.name;
                    item.style.cssText = 'padding: 10px; cursor: pointer; border-bottom: 1px solid #e2e8f0;';
                    item.addEventListener('mouseenter', () => item.style.background = '#eff6ff');
                    item.addEventListener('mouseleave', () => item.style.background = '#fff');
                    item.addEventListener('click', () => {
                        nameInput.value = emp.name;
                        suggestionsBox.style.display = 'none';
                    });
                    suggestionsBox.appendChild(item);
                });
                suggestionsBox.style.display = 'block';
            });
    }, 250);
});

document.addEventListener('click', function (e) {
    if (e.target !== nameInput && !suggestionsBox.contains(e.target)) {
        suggestionsBox.style.display = 'none';
    }
});
</script>
@endsection
