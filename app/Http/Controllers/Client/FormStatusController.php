<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\EmployeeProfile;
use App\Models\EnrollmentStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FormStatusController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $client */
        $client = auth('client')->user();
        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', ''));
        $baseEmployeeQuery = User::query()
            ->where('role', 'employee')
            ->whereHas('employeeProfile', function (Builder $query) use ($client) {
                $query->where('client_user_id', $client->id);
            });

        $employees = (clone $baseEmployeeQuery)
            ->with(['employeeProfile', 'employeeForm.enrollmentStatus', 'employeeEnrollment.status'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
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
            ->orderByDesc('id')
            ->paginate(10);
        $employees->appends($request->query());

        $statuses = EnrollmentStatus::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['code', 'label', 'badge_class']);
        $totalEmployees = (clone $baseEmployeeQuery)->count();
        $submittedEmployees = (clone $baseEmployeeQuery)
            ->whereHas('employeeForm', function (Builder $query) {
                $query->whereIn('status', ['submitted', 'approved']);
            })
            ->count();
        $notStartedEmployees = (clone $baseEmployeeQuery)
            ->where(function (Builder $query) {
                $query->whereDoesntHave('employeeForm')
                    ->orWhereHas('employeeForm', function (Builder $subQuery) {
                        $subQuery->where('status', 'not_started');
                    });
            })
            ->count();
        $submissionRate = $totalEmployees > 0
            ? (int) round(($submittedEmployees / $totalEmployees) * 100)
            : 0;

        $statusProgress = $statuses->map(function ($statusItem) use ($baseEmployeeQuery, $totalEmployees) {
            $scopedQuery = (clone $baseEmployeeQuery);
            if ($statusItem->code === 'not_started') {
                $scopedQuery->where(function (Builder $query) {
                    $query->whereDoesntHave('employeeForm')
                        ->orWhereHas('employeeForm', function (Builder $subQuery) {
                            $subQuery->where('status', 'not_started');
                        });
                });
            } else {
                $scopedQuery->whereHas('employeeForm', function (Builder $query) use ($statusItem) {
                    $query->where('status', $statusItem->code);
                });
            }

            $count = $scopedQuery->count();

            $percent = $totalEmployees > 0
                ? (int) round(($count / $totalEmployees) * 100)
                : 0;

            return [
                'code' => $statusItem->code,
                'label' => $statusItem->label,
                'badge_class' => $statusItem->badge_class,
                'count' => $count,
                'percent' => $percent,
            ];
        });

        return view('client.forms.status', [
            'roleKey' => 'client',
            'roleLabel' => 'Client',
            'pageTitle' => 'Employee Form Status',
            'user' => $client,
            'employees' => $employees,
            'statuses' => $statuses,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
            'summary' => [
                'total_employees' => $totalEmployees,
                'submitted_employees' => $submittedEmployees,
                'not_started_employees' => $notStartedEmployees,
                'submission_rate' => $submissionRate,
            ],
            'statusProgress' => $statusProgress,
        ]);
    }

    public function show(User $employee): View
    {
        /** @var User $client */
        $client = auth('client')->user();
        $this->ensureClientEmployee($employee, $client);

        $employee->load([
            'employeeProfile',
            'dependents',
            'beneficiaries',
            'employeeForm.enrollmentStatus',
            'employeeEnrollment.status',
            'employeeEnrollment.elections.plan.benefitCategory',
            'employeeEnrollment.elections.coverageTier',
            'employeeEnrollment.elections.status',
        ]);

        return view('client.forms.show', [
            'roleKey' => 'client',
            'roleLabel' => 'Client',
            'pageTitle' => 'Employee Enrollment Detail',
            'user' => $client,
            'employee' => $employee,
        ]);
    }

    private function ensureClientEmployee(User $employee, User $client): void
    {
        abort_if($employee->role !== 'employee', 404);

        $isOwnedByClient = EmployeeProfile::query()
            ->where('employee_user_id', $employee->id)
            ->where('client_user_id', $client->id)
            ->exists();

        abort_if(!$isOwnedByClient, 404);
    }
}
