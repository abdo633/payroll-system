<?php

namespace App\Http\Controllers;

use App\Models\EmpSalary;
use App\Models\Employee;
use App\Models\SalaryMonth;
use Illuminate\Http\Request;

class EmpSalaryController extends Controller
{
    // فورم إضافة مرتب موظف داخل شهر مفتوح
    public function create(SalaryMonth $salaryMonth)
    {
        abort_unless($salaryMonth->opened, 403);
        $employees = Employee::all();
        return view('salary-months.salaries.create', compact('salaryMonth', 'employees'));
    }

    // حفظ المرتب
    public function store(Request $request, SalaryMonth $salaryMonth)
    {
        abort_unless($salaryMonth->opened, 403);

        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'basic_salary' => 'required|numeric|min:0',
            'additions' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:255',
        ]);

        $data['additions'] = $data['additions'] ?? 0;
        $data['deductions'] = $data['deductions'] ?? 0;
        $data['net_salary'] = $data['basic_salary'] + $data['additions'] - $data['deductions'];
        $data['salary_month_id'] = $salaryMonth->id;

        EmpSalary::create($data);

        return redirect()->route('salary-months.show', $salaryMonth)->with('success', 'تم إضافة المرتب بنجاح');
    }

    // فورم تعديل مرتب
    public function edit(EmpSalary $empSalary)
    {
        abort_unless($empSalary->salaryMonth->opened, 403);
        $employees = Employee::all();
        $salaryMonth = $empSalary->salaryMonth;
        return view('salary-months.salaries.edit', compact('empSalary', 'salaryMonth', 'employees'));
    }

    // حفظ التعديل
    public function update(Request $request, EmpSalary $empSalary)
    {
        abort_unless($empSalary->salaryMonth->opened, 403);

        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'basic_salary' => 'required|numeric|min:0',
            'additions' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:255',
        ]);

        $data['additions'] = $data['additions'] ?? 0;
        $data['deductions'] = $data['deductions'] ?? 0;
        $data['net_salary'] = $data['basic_salary'] + $data['additions'] - $data['deductions'];

        $empSalary->update($data);

        return redirect()->route('salary-months.show', $empSalary->salaryMonth)->with('success', 'تم تعديل المرتب بنجاح');
    }

    // حذف مرتب
    public function destroy(EmpSalary $empSalary)
    {
        abort_unless($empSalary->salaryMonth->opened, 403);
        $salaryMonth = $empSalary->salaryMonth;
        $empSalary->delete();

        return redirect()->route('salary-months.show', $salaryMonth)->with('success', 'تم حذف المرتب بنجاح');
    }
}