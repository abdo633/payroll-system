<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryMonth extends Model
{
    protected $fillable = ['monthName', 'opened'];

    public function empSalaries()
    {
        return $this->hasMany(EmpSalary::class);
    }
}