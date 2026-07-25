<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use App\Models\Product;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('q');
        $type = $request->get('type', 'all');
        
        $results = [];
        
        if ($query) {
            switch ($type) {
                case 'users':
                    $results = User::where('name', 'LIKE', "%{$query}%")
                        ->orWhere('email', 'LIKE', "%{$query}%")
                        ->limit(20)
                        ->get();
                    break;
                case 'projects':
                    $results = Project::where('name', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%")
                        ->limit(20)
                        ->get();
                    break;
                default:
                    $results = [
                        'users' => User::where('name', 'LIKE', "%{$query}%")->limit(10)->get(),
                        'projects' => Project::where('name', 'LIKE', "%{$query}%")->limit(10)->get(),
                        'products' => Product::where('name', 'LIKE', "%{$query}%")->limit(10)->get(),
                    ];
            }
        }
        
        return view('search.results', compact('query', 'type', 'results'));
    }

    public function results(Request $request)
    {
        return $this->index($request);
    }

    public function ajax(Request $request)
    {
        $query = $request->get('q');
        $results = [];
        
        if ($query && strlen($query) > 2) {
            $users = User::where('name', 'LIKE', "%{$query}%")->limit(5)->get();
            $projects = Project::where('name', 'LIKE', "%{$query}%")->limit(5)->get();
            
            foreach ($users as $user) {
                $results[] = [
                    'type' => 'user',
                    'id' => $user->id,
                    'title' => $user->name,
                    'subtitle' => $user->email,
                    'url' => route('profile', $user->id),
                ];
            }
            
            foreach ($projects as $project) {
                $results[] = [
                    'type' => 'project',
                    'id' => $project->id,
                    'title' => $project->name,
                    'subtitle' => $project->status ?? 'Project',
                    'url' => route('projects.show', $project->id),
                ];
            }
        }
        
        return response()->json(['results' => $results]);
    }
}