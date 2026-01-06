<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class UserManagementController extends Controller
{
    /**
     * Display a listing of all users
     */
    public function index(Request $request)
    {
        $query = User::with(['subscriptions' => function($q) {
            $q->where('status', 'active')->latest();
        }]);

        // Filtrare după rol
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filtrare după status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Căutare
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Sortare
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $allowedSorts = ['name', 'email', 'role', 'created_at', 'is_active'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $users = $query->paginate(15)->appends($request->query());
        
        // Statistici pentru dashboard
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'admins' => User::where('role', 'admin')->count(),
            'superadmins' => User::where('role', 'superadmin')->count(),
            'users_with_subscriptions' => User::whereHas('subscriptions', function($q) {
                $q->where('status', 'active');
            })->count()
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        $roles = [
            'user' => 'Utilizator',
            'admin' => 'Administrator', 
            'superadmin' => 'Super Administrator'
        ];
        
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:user,admin,superadmin',
            'is_active' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'is_super_admin' => $request->role === 'superadmin',
                'is_active' => $request->get('is_active', true),
                'email_verified_at' => now(), // Auto-verify pentru userii creați de admin
            ]);

            DB::commit();

            return redirect()->route('superadmin.users.index')
                ->with('success', "Utilizatorul {$user->name} a fost creat cu succes.");

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'A apărut o eroare la crearea utilizatorului: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified user
     */
    public function show(User $user)
    {
        $user->load([
            'subscriptions' => function($q) {
                $q->with('plan')->latest();
            }
        ]);

        // Statistici pentru utilizator
        $userStats = [
            'total_subscriptions' => $user->subscriptions->count(),
            'active_subscriptions' => $user->subscriptions->where('status', 'active')->count(),
            'account_age_days' => $user->created_at->diffInDays(now()),
            'last_login' => $user->last_login_at ?? 'Niciodată',
        ];

        return view('admin.users.show', compact('user', 'userStats'));
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit(User $user)
    {
        $roles = [
            'user' => 'Utilizator',
            'admin' => 'Administrator', 
            'superadmin' => 'Super Administrator'
        ];
        
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', 
                       Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:user,admin,superadmin',
            'password' => 'nullable|string|min:8|confirmed',
            'is_active' => 'boolean',
        ]);

        // Protecție - nu poți să îți schimbi propriul rol sau să te dezactivezi
        if ($user->id === auth()->id()) {
            if ($request->role !== $user->role) {
                return redirect()->back()
                    ->with('error', 'Nu poți să îți schimbi propriul rol.');
            }
            if (!$request->get('is_active', true)) {
                return redirect()->back()
                    ->with('error', 'Nu poți să te dezactivezi pe tine însuți.');
            }
        }

        try {
            DB::beginTransaction();

            $updateData = [
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
                'is_super_admin' => $request->role === 'superadmin',
                'is_active' => $request->get('is_active', true),
            ];

            // Actualizare parolă doar dacă este furnizată
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }

            $user->update($updateData);

            DB::commit();

            return redirect()->route('superadmin.users.index')
                ->with('success', "Utilizatorul {$user->name} a fost actualizat cu succes.");

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'A apărut o eroare la actualizarea utilizatorului: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified user
     */
    public function destroy(User $user)
    {
        // Protecție - nu poți să te ștergi pe tine însuți
        if ($user->id === auth()->id()) {
            return redirect()->route('superadmin.users.index')
                ->with('error', 'Nu poți să te ștergi pe tine însuți.');
        }

        try {
            DB::beginTransaction();

            $userName = $user->name;

            // Șterge abonamentele utilizatorului
            $user->subscriptions()->delete();
            
            // Șterge utilizatorul
            $user->delete();

            DB::commit();

            return redirect()->route('superadmin.users.index')
                ->with('success', "Utilizatorul {$userName} a fost șters cu succes.");

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->route('superadmin.users.index')
                ->with('error', 'A apărut o eroare la ștergerea utilizatorului: ' . $e->getMessage());
        }
    }

    /**
     * Update user role via AJAX
     */
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:user,admin,superadmin',
        ]);

        // Protecție - nu poți să îți schimbi propriul rol
        if ($user->id === auth()->id()) {
            return response()->json([
                'error' => 'Nu poți să îți schimbi propriul rol.'
            ], 403);
        }

        try {
            $user->update([
                'role' => $request->role,
                'is_super_admin' => $request->role === 'superadmin',
            ]);

            return response()->json([
                'success' => 'Rolul utilizatorului a fost actualizat cu succes.',
                'user' => [
                    'id' => $user->id,
                    'role' => $user->role,
                    'role_display' => $user->getRoleDisplayAttribute(),
                    'role_badge_color' => $user->getRoleBadgeColorAttribute(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'A apărut o eroare: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle user status (active/inactive)
     */
    public function toggleStatus(User $user)
    {
        // Protecție - nu poți să te dezactivezi pe tine însuți
        if ($user->id === auth()->id()) {
            return response()->json([
                'error' => 'Nu poți să te dezactivezi pe tine însuți.'
            ], 403);
        }

        try {
            $newStatus = !($user->is_active ?? true);
            
            $user->update([
                'is_active' => $newStatus
            ]);

            $statusText = $newStatus ? 'activat' : 'dezactivat';
            
            return response()->json([
                'success' => "Utilizatorul a fost {$statusText} cu succes.",
                'user' => [
                    'id' => $user->id,
                    'is_active' => $user->is_active,
                    'status_text' => $newStatus ? 'Activ' : 'Inactiv',
                    'status_color' => $newStatus ? 'text-green-600' : 'text-red-600',
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'A apărut o eroare: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk actions pentru utilizatori multipli
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete,change_role',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
            'role' => 'required_if:action,change_role|in:user,admin,superadmin',
        ]);

        $userIds = $request->user_ids;
        $currentUserId = auth()->id();

        // Protecție - nu poți să îți faci acțiuni pe tine însuți
        if (in_array($currentUserId, $userIds)) {
            return redirect()->back()
                ->with('error', 'Nu poți să îți aplici acțiuni bulk pe propriul cont.');
        }

        try {
            DB::beginTransaction();

            $affectedUsers = User::whereIn('id', $userIds)->get();
            $count = $affectedUsers->count();

            switch ($request->action) {
                case 'activate':
                    User::whereIn('id', $userIds)->update(['is_active' => true]);
                    $message = "{$count} utilizatori au fost activați cu succes.";
                    break;

                case 'deactivate':
                    User::whereIn('id', $userIds)->update(['is_active' => false]);
                    $message = "{$count} utilizatori au fost dezactivați cu succes.";
                    break;

                case 'change_role':
                    User::whereIn('id', $userIds)->update([
                        'role' => $request->role,
                        'is_super_admin' => $request->role === 'superadmin'
                    ]);
                    $roleDisplay = match($request->role) {
                        'superadmin' => 'Super Administrator',
                        'admin' => 'Administrator',
                        'user' => 'Utilizator',
                    };
                    $message = "{$count} utilizatori au fost schimbați la rolul {$roleDisplay}.";
                    break;

                case 'delete':
                    // Șterge și abonamentele
                    Subscription::whereIn('user_id', $userIds)->delete();
                    User::whereIn('id', $userIds)->delete();
                    $message = "{$count} utilizatori au fost șterși cu succes.";
                    break;
            }

            DB::commit();

            return redirect()->route('superadmin.users.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'A apărut o eroare: ' . $e->getMessage());
        }
    }

    // Adaugă aceste metode în UserManagementController.php

    /**
     * Mark user email as verified
     */
    public function markEmailAsVerified(User $user)
    {
        try {
            $user->update([
                'email_verified_at' => now()
            ]);

            return response()->json([
                'success' => "Email-ul pentru {$user->name} a fost marcat ca verificat."
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'A apărut o eroare: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Resend email verification
     */
    public function resendVerificationEmail(User $user)
    {
        try {
            if ($user->hasVerifiedEmail()) {
                return response()->json([
                    'error' => 'Email-ul este deja verificat.'
                ], 400);
            }

            $user->sendEmailVerificationNotification();

            return response()->json([
                'success' => "Email de verificare retrimis către {$user->email}."
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'A apărut o eroare: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send password reset email
     */
    public function sendPasswordReset(User $user)
    {
        try {
            $status = Password::sendResetLink(['email' => $user->email]);

            if ($status === Password::RESET_LINK_SENT) {
                return response()->json([
                    'success' => "Email pentru resetarea parolei a fost trimis către {$user->email}."
                ]);
            } else {
                return response()->json([
                    'error' => 'Nu s-a putut trimite email-ul pentru resetarea parolei.'
                ], 400);
            }

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'A apărut o eroare: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Login as user (impersonation)
     */
    public function loginAsUser(User $user)
    {
        try {
            // Protecție - nu poți să te "impersonezi" pe tine însuți
            if ($user->id === auth()->id()) {
                return response()->json([
                    'error' => 'Nu poți să te conectezi ca tine însuți.'
                ], 403);
            }

            // Salvează admin-ul curent în sesiune pentru a putea reveni
            session(['impersonating_admin_id' => auth()->id()]);
            
            // Conectează-te ca utilizatorul target
            Auth::login($user);
            
            // Update last login
            $user->updateLastLogin();

            return response()->json([
                'success' => "Te-ai conectat ca {$user->name}.",
                'redirect_url' => route('dashboard')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'A apărut o eroare: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Stop impersonation (pentru a reveni la admin)
     */
    public function stopImpersonation()
    {
        try {
            $adminId = session('impersonating_admin_id');
            
            if (!$adminId) {
                return redirect()->route('login')
                    ->with('error', 'Nu există o sesiune de impersonificare activă.');
            }

            $admin = User::find($adminId);
            
            if (!$admin || !$admin->isSuperAdmin()) {
                return redirect()->route('login')
                    ->with('error', 'Admin-ul original nu mai este valid.');
            }

            // Șterge flag-ul din sesiune
            session()->forget('impersonating_admin_id');
            
            // Conectează-te înapoi ca admin
            Auth::login($admin);

            return redirect()->route('superadmin.users.index')
                ->with('success', 'Te-ai întors la sesiunea de administrator.');

        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'A apărut o eroare: ' . $e->getMessage());
        }
    }


}