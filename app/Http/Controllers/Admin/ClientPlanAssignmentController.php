<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientPlanAssignmentController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function edit(User $client): View
    {
        $this->ensureClientRole($client);

        $plans = Plan::query()
            ->with('benefitCategory')
            ->orderBy('benefit_category_id')
            ->orderBy('name')
            ->get();

        $assignedPlanIds = $client->assignedPlans()
            ->wherePivot('is_active', true)
            ->pluck('plans.id')
            ->all();

        return view('admin.clients.assign-plans', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Assign Plans to Client',
            'user' => auth('admin')->user(),
            'client' => $client,
            'plans' => $plans,
            'assignedPlanIds' => $assignedPlanIds,
        ]);
    }

    public function update(Request $request, User $client): RedirectResponse
    {
        $this->ensureClientRole($client);

        $data = $request->validate([
            'plan_ids' => ['nullable', 'array'],
            'plan_ids.*' => ['integer', 'exists:plans,id'],
        ]);

        $selectedIds = collect($data['plan_ids'] ?? [])
            ->mapWithKeys(fn ($id) => [(int) $id => ['is_active' => true]])
            ->all();

        $client->assignedPlans()->sync($selectedIds);

        $this->auditLogger->log(
            auth('admin')->user(),
            'client_plan_assignments_updated',
            'user',
            $client->id,
            ['plan_ids' => array_keys($selectedIds)]
        );

        return redirect()
            ->route('admin.clients.assign-plans.edit', $client)
            ->with('status', 'Plan assignments updated successfully.');
    }

    private function ensureClientRole(User $client): void
    {
        abort_if($client->role !== 'client', 404);
    }
}
