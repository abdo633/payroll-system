<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قسيمة المرتب</title>
</head>
<body style="margin:0; padding:0; background:#f0f4f8; font-family: Tahoma, Arial, sans-serif;">
    <div style="max-width:600px; margin:30px auto; background:#ffffff; border-radius:15px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.08);">
        <div style="background:linear-gradient(135deg,#1e3a8a,#2563eb); padding:25px; color:#ffffff;">
            <h2 style="margin:0; font-size:22px;">قسيمة المرتب</h2>
            <p style="margin:8px 0 0; font-size:15px;">{{ $salary->salaryMonth->monthName }}</p>
        </div>

        <div style="padding:25px;">
            <p style="margin:0 0 5px; color:#64748b; font-size:13px;">الموظف</p>
            <h3 style="margin:0 0 20px; color:#1e3a8a; font-size:20px;">{{ $salary->employee->name }}</h3>

            <table style="width:100%; border-collapse:collapse; font-size:15px;">
                <tr style="background:#eff6ff; color:#1e3a8a;">
                    <th style="padding:10px; text-align:right;">البيان</th>
                    <th style="padding:10px; text-align:left;">المبلغ</th>
                </tr>
                <tr>
                    <td style="padding:10px; border-bottom:1px solid #e2e8f0;">المرتب الأساسي</td>
                    <td style="padding:10px; border-bottom:1px solid #e2e8f0; text-align:left;">{{ number_format((float) $salary->basic_salary, 2) }}</td>
                </tr>
                <tr>
                    <td style="padding:10px; border-bottom:1px solid #e2e8f0;">الإضافي</td>
                    <td style="padding:10px; border-bottom:1px solid #e2e8f0; text-align:left;">{{ number_format((float) $salary->additions, 2) }}</td>
                </tr>
                <tr>
                    <td style="padding:10px; border-bottom:1px solid #e2e8f0;">الخصومات</td>
                    <td style="padding:10px; border-bottom:1px solid #e2e8f0; text-align:left;">{{ number_format((float) $salary->deductions, 2) }}</td>
                </tr>
                <tr style="background:#dcfce7;">
                    <td style="padding:12px; font-weight:bold; color:#166534;">الصافي</td>
                    <td style="padding:12px; font-weight:bold; color:#166534; text-align:left;">{{ number_format((float) $salary->net_salary, 2) }}</td>
                </tr>
            </table>

            @if($salary->notes)
                <p style="margin:18px 0 0; color:#64748b; font-size:13px;">ملاحظات: {{ $salary->notes }}</p>
            @endif

            <p style="margin:22px 0 0; color:#94a3b8; font-size:12px;">ده إيميل تلقائي من نظام المرتبات والشئون.</p>
        </div>
    </div>
</body>
</html>
