<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EnrollmentStatus;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $clientId = $request->input('client_id');
        $status = (string) $request->input('status', '');
        $statuses = EnrollmentStatus::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $employees = User::query()
            ->where('role', 'employee')
            ->with(['employeeProfile.client:id,name', 'employeeForm.enrollmentStatus'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->when(!empty($clientId), function ($query) use ($clientId) {
                if ($clientId === 'unassigned') {
                    $query->where(function ($scope) {
                        $scope->whereDoesntHave('employeeProfile')
                            ->orWhereHas('employeeProfile', function ($subQuery) {
                                $subQuery->whereNull('client_user_id');
                            });
                    });

                    return;
                }

                $query->whereHas('employeeProfile', function ($subQuery) use ($clientId) {
                    $subQuery->where('client_user_id', $clientId);
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                if ($status === 'not_started') {
                    $query->where(function ($scope) {
                        $scope->whereDoesntHave('employeeForm')
                            ->orWhereHas('employeeForm', function ($subQuery) {
                                $subQuery->where('status', 'not_started');
                            });
                    });

                    return;
                }

                $query->whereHas('employeeForm', function ($subQuery) use ($status) {
                    $subQuery->whereHas('enrollmentStatus', function ($statusQuery) use ($status) {
                        $statusQuery->where('code', $status);
                    });
                });
            })
            ->latest()
            ->paginate(10);

        $employees->appends($request->query());

        $clients = User::query()
            ->where('role', 'client')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.enrollments.status', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Enrollment Status',
            'user' => auth('admin')->user(),
            'employees' => $employees,
            'clients' => $clients,
            'filters' => [
                'search' => $search,
                'client_id' => $clientId,
                'status' => $status,
            ],
            'statuses' => $statuses,
        ]);
    }

    public function edit(User $employee): View
    {
        abort_if($employee->role !== 'employee', 404);

        $employee->load(['employeeProfile.client:id,name,email', 'employeeForm']);
        $statuses = EnrollmentStatus::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('admin.enrollments.edit', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Update Enrollment Status',
            'user' => auth('admin')->user(),
            'employee' => $employee,
            'statuses' => $statuses,
        ]);
    }

    public function update(Request $request, User $employee): RedirectResponse
    {
        abort_if($employee->role !== 'employee', 404);

        $data = $request->validate([
            'status' => ['required', 'exists:enrollment_statuses,code'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $status = EnrollmentStatus::where('code', $data['status'])->first();

        $form = $employee->employeeForm()->firstOrNew();
        $form->status = $status?->code ?? $data['status'];
        $form->enrollment_status_id = $status?->id;
        $form->notes = $data['notes'] ?? null;

        if ($data['status'] === 'submitted' && !$form->submitted_at) {
            $form->submitted_at = now();
        }

        if (in_array($data['status'], ['not_started', 'draft', 'pending'], true)) {
            $form->submitted_at = null;
        }

        $form->save();

        $employee->employeeEnrollment()->updateOrCreate(
            ['employee_user_id' => $employee->id],
            [
                'enrollment_status_id' => $status?->id,
                'submitted_at' => in_array($data['status'], ['submitted', 'approved'], true) ? ($form->submitted_at ?? now()) : null,
            ]
        );

        $this->auditLogger->log(
            auth('admin')->user(),
            'employee_enrollment_status_updated',
            'user',
            $employee->id,
            ['status' => $form->status]
        );

        return redirect()
            ->route('admin.enrollments.status')
            ->with('status', 'Enrollment status updated successfully.');
    }
}
