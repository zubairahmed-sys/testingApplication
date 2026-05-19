<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\BenefitCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $client */
        $client = auth('client')->user();
        $search = trim((string) $request->input('search', ''));
        $categoryId = $request->input('category_id');
        $assignmentState = (string) $request->input('assignment_state', '');

        $plans = $client->assignedPlans()
            ->with(['benefitCategory:id,name', 'coverages.coverageTier'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('plans.name', 'like', '%' . $search . '%')
                        ->orWhere('plans.provider', 'like', '%' . $search . '%');
                });
            })
            ->when(!empty($categoryId), function ($query) use ($categoryId) {
                $query->where('plans.benefit_category_id', $categoryId);
            })
            ->when($assignmentState !== '', function ($query) use ($assignmentState) {
                if ($assignmentState === 'active') {
                    $query->wherePivot('is_active', true);

                    return;
                }

                if ($assignmentState === 'inactive') {
                    $query->wherePivot('is_active', false);
                }
            })
            ->orderBy('plans.name')
            ->paginate(10);
        $plans->appends($request->query());

        $categories = BenefitCategory::query()
            ->where('is_active', true)
            ->whereHas('plans.clients', function ($query) use ($client) {
                $query->where('users.id', $client->id);
            })
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('client.plans.index', [
            'roleKey' => 'client',
            'roleLabel' => 'Client',
            'pageTitle' => 'Assigned Plans',
            'user' => $client,
            'plans' => $plans,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'category_id' => $categoryId,
                'assignment_state' => $assignmentState,
            ],
        ]);
    }
}
