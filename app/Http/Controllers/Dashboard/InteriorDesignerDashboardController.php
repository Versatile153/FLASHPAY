<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InteriorDesignerDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('role:interior_designer');
    }

    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'projects_completed' => 28,
            'ongoing_projects' => 5,
            'clients' => 24,
            'portfolio_views' => 345,
        ];
        
        $ongoingProjects = [
            ['name' => 'Luxury Apartment', 'location' => 'Lagos', 'style' => 'Modern', 'progress' => 70],
            ['name' => 'Corporate Office', 'location' => 'Abuja', 'style' => 'Minimalist', 'progress' => 40],
            ['name' => 'Hotel Lobby', 'location' => 'Port Harcourt', 'style' => 'Contemporary', 'progress' => 25],
        ];
        
        $recentProjects = [
            ['name' => '5-Bedroom Villa', 'client' => 'Mr. Adebayo', 'style' => 'Classic', 'completed' => '2 weeks ago'],
            ['name' => 'Restaurant Interior', 'client' => 'ABC Hospitality', 'style' => 'Industrial', 'completed' => '1 month ago'],
            ['name' => 'Executive Office', 'client' => 'DEF Company', 'style' => 'Modern', 'completed' => '1.5 months ago'],
        ];
        
        return view('dashboards.interior-designer', compact('user', 'stats', 'ongoingProjects', 'recentProjects'));
    }
}