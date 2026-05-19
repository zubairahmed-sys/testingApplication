<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Plan;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'city',
        'state',
        'zip',
        'gender',
        'profile_image',
        'enrollment_opens_on',
        'enrollment_closes_on',
        'coverage_effective_date',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'enrollment_opens_on' => 'date',
        'enrollment_closes_on' => 'date',
        'coverage_effective_date' => 'date',
    ];

    public function assignedPlans(): BelongsToMany
    {
        return $this->belongsToMany(Plan::class, 'client_plan_assignments', 'client_user_id', 'plan_id')
            ->withPivot('is_active')
            ->withTimestamps();
    }

    public function employeeProfile(): HasOne
    {
        return $this->hasOne(EmployeeProfile::class, 'employee_user_id');
    }

    public function employeeForm(): HasOne
    {
        return $this->hasOne(EmployeeForm::class, 'employee_user_id');
    }

    public function employeeEnrollment(): HasOne
    {
        return $this->hasOne(EmployeeEnrollment::class, 'employee_user_id');
    }

    public function dependents(): HasMany
    {
        return $this->hasMany(EmployeeDependent::class, 'employee_user_id');
    }

    public function beneficiaries(): HasMany
    {
        return $this->hasMany(EmployeeBeneficiary::class, 'employee_user_id');
    }
}
