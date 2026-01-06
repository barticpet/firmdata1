<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class SubscriptionPlanController extends Controller
{
    public function index()
    {
        $plans = SubscriptionPlan::latest()->paginate(10);
        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price_monthly' => 'required|numeric|min:0',
            'price_yearly' => 'nullable|numeric|min:0',
            'currency' => 'required|string|size:3',
            'trial_days' => 'required|integer|min:0',
            'features' => 'nullable|array',
        ]);

        $validated['features'] = json_encode($validated['features']);

        SubscriptionPlan::create($validated);

        return redirect()->route('admin.plans.index')->with('success', 'Plan creat cu succes!');
    }

    public function edit(SubscriptionPlan $plan)
    {
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, SubscriptionPlan $plan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price_monthly' => 'required|numeric|min:0',
            'price_yearly' => 'nullable|numeric|min:0',
            'currency' => 'required|string|size:3',
            'trial_days' => 'required|integer|min:0',
            'features' => 'nullable|array',
        ]);

        $validated['features'] = json_encode($validated['features']);

        $plan->update($validated);

        return redirect()->route('admin.plans.index')->with('success', 'Plan actualizat cu succes!');
    }

    public function destroy(SubscriptionPlan $plan)
    {
        $plan->delete();
        return redirect()->route('admin.plans.index')->with('success', 'Plan șters.');
    }
}

