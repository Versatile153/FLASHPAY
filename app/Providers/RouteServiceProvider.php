<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Get the role-based dashboard route for a user.
     *
     * @param \App\Models\User $user
     * @return string
     */
    public static function getDashboardRoute($user)
    {
        if (!$user) {
            return '/login';
        }

        $roleRoutes = [
            'homeowner' => '/dashboard/homeowner',
            'supplier' => '/dashboard/supplier',
            'contractor' => '/dashboard/contractor',
            'engineer' => '/dashboard/engineer',
            'architect' => '/dashboard/architect',
            'quantity_surveyor' => '/dashboard/quantity-surveyor',
            'developer' => '/dashboard/developer',
            'interior_designer' => '/dashboard/interior-designer',
            'admin' => '/dashboard/admin',
        ];

        return $roleRoutes[$user->role] ?? '/dashboard';
    }

    /**
     * Get the named route for role-based dashboard.
     *
     * @param \App\Models\User $user
     * @return string
     */
    public static function getDashboardRouteName($user)
    {
        if (!$user) {
            return 'login';
        }

        $roleRoutes = [
            'homeowner' => 'dashboard.homeowner',
            'supplier' => 'dashboard.supplier',
            'contractor' => 'dashboard.contractor',
            'engineer' => 'dashboard.engineer',
            'architect' => 'dashboard.architect',
            'quantity_surveyor' => 'dashboard.quantity-surveyor',
            'developer' => 'dashboard.developer',
            'interior_designer' => 'dashboard.interior-designer',
            'admin' => 'dashboard.admin',
        ];

        return $roleRoutes[$user->role] ?? 'dashboard';
    }

    /**
     * Redirect to the appropriate dashboard based on user role.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public static function redirectToDashboard()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        $route = self::getDashboardRouteName($user);
        
        // Check if the route exists before redirecting
        if (!\Illuminate\Support\Facades\Route::has($route)) {
            // Fallback to main dashboard if role-specific route doesn't exist
            return redirect()->route('dashboard');
        }
        
        return redirect()->route($route);
    }
}