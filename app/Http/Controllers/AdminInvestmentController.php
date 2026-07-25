<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Investment;
use App\Models\Deposit;
use Illuminate\Http\Request;

class AdminInvestmentController extends Controller
{
    public function allInvestments()
    {
        // Fetch users with their investments and the latest deposit, paginated
        $users = User::with([
            'investments',
            'deposits' => function ($query) {
                $query->latest()->first();
            }
        ])->paginate(10); // Paginate with 10 users per page

        return view('all-investments', compact('users'));
    }
}