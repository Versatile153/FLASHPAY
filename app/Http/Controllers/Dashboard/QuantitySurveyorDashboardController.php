<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuantitySurveyorDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('role:quantity_surveyor');
    }

    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'projects' => 22,
            'estimates_prepared' => 34,
            'clients' => 15,
            'accuracy_rate' => 94,
        ];
        
        $recentEstimates = [
            ['project' => '4-Bedroom Duplex', 'value' => '₦120M', 'status' => 'Approved'],
            ['project' => 'Commercial Plaza', 'value' => '₦500M', 'status' => 'Under Review'],
            ['project' => 'Housing Estate', 'value' => '₦800M', 'status' => 'Pending'],
        ];
        
        $costTrends = [
            ['material' => 'Cement', 'change' => '+2.5%', 'trend' => 'up'],
            ['material' => 'Steel', 'change' => '-1.2%', 'trend' => 'down'],
            ['material' => 'Tiles', 'change' => '+0.8%', 'trend' => 'up'],
            ['material' => 'Roofing', 'change' => '+1.5%', 'trend' => 'up'],
        ];
        
        return view('dashboards.quantity-surveyor', compact('user', 'stats', 'recentEstimates', 'costTrends'));
    }
}