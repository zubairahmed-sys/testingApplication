<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BenefitCategory;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BenefitCategoryController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function index(): View
    {
        $categories = BenefitCategory::query()
            ->withCount('plans')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.benefit-categories.index', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Benefit Categories',
            'user' => auth('admin')->user(),
            'categories' => $categories,
        ]);
    }

    public function create(): View
    {
        return view('admin.benefit-categories.create', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'New Benefit Category',
            'user' => auth('admin')->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:100', 'unique:benefit_categories,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = (bool) ($data['is_active'] ?? true);

        $category = BenefitCategory::create($data);

        $this->auditLogger->log(
            auth('admin')->user(),
            'benefit_category_created',
            'benefit_category',
            $category->id,
            ['name' => $category->name]
        );

        return redirect()->route('admin.benefit-categories.index')
            ->with('status', 'Benefit category created successfully.');
    }

    public function edit(BenefitCategory $benefit_category): View
    {
        return view('admin.benefit-categories.edit', [
            'roleKey' => 'admin',
            'roleLabel' => 'Admin',
            'pageTitle' => 'Edit Benefit Category',
            'user' => auth('admin')->user(),
            'category' => $benefit_category,
        ]);
    }

    public function update(Request $request, BenefitCategory $benefit_category): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:100', 'unique:benefit_categories,code,' . $benefit_category->id],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = (bool) ($data['is_active'] ?? true);

        $benefit_category->update($data);

        $this->auditLogger->log(
            auth('admin')->user(),
            'benefit_category_updated',
            'benefit_category',
            $benefit_category->id,
            ['name' => $benefit_category->name]
        );

        return redirect()->route('admin.benefit-categories.index')
            ->with('status', 'Benefit category updated successfully.');
    }

    public function destroy(BenefitCategory $benefit_category): RedirectResponse
    {
        if ($benefit_category->plans()->exists()) {
            return redirect()->route('admin.benefit-categories.index')
                ->with('error', 'Cannot delete: this category is used by ' . $benefit_category->plans()->count() . ' plan(s). Remove or reassign plans first.');
        }

        $id = $benefit_category->id;
        $name = $benefit_category->name;
        $benefit_category->delete();

        $this->auditLogger->log(
            auth('admin')->user(),
            'benefit_category_deleted',
            'benefit_category',
            $id,
            ['name' => $name]
        );

        return redirect()->route('admin.benefit-categories.index')
            ->with('status', 'Benefit category deleted successfully.');
    }
}
