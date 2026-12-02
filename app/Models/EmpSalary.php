<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmpSalary extends Model
{
    protected $table = 'emp_salaries';

    protected $fillable = ['salary_month_id', 'employee_id', 'basic_salary', 'additions', 'deductions', 'net_salary', 'notes'];

    public function salaryMonth()
    {
        return $this->belongsTo(SalaryMonth::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}