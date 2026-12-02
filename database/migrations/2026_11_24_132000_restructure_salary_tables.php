<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. الجدول الحالي (مرتبات الموظفين) بنغير اسمه
        Schema::rename('salary_months', 'emp_salaries');

        // 2. جدول شهور المرتبات الجديد
        Schema::create('salary_months', function (Blueprint $table) {
            $table->id();
            $table->string('monthName');
            $table->boolean('opened')->default(true);
            $table->timestamps();
        });

        // 3. نربط مرتب كل موظف بالشهر بتاعه
        Schema::table('emp_salaries', function (Blueprint $table) {
            $table->foreignId('salary_month_id')->after('id')->nullable()->constrained('salary_months')->cascadeOnDelete();
        });

        // 4. لو في مرتبات متسجلة من قبل كده، نعملها شهر ونربطها بيه
        $monthId = DB::table('salary_months')->insertGetId([
            'monthName' => 'مرتبات نوفمبر 2026',
            'opened' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('emp_salaries')->whereNull('salary_month_id')->update(['salary_month_id' => $monthId]);

        
        Schema::table('emp_salaries', function (Blueprint $table) {
            $table->dropColumn('month');
        });
    }

    public function down(): void
    {
        Schema::table('emp_salaries', function (Blueprint $table) {
            $table->string('month')->nullable();
            $table->dropConstrainedForeignId('salary_month_id');
        });
        Schema::dropIfExists('salary_months');
        Schema::rename('emp_salaries', 'salary_months');
    }
};