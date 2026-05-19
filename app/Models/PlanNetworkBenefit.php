<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlanNetworkBenefit extends Model
{
    protected $fillable = [
        'plan_id',
        'benefit_network_field_definition_id',
        'in_network_value',
        'out_of_network_value',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function definition(): BelongsTo
    {
        return $this->belongsTo(BenefitNetworkFieldDefinition::class, 'benefit_network_field_definition_id');
    }
}
