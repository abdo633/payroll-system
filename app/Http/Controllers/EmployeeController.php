<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Branch;
use App\Models\Department;
use App\Models\JobTitle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['branch', 'department', 'jobTitle'])->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $branches = Branch::all();
        $departments = Department::all();
        $jobTitles = JobTitle::all();
        return view('employees.create', compact('branches', 'departments', 'jobTitles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|unique:employees,email',
            'branch_id' => 'required|exists:branches,id',
            'department_id' => 'required|exists:departments,id',
            'job_title_id' => 'required|exists:job_titles,id',
            'photo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'phone', 'email', 'branch_id', 'department_id', 'job_title_id');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        }

        Employee::create($data);

        return redirect()->route('employees.index')->with('success', 'تم إضافة الموظف بنجاح');
    }

    public function edit(Employee $employee)
    {
        $branches = Branch::all();
        $departments = Department::all();
        $jobTitles = JobTitle::all();
        return view('employees.edit', compact('employee', 'branches', 'departments', 'jobTitles'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|unique:employees,email,' . $employee->id,
            'branch_id' => 'required|exists:branches,id',
            'department_id' => 'required|exists:departments,id',
            'job_title_id' => 'required|exists:job_titles,id',
            'photo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'phone', 'email', 'branch_id', 'department_id', 'job_title_id');

        if ($request->hasFile('photo')) {
            if ($employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        }

        $employee->update($data);

        return redirect()->route('employees.index')->with('success', 'تم تعديل الموظف بنجاح');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'تم حذف الموظف بنجاح');
    }
    public function show(Employee $employee)
    {
           return view('employees.show', compact('employee'));
    }
}