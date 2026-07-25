<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeveloperDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('role:developer');
    }

    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'active_projects' => 4,
            'completed_projects' => 12,
            'properties_sold' => 156,
            'revenue' => '₦8.5B',
        ];
        
        $activeProjects = [
            ['name' => 'Green Valley Estate', 'location' => 'Abuja', 'units' => 45, 'completion' => 65],
            ['name' => 'Luxury Towers', 'location' => 'Lagos', 'units' => 120, 'completion' => 30],
            ['name' => 'Garden City Residences', 'location' => 'Enugu', 'units' => 60, 'completion' => 80],
            ['name' => 'Commercial Hub', 'location' => 'Port Harcourt', 'units' => 20, 'completion' => 15],
        ];
        
        $recentSales = [
            ['property' => '3-Bedroom Apartment', 'value' => '₦65M', 'buyer' => 'Mr. Adebayo', 'date' => '2 days ago'],
            ['property' => '5-Bedroom Duplex', 'value' => '₦150M', 'buyer' => 'Mrs. Okafor', 'date' => '5 days ago'],
            ['property' => 'Commercial Shop', 'value' => '₦40M', 'buyer' => 'Mr. Eze', 'date' => '1 week ago'],
        ];
        
        return view('dashboards.developer', compact('user', 'stats', 'activeProjects', 'recentSales'));
    }
}