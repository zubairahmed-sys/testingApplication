<?php

namespace App\Http\Controllers\Admin;

use App\Exports\EnrollmentStatusExport;
use App\Http\Controllers\Controller;
use App\Models\BenefitCategory;
use App\Models\EnrollmentStatus;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function index(Request $request)
    {
        $query = $this->buildQuery($request);
        $rows = $query->paginate(20);
        $rows->appends($request->query());

        $clients = User::query()
            ->where('role', 'client')
            ->orderBy('name')
            ->get(['id', 'name']);

        $benefitTypes = BenefitCategory::query()
            ->where('is_active', true)
            ->select('name')
            ->distinct()
            ->orderBy('name')
            ->pluck('name');

        $statuses = EnrollmentStatus::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('admin.exports.index', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Exports',
            'user' => auth('admin')->user(),
            'rows' => $rows,
            'clients' => $clients,
            'benefitTypes' => $benefitTypes,
            'statuses' => $statuses,
            'filters' => $request->only(['company_id', 'from_date', 'to_date', 'benefit_type', 'status']),
        ]);
    }

    public function download(Request $request): BinaryFileResponse
    {
        $data = $request->validate([
            'format' => ['required', 'in:csv,xlsx'],
            'company_id' => ['nullable'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date'],
            'benefit_type' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
        ]);

        $rows = $this->buildQuery($request)->get();
        $export = new EnrollmentStatusExport($rows);

        $format = $data['format'];
        $fileName = 'enrollment-export-' . now()->format('Ymd_His') . '.' . $format;
        $writerType = $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX;

        $this->auditLogger->log(
            auth('admin')->user(),
            'export_downloaded',
            'enrollment_export',
            null,
            ['format' => $format, 'filters' => $request->only(['company_id', 'from_date', 'to_date', 'benefit_type', 'status'])]
        );

        return Excel::download($export, $fileName, $writerType);
    }

    private function buildQuery(Request $request): Builder
    {
        $companyId = $request->input('company_id');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $benefitType = $request->input('benefit_type');
        $status = $request->input('status');

        $query = DB::table('users as employees')
            ->leftJoin('employee_profiles', 'employee_profiles.employee_user_id', '=', 'employees.id')
            ->leftJoin('users as clients', 'clients.id', '=', 'employee_profiles.client_user_id')
            ->leftJoin('employee_forms', 'employee_forms.employee_user_id', '=', 'employees.id')
            ->leftJoin('client_plan_assignments', function ($join) {
                $join->on('client_plan_assignments.client_user_id', '=', 'clients.id')
                    ->where('client_plan_assignments.is_active', true);
            })
            ->leftJoin('plans', 'plans.id', '=', 'client_plan_assignments.plan_id')
            ->leftJoin('benefit_categories', 'benefit_categories.id', '=', 'plans.benefit_category_id')
            ->leftJoin('plan_coverages', 'plan_coverages.plan_id', '=', 'plans.id')
            ->leftJoin('coverage_tiers', 'coverage_tiers.id', '=', 'plan_coverages.coverage_tier_id')
            ->leftJoin('enrollment_statuses', 'enrollment_statuses.id', '=', 'employee_forms.enrollment_status_id')
            ->where('employees.role', 'employee')
            ->select([
                'employees.id as employee_id',
                'employees.name as employee_name',
                'employees.email as employee_email',
                'clients.name as client_name',
                'benefit_categories.name as benefit_type',
                'plans.name as plan_name',
                'plan_coverages.monthly_cost',
                'plan_coverages.pay_period_deduction',
                'coverage_tiers.name as coverage_tier',
                DB::raw("COALESCE(enrollment_statuses.code, employee_forms.status, 'not_started') as form_status"),
                'employee_forms.submitted_at',
                'employee_forms.notes',
            ]);

        if (!empty($companyId)) {
            if ($companyId === 'unassigned') {
                $query->whereNull('employee_profiles.client_user_id');
            } else {
                $query->where('employee_profiles.client_user_id', $companyId);
            }
        }

        if (!empty($fromDate)) {
            $query->whereDate('employee_forms.submitted_at', '>=', $fromDate);
        }

        if (!empty($toDate)) {
            $query->whereDate('employee_forms.submitted_at', '<=', $toDate);
        }

        if (!empty($benefitType)) {
            $query->where('benefit_categories.name', $benefitType);
        }

        if (!empty($status)) {
            if ($status === 'not_started') {
                $query->where(function ($scope) {
                    $scope->whereNull('employee_forms.id')
                        ->orWhere('employee_forms.status', 'not_started')
                        ->orWhere('enrollment_statuses.code', 'not_started');
                });
            } else {
                $query->where(function ($scope) use ($status) {
                    $scope->where('employee_forms.status', $status)
                        ->orWhere('enrollment_statuses.code', $status);
                });
            }
        }

        return $query
            ->orderBy('clients.name')
            ->orderBy('employees.name')
            ->orderBy('benefit_categories.name');
    }
}
