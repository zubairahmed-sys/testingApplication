<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoverageTier;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CoverageTierController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function index(): View
    {
        $tiers = CoverageTier::query()
            ->withCount('planCoverages')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.coverage-tiers.index', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Coverage Tiers',
            'user' => auth('admin')->user(),
            'tiers' => $tiers,
        ]);
    }

    public function create(): View
    {
        return view('admin.coverage-tiers.create', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'New Coverage Tier',
            'user' => auth('admin')->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:100', 'unique:coverage_tiers,code'],
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = (bool) ($data['is_active'] ?? true);

        $tier = CoverageTier::create($data);

        $this->auditLogger->log(
            auth('admin')->user(),
            'coverage_tier_created',
            'coverage_tier',
            $tier->id,
            ['name' => $tier->name]
        );

        return redirect()->route('admin.coverage-tiers.index')
            ->with('status', 'Coverage tier created successfully.');
    }

    public function edit(CoverageTier $coverage_tier): View
    {
        return view('admin.coverage-tiers.edit', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Edit Coverage Tier',
            'user' => auth('admin')->user(),
            'tier' => $coverage_tier,
        ]);
    }

    public function update(Request $request, CoverageTier $coverage_tier): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:100', 'unique:coverage_tiers,code,' . $coverage_tier->id],
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = (bool) ($data['is_active'] ?? true);

        $coverage_tier->update($data);

        $this->auditLogger->log(
            auth('admin')->user(),
            'coverage_tier_updated',
            'coverage_tier',
            $coverage_tier->id,
            ['name' => $coverage_tier->name]
        );

        return redirect()->route('admin.coverage-tiers.index')
            ->with('status', 'Coverage tier updated successfully.');
    }

    public function destroy(CoverageTier $coverage_tier): RedirectResponse
    {
        if ($coverage_tier->planCoverages()->exists()) {
            return redirect()->route('admin.coverage-tiers.index')
                ->with('error', 'Cannot delete: this tier is used by plan coverage option(s). Remove it from plans first.');
        }

        $id = $coverage_tier->id;
        $name = $coverage_tier->name;
        $coverage_tier->delete();

        $this->auditLogger->log(
            auth('admin')->user(),
            'coverage_tier_deleted',
            'coverage_tier',
            $id,
            ['name' => $name]
        );

        return redirect()->route('admin.coverage-tiers.index')
            ->with('status', 'Coverage tier deleted successfully.');
    }
}
