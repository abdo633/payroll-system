<?php

namespace App\Http\Controllers;

use App\Jobs\SendSalaryEmail;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmpSalary;
use App\Models\JobTitle;
use App\Models\SalaryMonth;
use Illuminate\Http\Request;
use ZipArchive;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $branches = Branch::all();
        $departments = Department::all();
        $jobTitles = JobTitle::all();
        $salaryMonths = SalaryMonth::where('opened', true)->orderByDesc('id')->get();

        $monthId = $request->salary_month_id ?? $salaryMonths->first()?->id;
        $selectedMonth = $monthId ? SalaryMonth::find($monthId) : null;
        $employees = collect();
        $existing = collect();

        if ($selectedMonth && $request->has('searched')) {
            $employees = $this->filteredEmployees($request, $selectedMonth);
            $existing = EmpSalary::where('salary_month_id', $selectedMonth->id)->pluck('basic_salary', 'employee_id');
        }

        return view('search.index', compact('employees', 'branches', 'departments', 'jobTitles', 'salaryMonths', 'selectedMonth', 'existing'));
    }

    private function filteredEmployees(Request $request, SalaryMonth $month)
    {
        return Employee::with(['branch', 'department', 'jobTitle'])
            ->when($request->name, function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            })
            ->when($request->branch_id, function ($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            })
            ->when($request->department_id, function ($q) use ($request) {
                $q->where('department_id', $request->department_id);
            })
            ->when($request->job_title_id, function ($q) use ($request) {
                $q->where('job_title_id', $request->job_title_id);
            })
            ->when($request->has_no_salary, function ($q) use ($month) {
                $q->whereNotIn('id', EmpSalary::where('salary_month_id', $month->id)->pluck('employee_id'));
            })
            ->get();
    }

    public function update(Request $request)
    {
        $month = SalaryMonth::findOrFail($request->salary_month_id);
        abort_unless($month->opened, 403);

        $data = $request->validate([
            'salary_month_id' => 'required|exists:salary_months,id',
            'salaries' => 'array',
            'salaries.*' => 'nullable|numeric|min:0',
        ]);

        foreach (($data['salaries'] ?? []) as $employeeId => $amount) {
            if ($amount === null || $amount === '') {
                continue;
            }

            $salary = EmpSalary::firstOrNew([
                'salary_month_id' => $month->id,
                'employee_id' => $employeeId,
            ]);
            $salary->basic_salary = $amount;
            $salary->additions = $salary->additions ?? 0;
            $salary->deductions = $salary->deductions ?? 0;
            $salary->net_salary = $salary->basic_salary + $salary->additions - $salary->deductions;
            $salary->save();
        }

        return redirect()->route('search.index', array_merge($request->only(['salary_month_id', 'name', 'branch_id', 'department_id', 'job_title_id', 'has_no_salary']), ['searched' => 1]))
            ->with('success', 'تم تحديث المرتبات بنجاح');
    }

    public function export(Request $request)
    {
        $month = SalaryMonth::findOrFail($request->salary_month_id);
        $employees = $this->filteredEmployees($request, $month);
        $existing = EmpSalary::where('salary_month_id', $month->id)->pluck('basic_salary', 'employee_id');

        $rows = [['اسم الموظف', 'المرتب']];
        foreach ($employees as $employee) {
            $rows[] = [$employee->name, $existing[$employee->id] ?? ''];
        }

        $path = $this->makeXlsx($rows);

        return response()->download($path, 'salaries-' . $month->monthName . '.xlsx')->deleteFileAfterSend(true);
    }

    private function makeXlsx(array $rows): string
    {
        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';

        foreach ($rows as $r => $row) {
            $sheet .= '<row r="' . ($r + 1) . '">';
            foreach ($row as $c => $value) {
                $ref = chr(65 + $c) . ($r + 1);
                if ($value !== '' && is_numeric($value)) {
                    $sheet .= '<c r="' . $ref . '"><v>' . $value . '</v></c>';
                } else {
                    $sheet .= '<c r="' . $ref . '" t="inlineStr"><is><t>'
                        . htmlspecialchars((string) $value, ENT_QUOTES | ENT_XML1, 'UTF-8')
                        . '</t></is></c>';
                }
            }
            $sheet .= '</row>';
        }

        $sheet .= '</sheetData></worksheet>';

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>';

        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="المرتبات" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '</Relationships>';

        $path = tempnam(sys_get_temp_dir(), 'xlsx');

        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rels);
        $zip->addFromString('xl/workbook.xml', $workbook);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
        $zip->close();

        return $path;
    }

    public function sendEmails(Request $request)
    {
        $month = SalaryMonth::findOrFail($request->salary_month_id);

        $salaries = EmpSalary::with('employee')
            ->where('salary_month_id', $month->id)
            ->get()
            ->filter(fn ($salary) => $salary->employee && $salary->employee->email);

        if ($salaries->isEmpty()) {
            return back()->with('success', 'مفيش مرتبات مسجلة في الشهر ده، مفيش إيميلات اتبعتت');
        }

        foreach ($salaries as $salary) {
            SendSalaryEmail::dispatch($salary->id);
        }

        return back()->with('success', 'تم إرسال ' . $salaries->count() . ' إيميل للـ queue، شغل queue:work عشان يتبعتوا');
    }

    public function searchNames(Request $request)
    {
        $term = $request->q;
        $names = Employee::where('name', 'like', "%{$term}%")
            ->limit(8)
            ->get(['id', 'name']);

        return response()->json($names);
    }
}
