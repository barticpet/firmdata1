<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class UserSubscriptionController extends Controller
{
    public function create(User $user)
    {
        $plans = SubscriptionPlan::all();
        return view('admin.subscriptions.create', compact('user', 'plans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
        ]);

        $plan = SubscriptionPlan::findOrFail($data['subscription_plan_id']);

        $now = Carbon::now();
        $endsAt = $now->copy()->addMonth(); // default 1 lună valabilitate

        if ($plan->trial_days > 0) {
            $endsAt = $now->copy()->addDays($plan->trial_days);
        }

        Subscription::create([
            'user_id' => $data['user_id'],
            'subscription_plan_id' => $plan->id,
            'starts_at' => $now,
            'ends_at' => $endsAt,
            'status' => $plan->trial_days > 0 ? 'trial' : 'active',
        ]);

        return redirect()->route('admin.plans.index')->with('success', 'Abonament atribuit cu succes!');
    }
}

