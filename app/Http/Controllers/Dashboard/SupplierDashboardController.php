<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware('role:supplier');
    }

    public function index()
    {
        $user = Auth::user();
        
        // Sample data - in production, this would come from the database
        $stats = [
            'profile_views' => 235,
            'leads' => 18,
            'products' => 42,
            'quotes' => 7,
            'reviews' => 14,
            'revenue' => '₦1,250,000',
        ];
        
        $recentLeads = [
            ['client' => 'John D.', 'product' => 'Turkish Door', 'location' => 'Abuja', 'status' => 'New'],
            ['client' => 'Sarah O.', 'product' => 'Marble', 'location' => 'Lagos', 'status' => 'Contacted'],
            ['client' => 'David A.', 'product' => 'Roofing', 'location' => 'Abuja', 'status' => 'Closed'],
        ];
        
        $products = [
            ['name' => 'Israeli Door', 'price' => '₦380,000', 'views' => 500, 'status' => 'Active'],
            ['name' => 'Turkish Door', 'price' => '₦450,000', 'views' => 320, 'status' => 'Active'],
            ['name' => 'Marble', 'price' => '₦18,000', 'views' => 210, 'status' => 'Active'],
        ];
        
        $recentReviews = [
            ['text' => 'Very reliable supplier. Delivered ahead of schedule.', 'author' => 'Mr. Adebayo, Lagos', 'rating' => 5],
            ['text' => 'Excellent service and quality products.', 'author' => 'Mrs. Okafor, Abuja', 'rating' => 5],
            ['text' => 'Fast delivery and competitive pricing.', 'author' => 'Chief Eze, Enugu', 'rating' => 4],
        ];
        
        $teamMembers = [
            ['name' => 'Ahmed', 'role' => 'Sales'],
            ['name' => 'Grace', 'role' => 'Admin'],
            ['name' => 'Peter', 'role' => 'Manager'],
        ];
        
        $recentActivities = [
            ['action' => 'New customer enquiry received', 'time' => '2 min ago', 'icon' => 'blue'],
            ['action' => 'Quote accepted by customer', 'time' => '1 hour ago', 'icon' => 'green'],
            ['action' => 'Profile viewed by 12 people', 'time' => '3 hours ago', 'icon' => 'gold'],
            ['action' => 'New review received', 'time' => '5 hours ago', 'icon' => 'purple'],
            ['action' => 'Subscription renewed', 'time' => '1 day ago', 'icon' => 'blue'],
        ];
        
        return view('dashboard.supplier', compact(
            'user', 
            'stats', 
            'recentLeads', 
            'products', 
            'recentReviews',
            'teamMembers',
            'recentActivities'
        ));
    }
}