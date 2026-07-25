<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeownerDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('role:homeowner');
    }

    public function index()
    {
        $user = Auth::user();

        // Sample data - in production, this would come from the database
        $stats = [
            'projects' => 2,
            'saved_suppliers' => 15,
            'pending_quotes' => 4,
            'price_alerts' => 7,
        ];

        $recentProjects = [
            [
                'name' => '4-Bedroom Duplex',
                'location' => 'Guzape, Abuja',
                'status' => 'Roofing Stage',
                'budget' => '₦85,000,000',
                'progress' => 65,
                'stages' => ['Planning', 'Foundation', 'Structure', 'Roofing', 'Finishing', 'Completed'],
                'completed_stages' => ['Planning', 'Foundation', 'Structure']
            ],
            [
                'name' => 'Office Renovation',
                'location' => 'Wuse, Abuja',
                'status' => 'Finishing Stage',
                'budget' => '₦45,000,000',
                'progress' => 85,
                'stages' => ['Planning', 'Foundation', 'Structure', 'Roofing', 'Finishing', 'Completed'],
                'completed_stages' => ['Planning', 'Foundation', 'Structure', 'Roofing']
            ]
        ];

        return view('dashboard.homeowner', compact('user', 'stats', 'recentProjects'));
    }
}