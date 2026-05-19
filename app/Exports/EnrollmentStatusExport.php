<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EnrollmentStatusExport implements FromCollection, WithHeadings
{
    public function __construct(private readonly Collection $rows)
    {
    }

    public function collection(): Collection
    {
        return $this->rows->map(function ($row) {
            return [
                'client_name' => $row->client_name ?? 'Unassigned',
                'employee_name' => $row->employee_name,
                'employee_email' => $row->employee_email,
                'benefit_type' => $row->benefit_type ?? 'N/A',
                'plan_name' => $row->plan_name ?? 'N/A',
                'coverage_tier' => $row->coverage_tier ?? 'N/A',
                'monthly_cost' => $row->monthly_cost ?? 0,
                'pay_period_deduction' => $row->pay_period_deduction ?? 0,
                'status' => $row->form_status ?? 'not_started',
                'submitted_at' => $row->submitted_at,
                'notes' => $row->notes,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Company',
            'Employee Name',
            'Employee Email',
            'Benefit Type',
            'Plan Name',
            'Coverage Type',
            'Monthly Cost',
            'Per Pay Deduction',
            'Enrollment Status',
            'Submitted At',
            'Notes',
        ];
    }
}
