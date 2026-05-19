<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BenefitNetworkFieldDefinition extends Model
{
    protected $fillable = [
        'plan_id',
        'benefit_category_id',
        'code',
        'label',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function benefitCategory(): BelongsTo
    {
        return $this->belongsTo(BenefitCategory::class);
    }

    public function planNetworkBenefits(): HasMany
    {
        return $this->hasMany(PlanNetworkBenefit::class);
    }
}
