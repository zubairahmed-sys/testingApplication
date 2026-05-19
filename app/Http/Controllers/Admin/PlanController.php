<?php

namespace App\Http\Controllers\Admin;

use App\Models\BenefitCategory;
use App\Models\BenefitNetworkFieldDefinition;
use App\Models\CoverageTier;
use App\Models\Plan;
use App\Models\PlanCoverage;
use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use App\Services\PlanNetworkBenefitSync;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
        private readonly PlanNetworkBenefitSync $networkBenefitSync,
    ) {
    }

    public function index(): View
    {
        $plans = Plan::query()
            ->with('benefitCategory')
            ->latest()
            ->paginate(10);

        return view('admin.plans.index', [
            'roleKey'   => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Manage Plans',
            'user'      => auth('admin')->user(),
            'plans'     => $plans,
        ]);
    }

    public function create(): View
    {
        $categories = BenefitCategory::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $tiers = CoverageTier::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.plans.create', [
            'roleKey'   => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Create Plan',
            'user'      => auth('admin')->user(),
            'categories' => $categories,
            'tiers'      => $tiers,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data     = $this->validatedData($request);
        $category = BenefitCategory::find($data['benefit_category_id']);
        $data['category'] = $category?->name;

        // Extract non-fillable keys before creating the plan
        $networkBenefitsInput = $data['network_benefits'] ?? null;
        $coveragesInput       = $data['coverages'] ?? [];
        unset($data['network_benefits'], $data['plan_document'], $data['coverages']);

        // Handle PDF upload — store directly in public/uploads/plan-documents/
        if ($request->hasFile('plan_document')) {
            $data['plan_document_path'] = $this->storePlanDocument($request);
        }

        $plan = Plan::create($data);

        $this->networkBenefitSync->syncDynamic($plan, $networkBenefitsInput);

        $usedTierIds = [];
        foreach ($coveragesInput as $row) {
            $tierId = (int) ($row['coverage_tier_id'] ?? 0);
            if ($tierId <= 0 || in_array($tierId, $usedTierIds, true)) {
                continue;
            }
            $plan->coverages()->create([
                'coverage_tier_id'             => $tierId,
                'monthly_cost'                 => (float) ($row['monthly_cost'] ?? 0),
                'renewal_monthly_cost'         => isset($row['renewal_monthly_cost']) && $row['renewal_monthly_cost'] !== '' ? (float) $row['renewal_monthly_cost'] : null,
                'pay_period_deduction'         => isset($row['pay_period_deduction']) && $row['pay_period_deduction'] !== '' ? (float) $row['pay_period_deduction'] : null,
                'renewal_pay_period_deduction' => isset($row['renewal_pay_period_deduction']) && $row['renewal_pay_period_deduction'] !== '' ? (float) $row['renewal_pay_period_deduction'] : null,
                'is_active'                    => true,
            ]);
            $usedTierIds[] = $tierId;
        }

        $this->auditLogger->log(
            auth('admin')->user(),
            'plan_created',
            'plan',
            $plan->id,
            ['name' => $plan->name]
        );

        return redirect()->route('admin.plans.show', $plan)
            ->with('status', 'Plan created successfully. You can add or edit coverage tiers below.');
    }

    public function edit(Request $request, Plan $plan): View
    {
        $plan->load(['benefitCategory', 'coverages.coverageTier', 'networkBenefits']);

        $categories = BenefitCategory::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $tiers = CoverageTier::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $editingCoverage = null;
        if ($request->filled('edit_coverage')) {
            $editingCoverage = $plan->coverages->firstWhere('id', (int) $request->input('edit_coverage'));
        }

        // Build benefit rows for the repeater from plan-specific definitions.
        $networkBenefitRows = BenefitNetworkFieldDefinition::query()
            ->where('plan_id', $plan->id)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($def) => [
                'label' => $def->label,
                'in'    => $plan->networkBenefits->firstWhere('benefit_network_field_definition_id', $def->id)?->in_network_value ?? '',
                'out'   => $plan->networkBenefits->firstWhere('benefit_network_field_definition_id', $def->id)?->out_of_network_value ?? '',
            ]);

        // For plans created before the dynamic form existed, pre-fill from seeded definitions.
        if ($networkBenefitRows->isEmpty() && $plan->benefit_category_id) {
            $networkBenefitRows = BenefitNetworkFieldDefinition::query()
                ->where('benefit_category_id', $plan->benefit_category_id)
                ->whereNull('plan_id')
                ->orderBy('sort_order')
                ->get()
                ->map(fn ($def) => [
                    'label' => $def->label,
                    'in'    => $plan->networkBenefits->firstWhere('benefit_network_field_definition_id', $def->id)?->in_network_value ?? '',
                    'out'   => $plan->networkBenefits->firstWhere('benefit_network_field_definition_id', $def->id)?->out_of_network_value ?? '',
                ]);
        }

        return view('admin.plans.edit', [
            'roleKey'            => 'admin',
            'roleLabel'          => 'Admin',
            'pageTitle'          => 'Edit Plan',
            'user'               => auth('admin')->user(),
            'plan'               => $plan,
            'categories'         => $categories,
            'tiers'              => $tiers,
            'editingCoverage'    => $editingCoverage,
            'networkBenefitRows' => $networkBenefitRows,
        ]);
    }

    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $data     = $this->validatedData($request);
        $category = BenefitCategory::find($data['benefit_category_id']);
        $data['category'] = $category?->name;

        $networkBenefitsInput = $data['network_benefits'] ?? null;
        unset($data['network_benefits'], $data['plan_document']);

        // Handle PDF upload — replace existing file if a new one is provided
        if ($request->hasFile('plan_document')) {
            $this->deletePlanDocument($plan->plan_document_path);
            $data['plan_document_path'] = $this->storePlanDocument($request);
        }

        $plan->update($data);

        // syncDynamic always clears and recreates, so no separate clearForPlan needed
        $this->networkBenefitSync->syncDynamic($plan, $networkBenefitsInput);

        $this->auditLogger->log(
            auth('admin')->user(),
            'plan_updated',
            'plan',
            $plan->id,
            ['name' => $plan->name]
        );

        return redirect()->route('admin.plans.index')
            ->with('status', 'Plan updated successfully.');
    }

    public function show(Request $request, Plan $plan): View
    {
        $plan->load(['benefitCategory', 'coverages.coverageTier', 'networkBenefits.definition']);

        $tiers = CoverageTier::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $editingCoverage = null;
        if ($request->filled('edit_coverage')) {
            $editingCoverage = $plan->coverages->firstWhere('id', (int) $request->input('edit_coverage'));
        }

        // Load plan-specific definitions; fall back to category-wide seeded ones.
        $networkDefinitions = BenefitNetworkFieldDefinition::query()
            ->where('plan_id', $plan->id)
            ->orderBy('sort_order')
            ->get();

        if ($networkDefinitions->isEmpty() && $plan->benefit_category_id) {
            $networkDefinitions = BenefitNetworkFieldDefinition::query()
                ->where('benefit_category_id', $plan->benefit_category_id)
                ->whereNull('plan_id')
                ->orderBy('sort_order')
                ->get();
        }

        return view('admin.plans.show', [
            'roleKey'            => 'admin',
            'roleLabel'          => 'Admin',
            'pageTitle'          => 'Plan Details',
            'user'               => auth('admin')->user(),
            'plan'               => $plan,
            'tiers'              => $tiers,
            'editingCoverage'    => $editingCoverage,
            'networkDefinitions' => $networkDefinitions,
        ]);
    }

    public function destroy(Plan $plan): RedirectResponse
    {
        $planId = $plan->id;
        $name   = $plan->name;

        // Clean up PDF and network benefit data before deletion
        $this->deletePlanDocument($plan->plan_document_path);
        $this->networkBenefitSync->clearForPlan($plan);

        $plan->delete();

        $this->auditLogger->log(
            auth('admin')->user(),
            'plan_deleted',
            'plan',
            $planId,
            ['name' => $name]
        );

        return redirect()->route('admin.plans.index')
            ->with('status', 'Plan deleted successfully.');
    }

    public function storeCoverage(Request $request, Plan $plan): RedirectResponse
    {
        $data = $request->validate([
            'coverage_tier_id'             => ['required', 'exists:coverage_tiers,id'],
            'monthly_cost'                 => ['required', 'numeric', 'min:0'],
            'renewal_monthly_cost'         => ['nullable', 'numeric', 'min:0'],
            'pay_period_deduction'         => ['nullable', 'numeric', 'min:0'],
            'renewal_pay_period_deduction' => ['nullable', 'numeric', 'min:0'],
            'is_active'                    => ['nullable', 'boolean'],
        ]);
        $data['plan_id']   = $plan->id;
        $data['is_active'] = (bool) ($data['is_active'] ?? true);
        $data['pay_period_deduction'] = isset($data['pay_period_deduction']) && $data['pay_period_deduction'] !== ''
            ? (float) $data['pay_period_deduction']
            : null;
        $data['renewal_monthly_cost'] = isset($data['renewal_monthly_cost']) && $data['renewal_monthly_cost'] !== ''
            ? (float) $data['renewal_monthly_cost']
            : null;
        $data['renewal_pay_period_deduction'] = isset($data['renewal_pay_period_deduction']) && $data['renewal_pay_period_deduction'] !== ''
            ? (float) $data['renewal_pay_period_deduction']
            : null;

        $exists = $plan->coverages()->where('coverage_tier_id', $data['coverage_tier_id'])->exists();
        if ($exists) {
            return redirect()->route('admin.plans.show', $plan)
                ->with('error', 'This coverage tier is already added to the plan.');
        }

        $coverage = $plan->coverages()->create($data);

        $this->auditLogger->log(
            auth('admin')->user(),
            'plan_coverage_created',
            'plan_coverage',
            $coverage->id,
            ['plan_id' => $plan->id, 'coverage_tier_id' => $coverage->coverage_tier_id]
        );

        $redirectTo = $request->input('redirect_to') === 'edit'
            ? route('admin.plans.edit', $plan)
            : route('admin.plans.show', $plan);

        return redirect()->to($redirectTo)->with('status', 'Coverage added successfully.');
    }

    public function updateCoverage(Request $request, Plan $plan, PlanCoverage $plan_coverage): RedirectResponse
    {
        if ($plan_coverage->plan_id !== $plan->id) {
            abort(404);
        }

        $data = $request->validate([
            'monthly_cost'                 => ['required', 'numeric', 'min:0'],
            'renewal_monthly_cost'         => ['nullable', 'numeric', 'min:0'],
            'pay_period_deduction'         => ['nullable', 'numeric', 'min:0'],
            'renewal_pay_period_deduction' => ['nullable', 'numeric', 'min:0'],
            'is_active'                    => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = (bool) ($data['is_active'] ?? true);
        $data['pay_period_deduction'] = isset($data['pay_period_deduction']) && $data['pay_period_deduction'] !== ''
            ? (float) $data['pay_period_deduction']
            : null;
        $data['renewal_monthly_cost'] = isset($data['renewal_monthly_cost']) && $data['renewal_monthly_cost'] !== ''
            ? (float) $data['renewal_monthly_cost']
            : null;
        $data['renewal_pay_period_deduction'] = isset($data['renewal_pay_period_deduction']) && $data['renewal_pay_period_deduction'] !== ''
            ? (float) $data['renewal_pay_period_deduction']
            : null;

        $plan_coverage->update($data);

        $this->auditLogger->log(
            auth('admin')->user(),
            'plan_coverage_updated',
            'plan_coverage',
            $plan_coverage->id,
            ['plan_id' => $plan->id]
        );

        $redirectTo = $request->input('redirect_to') === 'edit'
            ? route('admin.plans.edit', $plan)
            : route('admin.plans.show', $plan);

        return redirect()->to($redirectTo)->with('status', 'Coverage updated successfully.');
    }

    public function destroyCoverage(Request $request, Plan $plan, PlanCoverage $plan_coverage): RedirectResponse
    {
        if ($plan_coverage->plan_id !== $plan->id) {
            abort(404);
        }
        $plan_coverage->delete();

        $this->auditLogger->log(
            auth('admin')->user(),
            'plan_coverage_deleted',
            'plan_coverage',
            $plan_coverage->id,
            ['plan_id' => $plan->id]
        );

        $redirectTo = $request->input('redirect_to') === 'edit'
            ? route('admin.plans.edit', $plan)
            : route('admin.plans.show', $plan);

        return redirect()->to($redirectTo)->with('status', 'Coverage removed successfully.');
    }

    /**
     * Store an uploaded PDF in public/uploads/plan-documents/ and return the relative path.
     */
    private function storePlanDocument(Request $request): string
    {
        $file      = $request->file('plan_document');
        $original  = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $filename  = time() . '_' . Str::slug($original) . '.pdf';
        $directory = public_path('uploads/plan-documents');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $file->move($directory, $filename);

        return 'uploads/plan-documents/' . $filename;
    }

    /**
     * Delete a plan PDF from public/ by its relative path (e.g. uploads/plan-documents/x.pdf).
     */
    private function deletePlanDocument(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name'                                         => ['required', 'string', 'max:255'],
            'provider'                                     => ['nullable', 'string', 'max:255'],
            'benefit_category_id'                          => ['required', 'exists:benefit_categories,id'],
            'monthly_cost'                                 => ['required', 'numeric', 'min:0'],
            'is_active'                                    => ['nullable', 'boolean'],
            'description'                                  => ['nullable', 'string'],
            'effective_from'                               => ['nullable', 'date'],
            'effective_to'                                 => ['nullable', 'date', 'after_or_equal:effective_from'],
            'plan_document'                                => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'network_benefits'                             => ['nullable', 'array'],
            'network_benefits.*.label'                     => ['nullable', 'string', 'max:255'],
            'network_benefits.*.in'                        => ['nullable', 'string', 'max:500'],
            'network_benefits.*.out'                       => ['nullable', 'string', 'max:500'],
            'coverages'                                    => ['nullable', 'array'],
            'coverages.*.coverage_tier_id'                 => ['nullable', 'integer', 'exists:coverage_tiers,id'],
            'coverages.*.monthly_cost'                     => ['nullable', 'numeric', 'min:0'],
            'coverages.*.renewal_monthly_cost'             => ['nullable', 'numeric', 'min:0'],
            'coverages.*.pay_period_deduction'             => ['nullable', 'numeric', 'min:0'],
            'coverages.*.renewal_pay_period_deduction'     => ['nullable', 'numeric', 'min:0'],
        ]);
    }
}
