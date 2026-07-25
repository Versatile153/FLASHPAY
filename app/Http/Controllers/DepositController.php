<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deposit;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\DepositCreatedMail;
use App\Models\Withdrawal;
use App\Models\Investment;
use App\Mail\ReceiptUploadedMail;

class DepositController extends Controller
{
    public function index()
    {
        return view('deposits.index');
    }
    
  public function create()
{
    $user = auth()->user(); // Get the authenticated user
    $deposits = Deposit::where('user_id', $user->id)->orderBy('created_at', 'desc')->get(); // Fetch user's deposits history

    return view('deposit.create', compact('deposits'));
}


    
  public function advert()
{
    $user = auth()->user(); // Get the authenticated user
    $deposits = Deposit::where('user_id', $user->id)->orderBy('created_at', 'desc')->get(); // Fetch user's deposits history

    return view('deposit.advert', compact('deposits'));
}


  public function wallets()
{
    $user = auth()->user(); // Get the authenticated user
    $deposits = Deposit::where('user_id', $user->id)->orderBy('created_at', 'desc')->get(); // Fetch user's deposits history

    return view('deposit.wallets', compact('deposits'));
}



public function affiliates()
{
    $user = auth()->user();

    // People referred by current user + their deposits (latest first)
    $referredUsers = User::where('referrer_id', $user->id)
        ->with(['deposits' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }])
        ->orderBy('created_at', 'desc')           // optional: newest referrals first
        ->get();

    // Current user's total referral earnings (already stored in users table)
    $referralEarnings = $user->referral_earnings ?? 0;

    // Current user's own deposits
    $deposits = Deposit::where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->get();

    return view('deposit.affiliates', compact(
        'referralEarnings',
        'referredUsers',
        'deposits'
    ));
}
public function withdraw()
{
    $profile = Auth::user()->profile; // Fetch user's profile
    $withdrawals = Withdrawal::where('user_id', Auth::id())
        ->orderBy('created_at', 'desc') // Most recent first
        ->get(); // Fetch all withdrawals for the user
    $investments = Investment::where('user_id', Auth::id())
        ->orderBy('created_at', 'desc') // Most recent first (optional, adjust as needed)
        ->get(); // Fetch all investments for the user

    return view('deposit.withdrawal', compact('profile', 'withdrawals', 'investments'));
}


public function store(Request $request)
{
    $request->validate([
        'amount' => 'required|numeric|min:500',
        'account_number' => 'required|string',
        'bank_name' => 'required|string',
    ]);

    $deposit = Deposit::create([
        'user_id' => Auth::id(),
        'name' => Auth::user()->name,
        'email' => Auth::user()->email,
        'amount' => $request->amount,
        'account_number' => $request->account_number,
        'bank_name' => $request->bank_name,
        'total' => $request->amount,
    ]);

    // Send email to the user
    Mail::to(Auth::user()->email)->send(new DepositCreatedMail($deposit));

    return redirect()->route('deposits.upload_receipt', $deposit->id)
        ->with('success', 'Deposit created! Proceed to upload receipt.');
}


  public function uploadReceiptForm($id)
{
    $user = auth()->user(); // Get authenticated user

    // Get the specific deposit
    $deposit = Deposit::where('id', $id)
                      ->where('user_id', $user->id)
                      ->firstOrFail();

    // Fetch all deposits of the user
    $deposits = Deposit::where('user_id', $user->id)
                        ->orderBy('created_at', 'desc')
                        ->get();

    return view('deposit.upload_receipt', compact('deposit', 'deposits'));
}


public function uploadReceipt(Request $request, $id)
{
    $request->validate([
        'receipt' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // Ensure deposit belongs to the logged in user
    $deposit = Deposit::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    if ($request->hasFile('receipt')) {

        $path = $request->file('receipt')->store('receipts', 'public');

        $deposit->update([
            'receipt' => $path,
            'status' => 'pending'
        ]);

        // Send confirmation email
        Mail::to($deposit->email)->send(new ReceiptUploadedMail($deposit));
    }

    Session::flash('success', 'Receipt uploaded successfully! Our team will review it shortly.');

    return redirect('/advertise');
}

  public function packages()
{
       $user = auth()->user(); 
        $deposits = Deposit::where('user_id', $user->id)->orderBy('created_at', 'desc')->get(); // Fetch user's deposits history
$packages = [
    ['name' => 'Starter Pack', 'price' => 2000, 'image' => 'https://blog.autochek.africa/wp-content/uploads/2019/06/Luxury-Cars-in-Nigeria-1.jpg'],
    ['name' => 'Silver Pack', 'price' => 5000, 'image' => 'https://verk.store/eng_pl_Wireless-gamepad-pad-for-android-ios-phones-2987_1.jpg'],
    ['name' => 'Gold Pack', 'price' => 10000, 'image' => 'https://verk.store/eng_pl_Wireless-gamepad-pad-for-android-ios-phones-2987_1.jpg'],
    ['name' => 'Diamond Pack', 'price' => 15000, 'image' => 'https://m.media-amazon.com/images/I/519VctN3LhL._SL500_.jpg'],
    ['name' => 'Platinum Pack', 'price' => 20000, 'image' => 'https://ng.jumia.is/unsafe/fit-in/500x500/filters:fill(white)/product/35/5180893/1.jpg?5705'],
    ['name' => 'Elite Pack', 'price' => 25000, 'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRbSWn0CqOnkR9Bz-xfl9aMRBcTnsO0gBE0iQ&s'],
    ['name' => 'VIP Pack', 'price' => 50000, 'image' => 'https://shashinki.com/shop/getimage/products/so-ps4.jpg'],
];


    return view('deposit.packages', compact('packages','deposits'));
}

public function purchasePackage(Request $request)
{
    $request->validate(['package_price' => 'required|numeric']);

    $userId = Auth::id();
    $packagePrice = $request->package_price;

    // Get the user's total approved balance (sum of total from deposits)
    $totalBalance = Deposit::where('user_id', $userId)
        ->where('status', 'approved')
        ->sum('total');

    // Check if user has enough funds
    if ($totalBalance < $packagePrice) {
        return back()->with('error', 'Insufficient balance!');
    }

    $remainingAmount = $packagePrice;

    // Get deposits with 'approved' status to deduct from, ordered by oldest first
    $deposits = Deposit::where('user_id', $userId)
        ->where('status', 'approved')
        ->where('total', '>', 0)
        ->orderBy('created_at', 'asc')
        ->get();

    foreach ($deposits as $deposit) {
        if ($remainingAmount <= 0) break;

        $deductibleAmount = min($remainingAmount, $deposit->total);
        $deposit->total -= $deductibleAmount;
        $remainingAmount -= $deductibleAmount;
        $deposit->save();
    }

    // Get the latest deposit record (after deductions) to update it
    $latestDeposit = Deposit::where('user_id', $userId)
        ->where('status', 'approved')
        ->latest()
        ->first();

    // Ensure we have a valid deposit record to update
    if ($latestDeposit) {
        $latestDeposit->update([
            'investment_amount' => $latestDeposit->investment_amount + $packagePrice,
            'total' => $packagePrice + $latestDeposit->daily_earning, // Package price + existing daily earnings
            'packages' => $request->package_name,
        ]);
    }

    Session::flash('success', 'Package purchased successfully!');
    return back();
}

    
    
    
    
    
    
    
    
    public function storewithdraw(Request $request)
{
    $request->validate([
        'withdrawal_amount' => 'required|numeric|min:1',
    ]);

    $user = auth()->user();
    $requested_amount = $request->withdrawal_amount;

    // Get eligible deposits for withdrawal (older than 5 days)
    $deposits = Deposit::where('user_id', $user->id)
        ->whereNull('withdrawal_requested_at')
        ->where('created_at', '<=', Carbon::now()->subDays(5)) // Only deposits older than 5 days
        ->orderBy('created_at', 'asc')
        ->get();

    if ($deposits->isEmpty()) {
        return redirect()->back()->with('error', 'You can only withdraw from deposits older than 5 days.');
    }

    // Calculate total available balance for withdrawal
    $total_balance = $deposits->sum('total');

    // Check if requested amount is valid
    if ($requested_amount > $total_balance) {
        return redirect()->back()->with('error', 'Insufficient balance.');
    }

    $withdrawn_amount = 0;

    foreach ($deposits as $deposit) {
        if ($requested_amount <= 0) break; // Stop once the full amount is deducted

        $deductible = min($deposit->total, $requested_amount);
        $deposit->update([
            'withdrawal_requested_at' => now(),
            'withdrawal_amount' => $deductible, // Save amount being withdrawn
            'total' => $deposit->total - $deductible, // Deduct from total
        ]);

        $requested_amount -= $deductible;
        $withdrawn_amount += $deductible;
    }

    return redirect()->route('home')->with('success', "Withdrawal request of $withdrawn_amount submitted successfully!");
}

}
