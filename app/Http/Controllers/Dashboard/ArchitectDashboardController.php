<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArchitectDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('role:architect');
    }

    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'projects_designed' => 42,
            'ongoing_projects' => 6,
            'clients' => 28,
            'portfolio_views' => 567,
        ];
        
        $recentProjects = [
            ['name' => 'Modern Villa', 'location' => 'Abuja', 'status' => 'Design Phase', 'size' => '450m²'],
            ['name' => 'Commercial Complex', 'location' => 'Lagos', 'status' => 'Construction', 'size' => '1,200m²'],
            ['name' => 'Residential Estate', 'location' => 'Enugu', 'status' => 'Concept', 'size' => '5,000m²'],
        ];
        
        $portfolioHighlights = [
            ['name' => 'Luxury Residence - Banana Island', 'year' => '2025', 'image' => 'banana-island.jpg'],
            ['name' => 'Corporate Headquarters - Victoria Island', 'year' => '2025', 'image' => 'corporate-hq.jpg'],
            ['name' => 'Mixed-Use Development - Abuja', 'year' => '2024', 'image' => 'mixed-use.jpg'],
        ];
        
        return view('dashboards.architect', compact('user', 'stats', 'recentProjects', 'portfolioHighlights'));
    }
}