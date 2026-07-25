<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContractorDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('role:contractor');
    }

    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'active_projects' => 3,
            'completed_projects' => 18,
            'team_members' => 12,
            'pending_bids' => 5,
        ];
        
        $activeProjects = [
            ['name' => 'Commercial Plaza', 'location' => 'Lagos', 'budget' => '₦500M', 'progress' => 65],
            ['name' => 'Housing Estate', 'location' => 'Abuja', 'budget' => '₦800M', 'progress' => 30],
            ['name' => 'Office Complex', 'location' => 'Enugu', 'budget' => '₦350M', 'progress' => 90],
        ];
        
        $recentBids = [
            ['project' => '4-Bedroom Duplex', 'client' => 'Mr. Adebayo', 'status' => 'Under Review'],
            ['project' => 'School Building', 'client' => 'State Government', 'status' => 'Shortlisted'],
            ['project' => 'Shopping Mall', 'client' => 'ABC Developers', 'status' => 'Submitted'],
        ];
        
        return view('dashboards.contractor', compact('user', 'stats', 'activeProjects', 'recentBids'));
    }
}