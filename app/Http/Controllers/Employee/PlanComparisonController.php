<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PlanComparisonService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PlanComparisonController extends Controller
{
    public function __construct(private readonly PlanComparisonService $planComparisonService)
    {
    }

    public function show(): View|RedirectResponse
    {
        /** @var User $employee */
        $employee = Auth::guard('employee')->user();
        $employee->load('employeeProfile.client');

        $client = $employee->employeeProfile?->client;
        if (! $client) {
            return redirect()
                ->route('employee.dashboard')
                ->with('status', 'No employer is associated with your profile.');
        }

        $assignedPlans = $client->assignedPlans()
            ->wherePivot('is_active', true)
            ->where('plans.is_active', true)
            ->with(['benefitCategory', 'coverages.coverageTier', 'networkBenefits'])
            ->orderBy('plans.name')
            ->get();

        if ($assignedPlans->isEmpty()) {
            return redirect()
                ->route('employee.enrollment.form')
                ->with('status', 'No plans are assigned for comparison yet.');
        }

        $sections = [];
        foreach ($assignedPlans->groupBy('benefit_category_id') as $categoryId => $plansInCategory) {
            /** @var \App\Models\BenefitCategory|null $category */
            $category = $plansInCategory->first()?->benefitCategory;
            $sections[] = [
                'category_name' => $category?->name ?? 'Benefits',
                'comparison' => $this->planComparisonService->buildComparisonTable($plansInCategory),
            ];
        }

        return view('employee.plans.compare', [
            'roleKey' => 'employee',
            'roleLabel' => 'Employee',
            'pageTitle' => 'Compare plans',
            'user' => $employee,
            'client' => $client,
            'sections' => $sections,
        ]);
    }
}
