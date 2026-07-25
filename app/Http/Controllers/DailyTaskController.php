<?php

namespace App\Http\Controllers;

use App\Models\DailyTaskSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DailyTaskController extends Controller
{
    // Display the daily task page
    public function task()
    {
        return view('deposit.task');
    }

   public function agents()
    {
        return view('deposit.agent');
    }
    // Handle the task submission (screenshot upload)
    public function submit(Request $request)
    {
        // Validate the incoming screenshot file
        $request->validate([
            'screenshot' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Store the screenshot in the 'screenshots' directory
        $path = $request->file('screenshot')->store('screenshots', 'public');

        // Create a new daily task submission
        DailyTaskSubmission::create([
            'user_id' => Auth::id(), // Get the currently authenticated user ID
            'screenshot_path' => $path,
            'status' => 'pending', // Set initial status as pending
        ]);

        // Redirect with a success message
        return redirect()->route('home')->with('success', 'Your task submission has been received! We will review it shortly.');
    }
}
