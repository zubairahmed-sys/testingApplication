<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeBeneficiary extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_user_id',
        'full_name',
        'relationship',
        'allocation_percent',
    ];

    protected $casts = [
        'allocation_percent' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_user_id');
    }
}
