<?php

namespace App\Jobs;

use App\Mail\SalarySlip;
use App\Models\EmpSalary;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendSalaryEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $empSalaryId)
    {
    }

    public function handle(): void
    {
        $salary = EmpSalary::with(['employee', 'salaryMonth'])->find($this->empSalaryId);

        if (! $salary || ! $salary->employee || ! $salary->employee->email) {
            return;
        }

        Mail::to($salary->employee->email)->send(new SalarySlip($salary));
    }
}
