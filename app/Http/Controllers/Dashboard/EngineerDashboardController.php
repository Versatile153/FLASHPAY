<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EngineerDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('role:engineer');
    }

    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'projects' => 15,
            'clients' => 8,
            'reviews' => 24,
            'certifications' => 4,
        ];
        
        $recentProjects = [
            ['name' => 'Structural Design - 12-Storey Building', 'location' => 'Lagos', 'status' => 'Completed'],
            ['name' => 'Foundation Design - Housing Estate', 'location' => 'Abuja', 'status' => 'In Progress'],
            ['name' => 'Structural Assessment - Mall', 'location' => 'Port Harcourt', 'status' => 'Pending'],
        ];
        
        $upcomingTasks = [
            ['task' => 'Site Visit - Abuja', 'date' => 'Tomorrow', 'priority' => 'High'],
            ['task' => 'Structural Review - Lagos', 'date' => 'In 3 days', 'priority' => 'Medium'],
            ['task' => 'Client Meeting - Online', 'date' => 'In 5 days', 'priority' => 'Low'],
        ];
        
        return view('dashboards.engineer', compact('user', 'stats', 'recentProjects', 'upcomingTasks'));
    }
}