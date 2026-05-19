<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EnrollmentElection extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_enrollment_id',
        'plan_id',
        'coverage_tier_id',
        'enrollment_status_id',
        'monthly_cost_snapshot',
        'renewal_monthly_cost_snapshot',
        'pay_period_deduction_snapshot',
        'renewal_pay_period_deduction_snapshot',
        'decline_reason',
    ];

    protected $casts = [
        'monthly_cost_snapshot' => 'decimal:2',
        'renewal_monthly_cost_snapshot' => 'decimal:2',
        'pay_period_deduction_snapshot' => 'decimal:2',
        'renewal_pay_period_deduction_snapshot' => 'decimal:2',
    ];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(EmployeeEnrollment::class, 'employee_enrollment_id');
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function coverageTier(): BelongsTo
    {
        return $this->belongsTo(CoverageTier::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(EnrollmentStatus::class, 'enrollment_status_id');
    }
}
