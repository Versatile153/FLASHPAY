<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('role:admin');
    }

    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'total_users' => User::count(),
            'homeowners' => User::where('role', 'homeowner')->count(),
            'suppliers' => User::where('role', 'supplier')->count(),
            'professionals' => User::whereIn('role', ['engineer', 'architect', 'quantity_surveyor'])->count(),
            'contractors' => User::where('role', 'contractor')->count(),
            'developers' => User::where('role', 'developer')->count(),
            'interior_designers' => User::where('role', 'interior_designer')->count(),
            'active_users' => User::where('is_active', true)->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
        ];
        
        $recentUsers = User::latest()->limit(10)->get();
        
        $userGrowth = [
            ['month' => 'Jan', 'count' => 120],
            ['month' => 'Feb', 'count' => 145],
            ['month' => 'Mar', 'count' => 180],
            ['month' => 'Apr', 'count' => 210],
            ['month' => 'May', 'count' => 245],
            ['month' => 'Jun', 'count' => 280],
        ];
        
        return view('dashboards.admin', compact('user', 'stats', 'recentUsers', 'userGrowth'));
    }
}