<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;


class SubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subscriptions = Subscription::with('user')->paginate(10);
        return view('subscriptions.index', compact('subscriptions'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Preluăm toți utilizatorii pentru select (ca să atribuim abonamentul unui user)
        $users = \App\Models\User::all();
        return view('subscriptions.create', compact('users'));
    }


    /**
     * Store a newly created resource in storage.
     */
   
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'start_date' => 'required|date',
            'billing_cycle' => 'required|in:monthly,yearly',
            'status' => 'required|in:active,inactive,trial',
        ]);

        try {
            // Creează abonamentul
            $subscription = Subscription::create([
                'user_id' => $request->user_id,
                'subscription_plan_id' => $request->subscription_plan_id,
                'type' => 'Plan', // pentru compatibilitate
                'start_date' => $request->start_date,
                'end_date' => Carbon::parse($request->start_date)->addMonth(),
                'status' => $request->status,
            ]);

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'subscription' => $subscription]);
            }

            return redirect()->back()->with('success', 'Abonament creat cu succes!');

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            
            return redirect()->back()->with('error', 'Eroare: ' . $e->getMessage());
        }
    }




    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $subscription = Subscription::with('user')->findOrFail($id);
        return view('subscriptions.show', compact('subscription'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $subscription = Subscription::findOrFail($id);
        $users = \App\Models\User::all();
        return view('subscriptions.edit', compact('subscription', 'users'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:active,inactive,cancelled',
        ]);

        $subscription = Subscription::findOrFail($id);
        $subscription->update($request->all());

        return redirect()->route('subscriptions.index')
                        ->with('success', 'Subscription updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->delete();

        return redirect()->route('subscriptions.index')
                        ->with('success', 'Subscription deleted successfully.');
    }

    /**
 * Store a newly created subscription
 */
public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'subscription_plan_id' => 'required|exists:subscription_plans,id',
        'start_date' => 'required|date',
        'billing_cycle' => 'required|in:monthly,yearly',
        'status' => 'required|in:active,inactive,trial',
        'auto_renew' => 'boolean',
        'trial_days' => 'nullable|integer|min:0|max:365',
        'replace_existing' => 'boolean',
        'notes' => 'nullable|string|max:1000',
    ]);

    try {
        DB::beginTransaction();

        $user = User::findOrFail($request->user_id);
        $plan = SubscriptionPlan::findOrFail($request->subscription_plan_id);

        // Verifică utilizatorul activ
        if (!$user->is_active) {
            return response()->json([
                'error' => 'Nu poți crea abonamente pentru utilizatori inactivi.'
            ], 400);
        }

        $startDate = Carbon::parse($request->start_date);
        
        // Calculează data de sfârșit
        if ($request->status === 'trial' && $request->trial_days) {
            $endDate = $startDate->copy()->addDays($request->trial_days);
        } else {
            $endDate = $request->billing_cycle === 'monthly' 
                ? $startDate->copy()->addMonth()
                : $startDate->copy()->addYear();
        }

        // Dacă se înlocuiește abonamentul existent
        if ($request->replace_existing) {
            $user->subscriptions()
                ->where('status', 'active')
                ->where('end_date', '>', now())
                ->update([
                    'status' => 'cancelled',
                    'updated_at' => now(),
                ]);
        }

        // Determină prețul
        $price = $request->billing_cycle === 'monthly' 
            ? $plan->price_monthly 
            : $plan->price_yearly;

        // Creează abonamentul
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'subscription_plan_id' => $plan->id,
            'type' => $plan->name, // Pentru compatibilitate cu modelul existent
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $request->status,
        ]);

        DB::commit();

        // Returnează JSON pentru AJAX sau redirect pentru form normal
        if ($request->expectsJson()) {
            return response()->json([
                'success' => "Abonament {$plan->name} a fost creat cu succes pentru {$user->name}.",
                'subscription' => $subscription->load(['user', 'plan'])
            ]);
        }

        return redirect()->route('superadmin.users.show', $user)
            ->with('success', "Abonament {$plan->name} a fost creat cu succes pentru {$user->name}.");

    } catch (\Exception $e) {
        DB::rollBack();
        
        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'A apărut o eroare la crearea abonamentului: ' . $e->getMessage()
            ], 500);
        }
        
        return redirect()->back()
            ->withInput()
            ->with('error', 'A apărut o eroare la crearea abonamentului: ' . $e->getMessage());
    }
}

/**
 * Cancel a subscription
 */
public function cancel(Request $request, $id)
{
    $request->validate([
        'cancellation_reason' => 'nullable|string|max:500',
        'immediate' => 'boolean',
    ]);

    try {
        $subscription = Subscription::findOrFail($id);
        
        $updateData = [
            'status' => 'cancelled',
            'updated_at' => now(),
        ];

        // Dacă anularea este imediată, setează end_date la acum
        if ($request->immediate) {
            $updateData['end_date'] = now();
        }

        $subscription->update($updateData);

        $message = $request->immediate 
            ? 'Abonamentul a fost anulat imediat.'
            : 'Abonamentul a fost anulat și va expira la data programată.';

        return response()->json(['success' => $message]);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'A apărut o eroare: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Extend a subscription
 */
public function extend(Request $request, $id)
{
    $request->validate([
        'extend_by' => 'required|in:1_month,3_months,6_months,1_year',
        'reason' => 'nullable|string|max:500',
    ]);

    try {
        $subscription = Subscription::findOrFail($id);
        $currentEndDate = Carbon::parse($subscription->end_date);
        
        // Calculează noua dată de sfârșit
        $newEndDate = match($request->extend_by) {
            '1_month' => $currentEndDate->addMonth(),
            '3_months' => $currentEndDate->addMonths(3),
            '6_months' => $currentEndDate->addMonths(6),
            '1_year' => $currentEndDate->addYear(),
        };

        $subscription->update([
            'end_date' => $newEndDate,
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => "Abonamentul a fost extins până la {$newEndDate->format('d.m.Y')}.",
            'new_end_date' => $newEndDate->format('d.m.Y')
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'A apărut o eroare: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Renew a subscription
 */
public function renew(Request $request, $id)
{
    $request->validate([
        'billing_cycle' => 'required|in:monthly,yearly',
    ]);

    try {
        $subscription = Subscription::with('plan')->findOrFail($id);
        
        $currentEndDate = Carbon::parse($subscription->end_date);
        
        // Calculează noua dată de sfârșit
        $newEndDate = $request->billing_cycle === 'monthly' 
            ? $currentEndDate->addMonth()
            : $currentEndDate->addYear();

        $subscription->update([
            'end_date' => $newEndDate,
            'status' => 'active',
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => "Abonamentul a fost reînnoit până la {$newEndDate->format('d.m.Y')}.",
            'new_end_date' => $newEndDate->format('d.m.Y')
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'A apărut o eroare: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Bulk actions pentru abonamente multiple
 */
public function bulkAction(Request $request)
{
    $request->validate([
        'action' => 'required|in:activate,cancel,extend,delete',
        'subscription_ids' => 'required|array|min:1',
        'subscription_ids.*' => 'exists:subscriptions,id',
        'extend_by' => 'required_if:action,extend|in:1_month,3_months,6_months,1_year',
    ]);

    try {
        DB::beginTransaction();

        $subscriptionIds = $request->subscription_ids;
        $count = count($subscriptionIds);

        switch ($request->action) {
            case 'activate':
                Subscription::whereIn('id', $subscriptionIds)
                    ->update(['status' => 'active']);
                $message = "{$count} abonamente au fost activate cu succes.";
                break;

            case 'cancel':
                Subscription::whereIn('id', $subscriptionIds)
                    ->update(['status' => 'cancelled']);
                $message = "{$count} abonamente au fost anulate cu succes.";
                break;

            case 'extend':
                $subscriptions = Subscription::whereIn('id', $subscriptionIds)->get();
                foreach ($subscriptions as $subscription) {
                    $currentEndDate = Carbon::parse($subscription->end_date);
                    $newEndDate = match($request->extend_by) {
                        '1_month' => $currentEndDate->addMonth(),
                        '3_months' => $currentEndDate->addMonths(3),
                        '6_months' => $currentEndDate->addMonths(6),
                        '1_year' => $currentEndDate->addYear(),
                    };
                    $subscription->update(['end_date' => $newEndDate]);
                }
                $message = "{$count} abonamente au fost extinse cu succes.";
                break;

            case 'delete':
                Subscription::whereIn('id', $subscriptionIds)->delete();
                $message = "{$count} abonamente au fost șterse cu succes.";
                break;
        }

        DB::commit();

        return redirect()->back()->with('success', $message);

    } catch (\Exception $e) {
        DB::rollBack();
        
        return redirect()->back()
            ->with('error', 'A apărut o eroare: ' . $e->getMessage());
    }
}

    /**
     * Export subscriptions
     */
    public function export($format)
    {
        if ($format !== 'csv') {
            abort(404);
        }

        $subscriptions = Subscription::with(['user', 'plan'])->get();
        
        $filename = 'subscriptions_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];
        
        $callback = function() use ($subscriptions) {
            $file = fopen('php://output', 'w');
            
            // Header CSV
            fputcsv($file, [
                'ID', 'Utilizator', 'Email', 'Plan', 'Status', 'Data Început', 
                'Data Sfârșit', 'Tip', 'Data Creare'
            ]);
            
            foreach ($subscriptions as $subscription) {
                fputcsv($file, [
                    $subscription->id,
                    $subscription->user->name,
                    $subscription->user->email,
                    $subscription->plan->name ?? $subscription->type,
                    $subscription->status,
                    $subscription->start_date->format('d.m.Y'),
                    $subscription->end_date->format('d.m.Y'),
                    $subscription->type,
                    $subscription->created_at->format('d.m.Y H:i')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    

}
