<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'provider',
        'benefit_category_id',
        'category',
        'monthly_cost',
        'is_active',
        'description',
        'plan_document_path',
        'effective_from',
        'effective_to',
    ];

    protected $casts = [
        'monthly_cost' => 'decimal:2',
        'is_active' => 'boolean',
        'effective_from' => 'date',
        'effective_to' => 'date',
    ];

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'client_plan_assignments', 'plan_id', 'client_user_id')
            ->withPivot('is_active')
            ->withTimestamps();
    }

    public function benefitCategory(): BelongsTo
    {
        return $this->belongsTo(BenefitCategory::class);
    }

    public function coverages(): HasMany
    {
        return $this->hasMany(PlanCoverage::class);
    }

    public function networkBenefits(): HasMany
    {
        return $this->hasMany(PlanNetworkBenefit::class);
    }
}
