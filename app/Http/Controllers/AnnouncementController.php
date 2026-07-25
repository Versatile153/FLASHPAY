<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Announcement;
class AnnouncementController extends Controller
{
 
public function create()
{
    // Fetch all announcements from the database
    $announcements = Announcement::all();

    // Pass the announcements to the view
    return view('deposit.announcement', compact('announcements'));
}


public function store(Request $request)
{
    $validated = $request->validate([
        'announcement_title' => 'required|string|max:255',
        'announcement_type' => 'required|string|max:255',
        'details' => 'required|string',
        'contact_info' => 'nullable|string',
    ]);

    Announcement::create($validated);

    return redirect()->route('home')->with('success', 'Announcement posted successfully!');
}

}
