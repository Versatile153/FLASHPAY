<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SettingsController;

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\HomeownerDashboardController;
use App\Http\Controllers\Dashboard\SupplierDashboardController;
use App\Http\Controllers\Dashboard\ContractorDashboardController;
use App\Http\Controllers\Dashboard\EngineerDashboardController;
use App\Http\Controllers\Dashboard\ArchitectDashboardController;
use App\Http\Controllers\Dashboard\QuantitySurveyorDashboardController;
use App\Http\Controllers\Dashboard\DeveloperDashboardController;
use App\Http\Controllers\Dashboard\InteriorDesignerDashboardController;
use App\Http\Controllers\Dashboard\AdminDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============================================
// PUBLIC ROUTES
// ============================================

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/calculate', function () {
    return view('pages.calculators');
})->name('calculate');
Route::get('/helpcenter', function () {
    return view('pages.help');
})->name('help');
Route::get('/community', function () {
    return view('community');
})->name('community');

Route::get('/materials', function () {
    return view('pages.materials');
})->name('materials');

Route::get('/marketplace', function () {
    return view('pages.marketplace');
})->name('marketplace');

Route::get('/professionals', function () {
    return view('pages.professionals');
})->name('professionals');

Route::get('/pricing', function () {
    return view('pages.pricing');
})->name('pricing');

Route::get('/ai/buildwise', function () {
    return view('pages.ai');
})->name('ai');

Route::get('/sitemap/buildwise', function () {
    return view('pages.site');
})->name('site');

Route::get('/terms/buildwise', function () {
    return view('pages.terms');
})->name('terms');

Route::get('/privacy/buildwise', function () {
    return view('pages.privacy');
})->name('privacy');

Route::get('/cookie/buildwise', function () {
    return view('pages.cookies');
})->name('cookie');

Route::get('/resources/buildwise', function () {
    return view('pages.resources');
})->name('resources');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/blog', function () {
    return view('pages.blog');
})->name('blog');


Route::get('/vendor/directory', function () {
    return view('pages.vendor');
})->name('vendor');

Route::get('/market/place', function () {
    return view('pages.market');
})->name('market');


Route::get('/quote/generation', function () {
    return view('pages.quote');
})->name('quote');


Route::get('/faq', function () {
    return view('pages.faq');
})->name('faq');

// ============================================
// AUTHENTICATION ROUTES
// ============================================

Auth::routes(['verify' => true]);

// ============================================
// DASHBOARD ROUTES (Protected)
// ============================================

Route::middleware(['auth', 'verified'])->group(function () {

    // Main Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Role-specific dashboards
    Route::get('/dashboard/homeowner', [HomeownerDashboardController::class, 'index'])
        ->name('dashboard.homeowner')
        ->middleware('role:homeowner');

    Route::get('/dashboard/supplier', [SupplierDashboardController::class, 'index'])
        ->name('dashboard.supplier')
        ->middleware('role:supplier');

    Route::get('/dashboard/contractor', [ContractorDashboardController::class, 'index'])
        ->name('dashboard.contractor')
        ->middleware('role:contractor');

    Route::get('/dashboard/engineer', [EngineerDashboardController::class, 'index'])
        ->name('dashboard.engineer')
        ->middleware('role:engineer');

    Route::get('/dashboard/architect', [ArchitectDashboardController::class, 'index'])
        ->name('dashboard.architect')
        ->middleware('role:architect');

    Route::get('/dashboard/quantity-surveyor', [QuantitySurveyorDashboardController::class, 'index'])
        ->name('dashboard.quantity-surveyor')
        ->middleware('role:quantity_surveyor');

    Route::get('/dashboard/developer', [DeveloperDashboardController::class, 'index'])
        ->name('dashboard.developer')
        ->middleware('role:developer');

    Route::get('/dashboard/interior-designer', [InteriorDesignerDashboardController::class, 'index'])
        ->name('dashboard.interior-designer')
        ->middleware('role:interior_designer');

    Route::get('/dashboard/admin', [AdminDashboardController::class, 'index'])
        ->name('dashboard.admin')
        ->middleware('role:admin');

    // ============================================
    // PROFILE ROUTES
    // ============================================

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ============================================
    // SETTINGS ROUTES
    // ============================================

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::put('/settings/notifications', [SettingsController::class, 'updateNotifications'])->name('settings.notifications');
    Route::put('/settings/privacy', [SettingsController::class, 'updatePrivacy'])->name('settings.privacy');
    Route::put('/settings/preferences', [SettingsController::class, 'updatePreferences'])->name('settings.preferences');

    // ============================================
    // PROJECT ROUTES
    // ============================================

    Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // ============================================
    // SEARCH ROUTES
    // ============================================

    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::get('/search/results', [SearchController::class, 'results'])->name('search.results');
    Route::get('/search/ajax', [SearchController::class, 'ajax'])->name('search.ajax');

    // ============================================
    // NOTIFICATION ROUTES
    // ============================================




Route::middleware(['auth'])->group(function () {
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::get('/notifications/unread', [NotificationController::class, 'getUnread'])->name('notifications.unread');
    Route::get('/notifications/type/{type}', [NotificationController::class, 'getByType'])->name('notifications.type');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::delete('/notifications/clear-all', [NotificationController::class, 'clearAll'])->name('notifications.clear-all');
    Route::put('/notifications/preferences', [NotificationController::class, 'updatePreferences'])->name('notifications.preferences');
    Route::get('/notifications/preferences', [NotificationController::class, 'getPreferences'])->name('notifications.preferences.get');
});

    // ============================================
    // COMMUNITY ROUTES
    // ============================================

    Route::get('/community/posts', [CommunityController::class, 'posts'])->name('community.posts');
    Route::get('/community/posts/{post}', [CommunityController::class, 'showPost'])->name('community.posts.show');
    Route::post('/community/posts', [CommunityController::class, 'storePost'])->name('community.posts.store');
    Route::post('/community/posts/{post}/comment', [CommunityController::class, 'storeComment'])->name('community.comments.store');
    Route::post('/community/posts/{post}/like', [CommunityController::class, 'like'])->name('community.like');

    // ============================================
    // ADDITIONAL PAGES (Protected)
    // ============================================

    Route::get('/calculator', function () {
        return view('pages.calculator');
    })->name('calculator');
});

// ============================================
// REDIRECT ROUTES
// ============================================

Route::redirect('/home', '/dashboard')->name('home.redirect');

// ============================================
// FALLBACK ROUTE (404)
// ============================================

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});


Route::middleware(['auth'])->group(function () {
    // Settings Routes
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');
    Route::put('/settings/notifications', [SettingsController::class, 'updateNotifications'])->name('settings.notifications.update');
    Route::put('/settings/privacy', [SettingsController::class, 'updatePrivacy'])->name('settings.privacy.update');
});
// ============================================
// ADMIN ROUTES (Protected with Admin Middleware)
// ============================================

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::post('/users/{user}/activate', [AdminController::class, 'activateUser'])->name('admin.users.activate');
    Route::post('/users/{user}/deactivate', [AdminController::class, 'deactivateUser'])->name('admin.users.deactivate');
    
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
});