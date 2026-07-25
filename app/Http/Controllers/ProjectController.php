<?php
// app/Http/Controllers/ProjectController.php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Project::where('user_id', $user->id);
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }
        
        $projects = $query->latest()->paginate(10);
        
        $stats = [
            'total' => Project::where('user_id', $user->id)->count(),
            'active' => Project::where('user_id', $user->id)->active()->count(),
            'completed' => Project::where('user_id', $user->id)->where('status', 'completed')->count(),
            'on_hold' => Project::where('user_id', $user->id)->where('status', 'on_hold')->count(),
            'total_budget' => Project::where('user_id', $user->id)->sum('budget'),
            'total_spent' => Project::where('user_id', $user->id)->sum('spent'),
        ];
        
        return view('projects.index', compact('projects', 'stats'));
    }

    public function create()
    {
        // Get users safely - check if columns exist
        $users = collect();
        
        try {
            // Check if the users table exists and has the required columns
            if (Schema::hasTable('users')) {
                // Get columns from the users table
                $columns = Schema::getColumnListing('users');
                
                // Build the select based on available columns
                $select = ['id'];
                
                if (in_array('name', $columns)) {
                    $select[] = 'name';
                }
                if (in_array('email', $columns)) {
                    $select[] = 'email';
                }
                if (in_array('first_name', $columns)) {
                    $select[] = 'first_name';
                }
                if (in_array('last_name', $columns)) {
                    $select[] = 'last_name';
                }
                
                $users = User::where('id', '!=', Auth::id())->select($select)->get();
            }
        } catch (\Exception $e) {
            // If there's an error, just use an empty collection
            $users = collect();
        }
        
        return view('projects.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'budget' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:planning,ongoing,completed,on_hold,cancelled',
            'start_date' => 'nullable|date',
            'deadline' => 'nullable|date|after_or_equal:start_date',
            'supplier_id' => 'nullable|exists:users,id',
            'contractor_id' => 'nullable|exists:users,id',
        ]);

        $validated['user_id'] = Auth::id();
        
        // Generate a project code
        $validated['code'] = $this->generateProjectCode();
        
        $project = Project::create($validated);
        
        return redirect()->route('projects.show', $project)
            ->with('success', 'Project created successfully!');
    }

    public function show(Project $project)
    {
        Gate::authorize('view', $project);
        
        $project->load(['quotes' => function ($query) {
            $query->latest()->limit(10);
        }, 'tasks' => function ($query) {
            $query->where('status', '!=', 'completed')->limit(5);
        }]);
        
        $recentActivity = [];
        if (method_exists($project, 'timeline')) {
            $recentActivity = $project->timeline()->with('user')->latest()->limit(10)->get();
        }
        
        return view('projects.show', compact('project', 'recentActivity'));
    }

    public function edit(Project $project)
    {
        Gate::authorize('update', $project);
        
        // Get users safely
        $users = collect();
        
        try {
            if (Schema::hasTable('users')) {
                $columns = Schema::getColumnListing('users');
                $select = ['id'];
                
                if (in_array('name', $columns)) {
                    $select[] = 'name';
                }
                if (in_array('email', $columns)) {
                    $select[] = 'email';
                }
                if (in_array('first_name', $columns)) {
                    $select[] = 'first_name';
                }
                if (in_array('last_name', $columns)) {
                    $select[] = 'last_name';
                }
                
                $users = User::where('id', '!=', Auth::id())->select($select)->get();
            }
        } catch (\Exception $e) {
            $users = collect();
        }
        
        return view('projects.edit', compact('project', 'users'));
    }

    public function update(Request $request, Project $project)
    {
        Gate::authorize('update', $project);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'budget' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:planning,ongoing,completed,on_hold,cancelled',
            'start_date' => 'nullable|date',
            'deadline' => 'nullable|date|after_or_equal:start_date',
            'supplier_id' => 'nullable|exists:users,id',
            'contractor_id' => 'nullable|exists:users,id',
        ]);

        $oldStatus = $project->status;
        $project->update($validated);
        
        return redirect()->route('projects.show', $project)
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        Gate::authorize('delete', $project);
        $project->delete();
        
        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    public function statusUpdate(Request $request, Project $project)
    {
        Gate::authorize('update', $project);
        
        $request->validate([
            'status' => 'required|in:planning,ongoing,completed,on_hold,cancelled',
        ]);
        
        $oldStatus = $project->status;
        $project->update(['status' => $request->status]);
        
        return redirect()->route('projects.show', $project)
            ->with('success', 'Project status updated successfully.');
    }

    public function getMetrics(Project $project)
    {
        Gate::authorize('view', $project);
        
        return response()->json([
            'progress' => $project->progress ?? 0,
            'budget_used' => $project->budget > 0 ? round(($project->spent / $project->budget) * 100, 2) : 0,
            'budget_remaining' => max(0, ($project->budget ?? 0) - ($project->spent ?? 0)),
            'total_tasks' => $project->tasks()->count(),
            'completed_tasks' => $project->tasks()->where('status', 'completed')->count(),
            'total_quotes' => $project->quotes()->count(),
            'accepted_quotes' => $project->quotes()->where('status', 'accepted')->count(),
            'is_overdue' => $project->deadline && $project->deadline->isPast() && $project->status !== 'completed',
            'is_over_budget' => $project->spent > $project->budget,
        ]);
    }

    private function generateProjectCode(): string
    {
        $prefix = 'PRJ';
        $year = now()->format('Y');
        $lastProject = Project::whereYear('created_at', now()->year)
            ->orderBy('id', 'desc')
            ->first();

        $number = $lastProject ? intval(substr($lastProject->code, -4)) + 1 : 1;
        return $prefix . $year . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}