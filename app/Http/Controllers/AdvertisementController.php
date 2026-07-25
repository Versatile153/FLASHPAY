<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;

class AdvertisementController extends Controller
{
    /**
     * Show the form to create an advertisement.
     *
     * @return \Illuminate\View\View
     */
    public function updates()
    {
        return view('deposit.updates');
    }

    /**
     * Store the advertisement in the database.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validate the form input
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'ad_type' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'phone_contact' => 'required|string|max:255',
        ]);

        // Create a new advertisement record in the database
        Advertisement::create($validated);

        // Redirect with a success message
        return redirect()->back()->with('success', 'Advertisement created successfully!');
    }
}
