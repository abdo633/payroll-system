<?php

namespace App\Mail;

use App\Models\EmpSalary;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SalarySlip extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public EmpSalary $salary)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'قسيمة المرتب - ' . $this->salary->salaryMonth->monthName,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.salary-slip',
            with: ['salary' => $this->salary],
        );
    }
}
