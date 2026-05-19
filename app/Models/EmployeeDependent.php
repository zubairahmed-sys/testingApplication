<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeDependent extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_user_id',
        'full_name',
        'relationship',
        'ssn',
        'date_of_birth',
        'gender',
        'medical_plan',
        'dental_plan',
        'vision_plan',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_user_id');
    }
}
