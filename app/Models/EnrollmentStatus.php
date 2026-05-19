<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EnrollmentStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'label',
        'badge_class',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function employeeForms(): HasMany
    {
        return $this->hasMany(EmployeeForm::class);
    }

    public function employeeEnrollments(): HasMany
    {
        return $this->hasMany(EmployeeEnrollment::class);
    }
}
