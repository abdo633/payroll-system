<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Department;
use App\Models\JobTitle;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@payroll.com', 'password' => 'admin123', 'role' => 'admin']);
        User::create(['name' => 'Salary Editor', 'email' => 'editor@payroll.com', 'password' => 'editor123', 'role' => 'salaryEditor']);

        $branches = collect(['القاهرة', 'الجيزة', 'الإسكندرية'])->map(function ($name) {
            return Branch::create(['name' => $name, 'address' => 'عنوان فرع ' . $name]);
        });

        $departments = collect(['المبيعات', 'الحسابات', 'التسويق', 'الموارد البشرية'])->map(function ($name) {
            return Department::create(['name' => $name]);
        });

        $jobTitles = collect(['مدير', 'محاسب', 'مندوب مبيعات', 'مهندس'])->map(function ($name) {
            return JobTitle::create(['name' => $name]);
        });

        $names = ['أحمد محمد', 'محمود علي', 'سارة حسن', 'منى إبراهيم', 'كريم عادل', 'هبة سمير', 'عمر خالد', 'دينا طارق', 'يوسف حامد', 'نورهان سيد'];

        foreach ($names as $i => $name) {
            Employee::create([
                'name' => $name,
                'phone' => '01000000' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'email' => 'employee' . ($i + 1) . '@company.com',
                'branch_id' => $branches->random()->id,
                'department_id' => $departments->random()->id,
                'job_title_id' => $jobTitles->random()->id,
            ]);
        }
    }
}