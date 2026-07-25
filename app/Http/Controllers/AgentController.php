<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    // Display the agent registration form
    public function showAgentForm()
    {
        return view('agents.register');
    }

    // Handle the form submission for agent registration
    public function registerAgent(Request $request)
    {
        // Validate the request data
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:agents,email',
            'phone_number' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'additional_information' => 'nullable|string',
        ]);

        // Create a new agent record
        Agent::create([
            'user_id' => auth()->id(),  // Optional: if agent is tied to a user
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'additional_information' => $request->additional_information,
            'status' => 'pending',  // Initial status is 'pending'
        ]);

        // Redirect back with a success message
        return redirect()->route('home')->with('success', 'Your request has been submitted! We will get back to you soon.');
    }

    // Display all agents (for admin purposes)
    public function listAgents()
    {
        $agents = Agent::all();
        return view('agents.list', compact('agents'));
    }

    // Approve or reject an agent
    public function updateAgentStatus($id, $status)
    {
        $agent = Agent::findOrFail($id);
        $agent->status = $status;
        $agent->save();

        return redirect()->route('agent.list')->with('success', 'Agent status updated!');
    }
}
