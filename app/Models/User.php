<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Role constants
    const ROLE_HOMEOWNER = 'homeowner';
    const ROLE_SUPPLIER = 'supplier';
    const ROLE_CONTRACTOR = 'contractor';
    const ROLE_ENGINEER = 'engineer';
    const ROLE_ARCHITECT = 'architect';
    const ROLE_QUANTITY_SURVEYOR = 'quantity_surveyor';
    const ROLE_DEVELOPER = 'developer';
    const ROLE_INTERIOR_DESIGNER = 'interior_designer';
    const ROLE_ADMIN = 'admin';

    protected $fillable = [
        'first_name',
        'last_name',
        'name',
        'email',
        'phone',
        'password',
        'role',
        'company_name',
        'company',
        'user_id',
        'is_active',
        'is_verified',
        'verification_method',
        'verification_code',
        'interests',
        'email_verified_at',
        'registration_ip',
        'user_agent',
        'last_login_at',
        'remember_token',
        // Settings fields
        'location',
        'profession',
        'profile_visibility',
        'push_notifications',
        'email_notifications',
        'whatsapp_notifications',
        'project_update_frequency',
        'promotions',
        'newsletters',
        'price_alerts',
        'weekly_reports',
        'allow_recommendations',
        'allow_analytics',
        'personalized',
        'search_visibility',
        'two_factor_method',
        'subscription_plan',
        'subscription_price',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'verification_code',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
        'interests' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        // Settings casts
        'push_notifications' => 'boolean',
        'email_notifications' => 'boolean',
        'whatsapp_notifications' => 'boolean',
        'promotions' => 'boolean',
        'newsletters' => 'boolean',
        'price_alerts' => 'boolean',
        'weekly_reports' => 'boolean',
        'allow_recommendations' => 'boolean',
        'allow_analytics' => 'boolean',
        'personalized' => 'boolean',
    ];

    // ========== ATTRIBUTES ==========

    public function getFullNameAttribute()
    {
        if ($this->first_name && $this->last_name) {
            return trim($this->first_name . ' ' . $this->last_name);
        }
        return $this->name ?? 'User';
    }

    public function getNameAttribute($value)
    {
        return $value ?? $this->full_name;
    }

    public function getInitialsAttribute()
    {
        $parts = explode(' ', trim($this->full_name));
        $initials = '';
        foreach ($parts as $part) {
            if (!empty($part)) {
                $initials .= strtoupper(substr($part, 0, 1));
            }
        }
        return $initials ?: 'U';
    }

    public function getAvatarUrlAttribute()
    {
        return "https://ui-avatars.com/api/?name=" . urlencode($this->full_name) . "&background=0D452B&color=fff&bold=true&size=100";
    }

    public function getRoleLabelAttribute()
    {
        $roles = [
            self::ROLE_HOMEOWNER => 'Homeowner',
            self::ROLE_SUPPLIER => 'Supplier',
            self::ROLE_CONTRACTOR => 'Contractor',
            self::ROLE_ENGINEER => 'Engineer',
            self::ROLE_ARCHITECT => 'Architect',
            self::ROLE_QUANTITY_SURVEYOR => 'Quantity Surveyor',
            self::ROLE_DEVELOPER => 'Developer',
            self::ROLE_INTERIOR_DESIGNER => 'Interior Designer',
            self::ROLE_ADMIN => 'Administrator',
        ];

        return $roles[$this->role] ?? ucfirst($this->role);
    }

    public function getRoleBadgeClassAttribute()
    {
        $badges = [
            self::ROLE_HOMEOWNER => 'bg-green-100 text-green-800',
            self::ROLE_SUPPLIER => 'bg-blue-100 text-blue-800',
            self::ROLE_CONTRACTOR => 'bg-indigo-100 text-indigo-800',
            self::ROLE_ENGINEER => 'bg-purple-100 text-purple-800',
            self::ROLE_ARCHITECT => 'bg-pink-100 text-pink-800',
            self::ROLE_QUANTITY_SURVEYOR => 'bg-orange-100 text-orange-800',
            self::ROLE_DEVELOPER => 'bg-teal-100 text-teal-800',
            self::ROLE_INTERIOR_DESIGNER => 'bg-rose-100 text-rose-800',
            self::ROLE_ADMIN => 'bg-red-100 text-red-800',
        ];

        return $badges[$this->role] ?? 'bg-gray-100 text-gray-800';
    }

    public function getDashboardRouteAttribute()
    {
        $routes = [
            self::ROLE_HOMEOWNER => 'dashboard.homeowner',
            self::ROLE_SUPPLIER => 'dashboard.supplier',
            self::ROLE_CONTRACTOR => 'dashboard.contractor',
            self::ROLE_ENGINEER => 'dashboard.engineer',
            self::ROLE_ARCHITECT => 'dashboard.architect',
            self::ROLE_QUANTITY_SURVEYOR => 'dashboard.quantity-surveyor',
            self::ROLE_DEVELOPER => 'dashboard.developer',
            self::ROLE_INTERIOR_DESIGNER => 'dashboard.interior-designer',
            self::ROLE_ADMIN => 'dashboard.admin',
        ];

        return $routes[$this->role] ?? 'home';
    }

    public function getIsBusinessAccountAttribute()
    {
        $businessRoles = [
            self::ROLE_SUPPLIER,
            self::ROLE_CONTRACTOR,
            self::ROLE_ENGINEER,
            self::ROLE_ARCHITECT,
            self::ROLE_QUANTITY_SURVEYOR,
            self::ROLE_DEVELOPER,
            self::ROLE_INTERIOR_DESIGNER,
        ];

        return in_array($this->role, $businessRoles);
    }

    // ========== RELATIONSHIPS ==========

    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(UserActivityLog::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function unreadNotifications()
    {
        return $this->notifications()->unread();
    }

    // ========== SCOPES ==========

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    // ========== ROLE CHECK METHODS ==========

    public function isHomeowner()
    {
        return $this->role === self::ROLE_HOMEOWNER;
    }

    public function isSupplier()
    {
        return $this->role === self::ROLE_SUPPLIER;
    }

    public function isContractor()
    {
        return $this->role === self::ROLE_CONTRACTOR;
    }

    public function isEngineer()
    {
        return $this->role === self::ROLE_ENGINEER;
    }

    public function isArchitect()
    {
        return $this->role === self::ROLE_ARCHITECT;
    }

    public function isQuantitySurveyor()
    {
        return $this->role === self::ROLE_QUANTITY_SURVEYOR;
    }

    public function isDeveloper()
    {
        return $this->role === self::ROLE_DEVELOPER;
    }

    public function isInteriorDesigner()
    {
        return $this->role === self::ROLE_INTERIOR_DESIGNER;
    }

    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function hasRole($role)
    {
        return $this->role === $role;
    }

    public function hasAnyRole($roles)
    {
        return in_array($this->role, (array) $roles);
    }

    // ========== STATUS HELPERS ==========

    public function activate()
    {
        $this->update(['is_active' => true]);
        return $this;
    }

    public function deactivate()
    {
        $this->update(['is_active' => false]);
        return $this;
    }

    public function isActive()
    {
        return $this->is_active;
    }

    public function verify()
    {
        $this->update(['is_verified' => true, 'email_verified_at' => now()]);
        return $this;
    }

    public function isVerified()
    {
        return $this->is_verified;
    }

    // ========== STATIC HELPERS ==========

    public static function getRoleOptions()
    {
        return [
            self::ROLE_HOMEOWNER => 'Homeowner',
            self::ROLE_SUPPLIER => 'Supplier',
            self::ROLE_CONTRACTOR => 'Contractor',
            self::ROLE_ENGINEER => 'Engineer',
            self::ROLE_ARCHITECT => 'Architect',
            self::ROLE_QUANTITY_SURVEYOR => 'Quantity Surveyor',
            self::ROLE_DEVELOPER => 'Developer',
            self::ROLE_INTERIOR_DESIGNER => 'Interior Designer',
            self::ROLE_ADMIN => 'Administrator',
        ];
    }

    public static function getRoleIcon($role)
    {
        $icons = [
            self::ROLE_HOMEOWNER => 'fa-solid fa-house',
            self::ROLE_SUPPLIER => 'fa-solid fa-warehouse',
            self::ROLE_CONTRACTOR => 'fa-solid fa-hard-hat',
            self::ROLE_ENGINEER => 'fa-solid fa-helmet-safety',
            self::ROLE_ARCHITECT => 'fa-solid fa-building-columns',
            self::ROLE_QUANTITY_SURVEYOR => 'fa-solid fa-calculator',
            self::ROLE_DEVELOPER => 'fa-solid fa-city',
            self::ROLE_INTERIOR_DESIGNER => 'fa-solid fa-palette',
            self::ROLE_ADMIN => 'fa-solid fa-user-tie',
        ];

        return $icons[$role] ?? 'fa-solid fa-user';
    }

    public static function getRoleDescription($role)
    {
        $descriptions = [
            self::ROLE_HOMEOWNER => 'Building or renovating your home',
            self::ROLE_SUPPLIER => 'Selling construction materials',
            self::ROLE_CONTRACTOR => 'Construction company',
            self::ROLE_ENGINEER => 'Civil/Structural engineering',
            self::ROLE_ARCHITECT => 'Design & planning',
            self::ROLE_QUANTITY_SURVEYOR => 'Cost estimation & management',
            self::ROLE_DEVELOPER => 'Real estate development',
            self::ROLE_INTERIOR_DESIGNER => 'Design & finishing',
            self::ROLE_ADMIN => 'Platform administration',
        ];

        return $descriptions[$role] ?? '';
    }

    public static function getBusinessRoles()
    {
        return [
            self::ROLE_SUPPLIER,
            self::ROLE_CONTRACTOR,
            self::ROLE_ENGINEER,
            self::ROLE_ARCHITECT,
            self::ROLE_QUANTITY_SURVEYOR,
            self::ROLE_DEVELOPER,
            self::ROLE_INTERIOR_DESIGNER,
        ];
    }
}