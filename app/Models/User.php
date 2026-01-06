<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_super_admin',
        'is_active',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_super_admin' => 'boolean',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Boot method pentru evenimente model
     */
    protected static function boot()
    {
        parent::boot();

        // Setează is_active la true by default pentru utilizatori noi
        static::creating(function ($user) {
            if ($user->is_active === null) {
                $user->is_active = true;
            }
        });
    }

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return in_array($this->role, ['admin', 'superadmin']);
    }
    
    /**
     * Check if user is super admin
     */
    public function isSuperAdmin()
    {
        return $this->role === 'superadmin' && $this->is_super_admin === true;
    }

    /**
     * Check if user is active
     */
    public function isActive()
    {
        return $this->is_active ?? true;
    }

    /**
     * Get role display name
     */
    public function getRoleDisplayAttribute()
    {
        return match($this->role) {
            'superadmin' => 'Super Administrator',
            'admin' => 'Administrator',
            'user' => 'Utilizator',
            default => ucfirst($this->role)
        };
    }

    /**
     * Get role badge color for UI
     */
    public function getRoleBadgeColorAttribute()
    {
        return match($this->role) {
            'superadmin' => 'bg-red-100 text-red-800 border-red-200',
            'admin' => 'bg-blue-100 text-blue-800 border-blue-200',
            'user' => 'bg-green-100 text-green-800 border-green-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200'
        };
    }

    /**
     * Get status display color
     */
    public function getStatusColorAttribute()
    {
        return $this->isActive() ? 'text-green-600' : 'text-red-600';
    }

    /**
     * Get status display text
     */
    public function getStatusTextAttribute()
    {
        return $this->isActive() ? 'Activ' : 'Inactiv';
    }

    /**
     * Get formatted creation date
     */
    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->format('d.m.Y H:i');
    }

    /**
     * Get account age in days
     */
    public function getAccountAgeDaysAttribute()
    {
        return $this->created_at->diffInDays(now());
    }

    /**
     * Relationship with subscriptions
     */
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Get current active subscription
     */
    public function currentSubscription()
    {
        return $this->subscriptions()
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now())
            ->latest('start_date')
            ->first();
    }

    /**
     * Check if user has active subscription
     */
    public function hasActiveSubscription()
    {
        return $this->currentSubscription() !== null;
    }

    /**
     * Get subscription status for display
     */
    public function getSubscriptionStatusAttribute()
    {
        $current = $this->currentSubscription();
        
        if ($current) {
            return [
                'has_subscription' => true,
                'plan_name' => $current->plan->name ?? 'Plan necunoscut',
                'expires_at' => $current->end_date,
                'status' => 'Activ',
                'color' => 'text-green-600'
            ];
        }

        return [
            'has_subscription' => false,
            'plan_name' => 'Fără abonament',
            'expires_at' => null,
            'status' => 'Inactiv',
            'color' => 'text-gray-600'
        ];
    }

    /**
     * Scope for filtering by role
     */
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope for active users
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for inactive users
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope for users with active subscriptions
     */
    public function scopeWithActiveSubscriptions($query)
    {
        return $query->whereHas('subscriptions', function($q) {
            $q->where('status', 'active')
              ->whereDate('end_date', '>=', now());
        });
    }

    /**
     * Scope for search
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    /**
     * Update last login timestamp
     */
    public function updateLastLogin()
    {
        $this->update(['last_login_at' => now()]);
    }

    /**
     * Check if user can be deleted
     */
    public function canBeDeleted()
    {
        // Nu poate fi șters dacă:
        // 1. Este utilizatorul curent logat
        // 2. Este singurul super admin (opțional)
        
        if ($this->id === auth()->id()) {
            return false;
        }

        // Verifică dacă este singurul super admin
        if ($this->isSuperAdmin()) {
            $superAdminCount = self::where('role', 'superadmin')
                                  ->where('is_super_admin', true)
                                  ->count();
            return $superAdminCount > 1;
        }

        return true;
    }

    /**
     * Get deletion restriction message
     */
    public function getDeletionRestrictionMessage()
    {
        if ($this->id === auth()->id()) {
            return 'Nu poți să te ștergi pe tine însuți.';
        }

        if ($this->isSuperAdmin()) {
            $superAdminCount = self::where('role', 'superadmin')
                                  ->where('is_super_admin', true)
                                  ->count();
            if ($superAdminCount <= 1) {
                return 'Nu poți șterge singurul super administrator.';
            }
        }

        return null;
    }
}