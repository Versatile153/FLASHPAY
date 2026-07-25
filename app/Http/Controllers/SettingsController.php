<?php
// app/Http/Controllers/SettingsController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('settings.index', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:255',
            'profession' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'profile_visibility' => 'nullable|string|in:public,private,connections',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::min(8), 'confirmed'],
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    public function updateNotifications(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'push_notifications' => 'nullable|boolean',
            'email_notifications' => 'nullable|boolean',
            'whatsapp_notifications' => 'nullable|boolean',
            'project_update_frequency' => 'nullable|string|in:instant,daily,weekly',
            'promotions' => 'nullable|boolean',
            'newsletters' => 'nullable|boolean',
            'price_alerts' => 'nullable|boolean',
            'weekly_reports' => 'nullable|boolean',
        ]);

        $user->update($validated);

        return back()->with('success', 'Notification preferences updated.');
    }

    public function updatePrivacy(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'profile_visibility' => 'nullable|string|in:public,private,connections',
            'allow_recommendations' => 'nullable|boolean',
            'allow_analytics' => 'nullable|boolean',
            'personalized' => 'nullable|boolean',
            'search_visibility' => 'nullable|string|in:visible,hidden',
        ]);

        $user->update($validated);

        return back()->with('success', 'Privacy settings updated.');
    }
}