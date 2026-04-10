<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use App\Models\Plan;
use App\Services\FeatureAccessService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FeatureController extends Controller
{
    public function index()
    {
        $features = Feature::with(['plans' => function ($query) {
            $query->select('plans.id', 'plans.name');
        }])->orderBy('category')->orderBy('sort_order')->get();

        $categories = FeatureAccessService::getFeatureCategories();

        return view('admin.features.index', compact('features', 'categories'));
    }

    public function create()
    {
        $categories = FeatureAccessService::getFeatureCategories();
        return view('admin.features.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:features,slug',
            'description' => 'nullable|string',
            'category' => 'required|string|max:50',
            'icon' => 'nullable|string|max:50',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        Feature::create($request->all());

        return redirect()->route('admin.features.index')
            ->with('success', 'Feature created successfully');
    }

    public function edit(Feature $feature)
    {
        $categories = FeatureAccessService::getFeatureCategories();
        return view('admin.features.edit', compact('feature', 'categories'));
    }

    public function update(Request $request, Feature $feature)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:features,slug,' . $feature->id,
            'description' => 'nullable|string',
            'category' => 'required|string|max:50',
            'icon' => 'nullable|string|max:50',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $feature->update($request->all());

        return redirect()->route('admin.features.index')
            ->with('success', 'Feature updated successfully');
    }

    public function destroy(Feature $feature)
    {
        $feature->plans()->detach();
        $feature->delete();

        return redirect()->route('admin.features.index')
            ->with('success', 'Feature deleted successfully');
    }

    public function toggle(Feature $feature)
    {
        $feature->update(['is_active' => !$feature->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $feature->is_active,
        ]);
    }

    public function planFeatures(Plan $plan)
    {
        $plan->load('features');
        $features = Feature::active()->orderBy('category')->orderBy('sort_order')->get();
        $categories = FeatureAccessService::getFeatureCategories();

        return view('admin.features.plan-features', compact('plan', 'features', 'categories'));
    }

    public function updatePlanFeatures(Request $request, Plan $plan)
    {
        $request->validate([
            'features' => 'array',
            'features.*.id' => 'exists:features,id',
            'features.*.is_enabled' => 'boolean',
            'features.*.limit' => 'nullable|integer|min:0',
        ]);

        $features = $request->input('features', []);

        foreach ($features as $featureData) {
            $featureId = $featureData['id'];
            $isEnabled = $featureData['is_enabled'] ?? false;
            $limit = $featureData['limit'] ?? null;

            if ($isEnabled) {
                $plan->features()->syncWithoutDetaching([
                    $featureId => ['is_enabled' => true, 'limit' => $limit]
                ]);
            } else {
                $pivot = $plan->features()->where('feature_id', $featureId)->first();
                if ($pivot) {
                    $plan->features()->updateExistingPivot($featureId, ['is_enabled' => false]);
                }
            }
        }

        return redirect()->route('admin.features.plan', $plan->id)
            ->with('success', 'Plan features updated successfully');
    }

    public function enableFeature(Request $request, Plan $plan)
    {
        $request->validate([
            'feature_id' => 'required|exists:features,id',
            'limit' => 'nullable|integer|min:0',
        ]);

        $feature = Feature::findOrFail($request->input('feature_id'));
        $plan->enableFeature($feature, $request->input('limit'));

        return response()->json([
            'success' => true,
            'message' => 'Feature enabled for plan',
        ]);
    }

    public function disableFeature(Request $request, Plan $plan)
    {
        $request->validate([
            'feature_id' => 'required|exists:features,id',
        ]);

        $feature = Feature::findOrFail($request->input('feature_id'));
        $plan->disableFeature($feature);

        return response()->json([
            'success' => true,
            'message' => 'Feature disabled for plan',
        ]);
    }

    public function getFeaturePlans(Feature $feature)
    {
        $feature->load('plans');

        return response()->json([
            'success' => true,
            'plans' => $feature->plans->map(function ($plan) {
                return [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'is_enabled' => $plan->pivot->is_enabled,
                    'limit' => $plan->pivot->limit,
                ];
            }),
        ]);
    }

    public function copyFeatures(Request $request, Plan $plan)
    {
        $request->validate([
            'source_plan_id' => 'required|exists:plans,id',
        ]);

        $sourcePlan = Plan::findOrFail($request->input('source_plan_id'));
        $sourcePlan->load('features');

        $featuresToSync = [];
        foreach ($sourcePlan->features as $feature) {
            $featuresToSync[$feature->id] = [
                'is_enabled' => $feature->pivot->is_enabled,
                'limit' => $feature->pivot->limit,
            ];
        }

        $plan->features()->sync($featuresToSync);

        return redirect()->route('admin.features.plan', $plan->id)
            ->with('success', 'Features copied from ' . $sourcePlan->name);
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'features' => 'array',
            'plan_id' => 'required|exists:plans,id',
        ]);

        $plan = Plan::findOrFail($request->input('plan_id'));
        $features = $request->input('features', []);

        foreach ($features as $featureData) {
            $featureId = $featureData['id'];
            $isEnabled = $featureData['is_enabled'] ?? false;
            $limit = $featureData['limit'] ?? null;

            if ($isEnabled) {
                $plan->features()->syncWithoutDetaching([
                    $featureId => ['is_enabled' => true, 'limit' => $limit]
                ]);
            } else {
                $pivot = $plan->features()->where('feature_id', $featureId)->first();
                if ($pivot) {
                    $plan->features()->updateExistingPivot($featureId, ['is_enabled' => false]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Features updated successfully',
        ]);
    }
}
