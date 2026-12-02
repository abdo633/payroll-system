<?php

namespace App\Http\Controllers;

use App\Models\EmpSalary;
use App\Models\SalaryMonth;
use Illuminate\Http\Request;

class SalaryMonthController extends Controller
{
    // القائمة: شريط الشهور + جدول المرتبات (الموظف والشهر والحالة)
    public function index()
    {
        $months = SalaryMonth::latest()->get();
        $salaries = EmpSalary::with(['employee', 'salaryMonth'])->latest()->get();
        return view('salary-months.index', compact('months', 'salaries'));
    }

    // فورم إنشاء شهر جديد (الأدمن)
    public function create()
    {
        return view('salary-months.create');
    }

    // حفظ الشهر الجديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'monthName' => 'required|string|max:255',
        ]);

        SalaryMonth::create($data);

        return redirect()->route('salary-months.index')->with('success', 'تم إنشاء الشهر بنجاح');
    }

    // صفحة الشهر: مرتبات الموظفين اللي جواه
    public function show(SalaryMonth $salaryMonth)
    {
        $salaryMonth->load('empSalaries.employee');
        return view('salary-months.show', compact('salaryMonth'));
    }

    // قفل الشهر (الإديتور)
    public function close(SalaryMonth $salaryMonth)
    {
        $salaryMonth->update(['opened' => false]);

        return redirect()->route('salary-months.show', $salaryMonth)->with('success', 'تم قفل الشهر');
    }
}