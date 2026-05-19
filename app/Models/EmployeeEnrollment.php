<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmployeeEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_user_id',
        'enrollment_status_id',
        'submitted_at',
        'authorization_accepted_at',
        'signature_name',
        'signature_email',
        'signature_date',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'authorization_accepted_at' => 'datetime',
        'signature_date' => 'date',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_user_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(EnrollmentStatus::class, 'enrollment_status_id');
    }

    public function elections(): HasMany
    {
        return $this->hasMany(EnrollmentElection::class);
    }
}
