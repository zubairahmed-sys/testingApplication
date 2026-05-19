<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlanCoverage extends Model
{
    use HasFactory;

    protected $fillable = [
        'plan_id',
        'coverage_tier_id',
        'monthly_cost',
        'renewal_monthly_cost',
        'pay_period_deduction',
        'renewal_pay_period_deduction',
        'is_active',
    ];

    protected $casts = [
        'monthly_cost' => 'decimal:2',
        'renewal_monthly_cost' => 'decimal:2',
        'pay_period_deduction' => 'decimal:2',
        'renewal_pay_period_deduction' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function coverageTier(): BelongsTo
    {
        return $this->belongsTo(CoverageTier::class);
    }
}
