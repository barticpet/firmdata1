<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserSubscriptionController;

use App\Http\Controllers\Admin\SubscriptionPlanController;

use App\Http\Controllers\SubscriptionController;

use App\Http\Controllers\Admin\UserController;

use App\Http\Controllers\CompanySearchController;

use Spatie\Permission\Middleware\RoleMiddleware;

use App\Models\SubscriptionPlan;

// Adaugă aceste rute în routes/web.php

use App\Http\Controllers\Admin\UserManagementController;


use App\Http\Controllers\EnterpriseFirmaController;

// ===================================================
// RUTE ENTERPRISE PENTRU FIRME (Volum Mare - 500k+)
// ===================================================

Route::prefix('enterprise')->name('enterprise.')->middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Enterprise
    Route::get('/dashboard', [EnterpriseFirmaController::class, 'dashboard'])
        ->name('dashboard');
    
    // Lista firmelor cu filtrare avansată
    Route::get('/firme', [EnterpriseFirmaController::class, 'index'])
        ->name('firme.index');
    
    // Detalii firmă specifică
    Route::get('/firme/{cui}', [EnterpriseFirmaController::class, 'show'])
        ->name('firme.show');
    
    // Statistici avansate
    Route::get('/statistici', [EnterpriseFirmaController::class, 'advancedStats'])
        ->name('statistici');
    
    // Export date
    Route::get('/export', [EnterpriseFirmaController::class, 'export'])
        ->name('export');
    
    // API Endpoints pentru AJAX
    Route::prefix('api')->name('api.')->group(function () {
        
        // Căutare rapidă (autocomplete)
        Route::get('/quick-search', [EnterpriseFirmaController::class, 'quickSearch'])
            ->name('quickSearch');
        
        // Statistici pentru dashboard
        Route::get('/stats', [EnterpriseFirmaController::class, 'getStatsApi'])
            ->name('stats');
        
        // Health check sistem
        Route::get('/health', [EnterpriseFirmaController::class, 'healthCheck'])
            ->name('health');
    });
    
    // Rute pentru administratori
    Route::middleware(['role:admin|superadmin'])->prefix('admin')->name('admin.')->group(function () {
        
        // Operații batch
        Route::post('/batch-update', [EnterpriseFirmaController::class, 'batchUpdate'])
            ->name('batchUpdate');
        
        // Căutare duplicate
        Route::get('/duplicates', [EnterpriseFirmaController::class, 'findDuplicates'])
            ->name('duplicates');
        
        // Curățare cache
        Route::post('/clear-cache', [EnterpriseFirmaController::class, 'clearCache'])
            ->name('clearCache');
    });
});

// Rută de test pentru verificare rapidă
Route::get('/test-enterprise', function() {
    try {
        // Test service
        $service = new \App\Services\EnterpriseFirmaService();
        $testConnection = $service->testConnection();
        
        // Test controller
        $controller = new EnterpriseFirmaController($service);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Enterprise sistem funcționează!',
            'connection_test' => $testConnection,
            'timestamp' => now()->toISOString()
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Eroare în sistem Enterprise: ' . $e->getMessage(),
            'timestamp' => now()->toISOString()
        ], 500);
    }
})->middleware(['auth'])->name('test.enterprise');


// Grupul de rute pentru firme
Route::prefix('firme')->name('firme.')->group(function () {
    // Pagina principală cu lista firmelor
    Route::get('/', [App\Http\Controllers\FirmaController::class, 'index'])->name('index');
    
    // Dashboard cu statistici
    Route::get('/dashboard', [App\Http\Controllers\FirmaController::class, 'dashboard'])->name('dashboard');
    
    // Detalii firmă după CUI
    Route::get('/cui/{cui}', [App\Http\Controllers\FirmaController::class, 'show'])->name('show');
    
    // Test conexiune
    Route::get('/test', [App\Http\Controllers\FirmaController::class, 'testConnection'])->name('test');
    
    // Export CSV
    Route::get('/export', [App\Http\Controllers\FirmaController::class, 'exportCsv'])->name('export');
});

// ===============================================
// RUTE API - routes/api.php
// ===============================================

// Grupul de rute API pentru firme
Route::prefix('firme')->group(function () {
    // Lista firmelor cu filtrare și paginare
    Route::get('/', [App\Http\Controllers\FirmaController::class, 'getFirme']);
    
    // Căutare firmă după CUI
    Route::get('/cui/{cui}', [App\Http\Controllers\FirmaController::class, 'getByCUI']);
    
    // Statistici generale
    Route::get('/statistici', [App\Http\Controllers\FirmaController::class, 'getStatistici']);
    
    // Top firme după cifra de afaceri
    Route::get('/top-firme', [App\Http\Controllers\FirmaController::class, 'getTopFirme']);
    
    // Top județe
    Route::get('/top-judete', [App\Http\Controllers\FirmaController::class, 'getTopJudete']);
    
    // Date financiare pentru o firmă
    Route::get('/{firmaId}/financiar', [App\Http\Controllers\FirmaController::class, 'getDateFinanciare']);
    
    // Evoluția financiară
    Route::get('/{firmaId}/evolutie', [App\Http\Controllers\FirmaController::class, 'getEvolutieFinanciara']);
    
    // Căutare avansată
    Route::post('/search', [App\Http\Controllers\FirmaController::class, 'search']);
    
    // Test conexiune
    Route::get('/test', [App\Http\Controllers\FirmaController::class, 'testConnection']);
});


// Verifică în routes/web.php dacă ai această rută:
// Route::resource('subscriptions', SubscriptionController::class);

// SAU dacă folosești rutele pentru superadmin:
Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::resource('subscriptions', \App\Http\Controllers\SubscriptionController::class);
});

// Adaugă aceste rute în routes/web.php în grupul superadmin

Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    
    // ... rutele existente pentru users ...
    
    // Subscription Management Routes
    Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\SubscriptionManagementController::class, 'index'])->name('index');
        Route::get('/create/{user?}', [App\Http\Controllers\Admin\SubscriptionManagementController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\SubscriptionManagementController::class, 'store'])->name('store');
        Route::get('/{subscription}', [App\Http\Controllers\Admin\SubscriptionManagementController::class, 'show'])->name('show');
        Route::get('/{subscription}/edit', [App\Http\Controllers\Admin\SubscriptionManagementController::class, 'edit'])->name('edit');
        Route::put('/{subscription}', [App\Http\Controllers\Admin\SubscriptionManagementController::class, 'update'])->name('update');
        Route::delete('/{subscription}', [App\Http\Controllers\Admin\SubscriptionManagementController::class, 'destroy'])->name('destroy');
        
        // Subscription Actions
        Route::post('/{subscription}/cancel', [App\Http\Controllers\Admin\SubscriptionManagementController::class, 'cancel'])->name('cancel');
        Route::post('/{subscription}/extend', [App\Http\Controllers\Admin\SubscriptionManagementController::class, 'extend'])->name('extend');
        Route::post('/{subscription}/renew', [App\Http\Controllers\Admin\SubscriptionManagementController::class, 'renew'])->name('renew');
        
        // Bulk actions
        Route::post('/bulk-action', [App\Http\Controllers\Admin\SubscriptionManagementController::class, 'bulkAction'])->name('bulkAction');
        
        // Export
        Route::get('/export/{format}', [App\Http\Controllers\Admin\SubscriptionManagementController::class, 'export'])->name('export');
    });
    
    // Subscription Plans API (pentru modal)
    Route::get('subscription-plans/active', function() {
        $plans = \App\Models\SubscriptionPlan::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'price_monthly', 'price_yearly', 'currency', 'trial_days']);
        
        return response()->json($plans);
    })->name('subscription-plans.active');
    
    // User subscription stats (pentru AJAX)
    Route::get('users/{user}/subscription-stats', function(\App\Models\User $user) {
        $stats = [
            'total_subscriptions' => $user->subscriptions()->count(),
            'active_subscriptions' => $user->subscriptions()
                ->where('status', 'active')
                ->where('end_date', '>', now())
                ->count(),
            'expired_subscriptions' => $user->subscriptions()
                ->where('end_date', '<', now())
                ->count(),
            'current_subscription' => $user->subscriptions()
                ->where('status', 'active')
                ->where('end_date', '>', now())
                ->with('plan')
                ->first(),
        ];
        
        return response()->json($stats);
    })->name('users.subscription-stats');
});

// Super Admin Routes - doar pentru super administratori

// Adaugă aceste rute în routes/web.php în grupul superadmin

Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    
    // ... rutele existente pentru users ...
    
    // Rute suplimentare pentru funcționalități avansate din view-uri
    Route::post('users/{user}/verify-email', [UserManagementController::class, 'markEmailAsVerified'])
        ->name('users.verifyEmail');
        
    Route::post('users/{user}/resend-verification', [UserManagementController::class, 'resendVerificationEmail'])
        ->name('users.resendVerification');
        
    Route::post('users/{user}/send-password-reset', [UserManagementController::class, 'sendPasswordReset'])
        ->name('users.sendPasswordReset');
        
    Route::post('users/{user}/login-as', [UserManagementController::class, 'loginAsUser'])
        ->name('users.loginAs');
});

Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    
    // Dashboard pentru super admin
    Route::get('dashboard', function () {
        $stats = [
            'total_users' => \App\Models\User::count(),
            'active_users' => \App\Models\User::where('is_active', true)->count(),
            'inactive_users' => \App\Models\User::where('is_active', false)->count(),
            'admins' => \App\Models\User::where('role', 'admin')->count(),
            'superadmins' => \App\Models\User::where('role', 'superadmin')->count(),
            'total_subscriptions' => \App\Models\Subscription::count(),
            'active_subscriptions' => \App\Models\Subscription::where('status', 'active')->count(),
            'total_companies' => \App\Models\Company::count(),
            'users_with_subscriptions' => \App\Models\User::whereHas('subscriptions', function($q) {
                $q->where('status', 'active');
            })->count(),
            // Statistici pentru ultimele 30 de zile
            'new_users_this_month' => \App\Models\User::where('created_at', '>=', now()->subDays(30))->count(),
            'new_subscriptions_this_month' => \App\Models\Subscription::where('created_at', '>=', now()->subDays(30))->count(),
        ];
        
        // Recent users
        $recentUsers = \App\Models\User::with('subscriptions')
            ->latest()
            ->limit(5)
            ->get();
            
        return view('admin.dashboard', compact('stats', 'recentUsers'));
    })->name('dashboard');
    
    // User Management - CRUD complet pentru utilizatori
    Route::resource('users', UserManagementController::class);
    
    // Rute suplimentare pentru gestionarea userilor
    Route::patch('users/{user}/role', [UserManagementController::class, 'updateRole'])
        ->name('users.updateRole');
        
    Route::patch('users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])
        ->name('users.toggleStatus');
        
    Route::post('users/bulk-action', [UserManagementController::class, 'bulkAction'])
        ->name('users.bulkAction');
    
    // Export users
    Route::get('users/export/{format}', function($format) {
        // Implementare export CSV/Excel
        if ($format === 'csv') {
            $users = \App\Models\User::with('subscriptions')->get();
            
            $filename = 'users_export_' . now()->format('Y_m_d_H_i_s') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];
            
            $callback = function() use ($users) {
                $file = fopen('php://output', 'w');
                
                // Header CSV
                fputcsv($file, [
                    'ID', 'Nume', 'Email', 'Rol', 'Status', 'Data Creare', 
                    'Abonament Activ', 'Ultima Logare'
                ]);
                
                foreach ($users as $user) {
                    fputcsv($file, [
                        $user->id,
                        $user->name,
                        $user->email,
                        $user->role_display,
                        $user->status_text,
                        $user->formatted_created_at,
                        $user->hasActiveSubscription() ? 'Da' : 'Nu',
                        $user->last_login_at ? $user->last_login_at->format('d.m.Y H:i') : 'Niciodată'
                    ]);
                }
                
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
        }
        
        abort(404);
    })->name('users.export');
    
    // Statistici avansate
    Route::get('analytics', function() {
        // Utilizatori noi pe lună în ultimele 12 luni
        $userGrowth = collect(range(11, 0))->map(function($monthsAgo) {
            $date = now()->subMonths($monthsAgo);
            return [
                'month' => $date->format('M Y'),
                'users' => \App\Models\User::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count()
            ];
        });
        
        // Distribuția pe roluri
        $roleDistribution = \App\Models\User::selectRaw('role, COUNT(*) as count')
            ->groupBy('role')
            ->get()
            ->map(function($item) {
                return [
                    'role' => match($item->role) {
                        'superadmin' => 'Super Admin',
                        'admin' => 'Admin',
                        'user' => 'Utilizatori',
                        default => ucfirst($item->role)
                    },
                    'count' => $item->count
                ];
            });
            
        return view('admin.analytics', compact('userGrowth', 'roleDistribution'));
    })->name('analytics');
});

Route::get('/test-controller', function() {
    $controller = new \App\Http\Controllers\Admin\UserManagementController();
    return "Controller funcționează!";
})->middleware('superadmin');


Route::middleware(['auth', 'superadmin'])->get('/test-superadmin', function () {
    return 'Super Admin access works! User: ' . auth()->user()->name;
});

Route::get('/abonamente', function () {
    $plans = SubscriptionPlan::all();
    return view('abonamente.index', compact('plans'));
})->name('abonamente');


Route::get('/test-role-direct', function () {
    $middleware = new RoleMiddleware();

    // Simulăm o cerere și o închidere (closure) ca să vedem dacă trece de middleware
    return $middleware->handle(request(), function () {
        return 'Middleware role funcționează corect.';
    }, 'admin');
});


Route::get('/test-role', function () {
    return 'OK';
})->middleware('role:admin');

Route::view('/abonamente', 'abonamente')->name('abonamente');


Route::resource('subscriptions', SubscriptionController::class);


Route::middleware(['auth',RoleMiddleware::class . ':admin']);

// Route::middleware(['auth',  'checkrole:admin'])->prefix('admin')->name('admin.')->group(function () {
//     Route::resource('plans', SubscriptionPlanController::class);
// });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('plans', \App\Http\Controllers\Admin\SubscriptionPlanController::class);
    });



Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
});


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('subscriptions/create/{user}', [UserSubscriptionController::class, 'create'])->name('subscriptions.create');
    Route::post('subscriptions/store', [UserSubscriptionController::class, 'store'])->name('subscriptions.store');
});

Route::get('/search-cui', [CompanySearchController::class, 'search'])->name('cui.search');


Route::view('/despre', 'about')->name('about');


Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
});


Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/demo-search', [DemoController::class, 'search'])->name('demo.search');


Route::get('/dashboard', function () {
    try {
        // Generează statistici pentru dashboard
        $stats = [
            'total_users' => \App\Models\User::count(),
            'active_users' => \App\Models\User::where('is_active', true)->count(),
            'inactive_users' => \App\Models\User::where('is_active', false)->count(),
            'admins' => \App\Models\User::where('role', 'admin')->count(),
            'superadmins' => \App\Models\User::where('role', 'superadmin')->count(),
            'total_subscriptions' => \App\Models\Subscription::count(),
            'active_subscriptions' => \App\Models\Subscription::where('status', 'active')->count(),
            'users_with_subscriptions' => \App\Models\User::whereHas('subscriptions', function($q) {
                $q->where('status', 'active');
            })->count(),
            'new_users_this_month' => \App\Models\User::where('created_at', '>=', now()->subDays(30))->count(),
            'new_subscriptions_this_month' => \App\Models\Subscription::where('created_at', '>=', now()->subDays(30))->count(),
            // ADAUGĂ total_companies
            'total_companies' => \DB::table('firma')->count() ?? 0,
        ];
        
        // Recent users
        $recentUsers = \App\Models\User::with('subscriptions')
            ->latest()
            ->limit(5)
            ->get();
            
        return view('dashboard', compact('stats', 'recentUsers'));
        
    } catch (\Exception $e) {
        // Fallback în caz de eroare - dashboard simplu
        \Log::error('Dashboard error: ' . $e->getMessage());
        
        $stats = [
            'total_users' => \App\Models\User::count(),
            'active_users' => \App\Models\User::where('is_active', true)->count(),
            'inactive_users' => 0,
            'admins' => 0,
            'superadmins' => 0,
            'total_subscriptions' => 0,
            'active_subscriptions' => 0,
            'users_with_subscriptions' => 0,
            'new_users_this_month' => 0,
            'new_subscriptions_this_month' => 0,
            'total_companies' => 0,
        ];
        
        $recentUsers = collect([]);
        
        return view('dashboard', compact('stats', 'recentUsers'));
    }
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::resource('subscriptions', SubscriptionController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';
