<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Investment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdvertiseController extends Controller
{
    public function index()
    {
        return view('advertise');
    }
    public function roi()
{
    $user = Auth::user();
    $investments = Investment::where('user_id', $user->id)->get();

    // Calculate statistics
    $totalInvestment = $investments->sum('investment_amount');
    $totalEarnings = $investments->sum('daily_earning');
    $totalCombined = $investments->sum(function ($investment) {
        return $investment->investment_amount + $investment->daily_earning;
    });

    return view('roi', compact('investments', 'totalInvestment', 'totalEarnings', 'totalCombined'));
}

    public function store(Request $request)
{
 $request->validate([
    'package' => 'required|in:basic,starter,standard,advanced,premium,pro,business,elite,elite-plus,diamond',
    'investment_amount' => 'required|numeric|min:2000|max:200000',
    'product_category' => 'required|in:food,electronics,electrical',
    'product_name' => 'required|string|max:255',
    'description' => 'required|string|max:1000',
]);
    $user = auth()->user();
    $investmentAmount = $request->investment_amount;

$packageDetails = [
    'basic'       => ['rate' => 0.10],
    'starter'     => ['rate' => 0.10],
    'standard'    => ['rate' => 0.10],
    'advanced'    => ['rate' => 0.10],
    'premium'     => ['rate' => 0.10],
    'pro'         => ['rate' => 0.10],
    'business'    => ['rate' => 0.00],     // note: this one is 0% as per your original code
    'elite'       => ['rate' => 0.10],
    'elite-plus'  => ['rate' => 0.10],
    'diamond'     => ['rate' => 0.10],     // ← new entry
];

    $package = $request->package;
    $dailyEarningRate = $packageDetails[$package]['rate'];
    $duration = 5;

    $totalApproved = Deposit::where('user_id', $user->id)
        ->where('status', 'approved')
        ->sum('amount');

    if ($totalApproved < $investmentAmount) {
        return redirect()->back()->with('error', 'Insufficient approved deposit balance to place this advertisement.');
    }

    DB::transaction(function () use ($user, $investmentAmount, $request, $dailyEarningRate, $duration) {
        $remainingAmount = $investmentAmount;
        $deposits = Deposit::where('user_id', $user->id)
            ->where('status', 'approved')
            ->where('amount', '>', 0)
            ->orderBy('created_at', 'asc')
            ->get();

        foreach ($deposits as $deposit) {
            if ($remainingAmount <= 0) break;
            $deductible = min($deposit->amount, $remainingAmount);
            $deposit->amount -= $deductible;
            $remainingAmount -= $deductible;
            $deposit->save();
        }

        Investment::create([
            'user_id' => $user->id,
            'package' => $request->package,
            'investment_amount' => $investmentAmount,
            'daily_earning' => 0, // Start at 0
            'total' => $investmentAmount,
            'duration' => $duration,
            'product_category' => $request->product_category,
            'product_name' => $request->product_name,
            'description' => $request->description,
            'status' => 'active',
            'start_date' => now(),
            'end_date' => now()->addDays($duration),
        ]);
    });

    return redirect()->back()->with('success', 'Advertisement placed successfully! Your investment is now active.');
}
}