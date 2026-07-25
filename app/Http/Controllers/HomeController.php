<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\Project;
use App\Models\UserActivityLog;
use App\Models\TaskRequest;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('home');
    }

    // Get dashboard statistics
   public function getStats()
{
    $user = Auth::user();
    
    $totalTasks = Task::where('assignee', $user->full_name)->count();
    $pending = Task::where('assignee', $user->full_name)->where('status', 'pending')->count();
    $inProgress = Task::where('assignee', $user->full_name)->where('status', 'in_progress')->count();
    $completed = Task::where('assignee', $user->full_name)->where('status', 'completed')->count();
    $pendingRequests = TaskRequest::where('user_id', $user->id)->where('status', 'pending')->count();
    
    $completionRate = $totalTasks > 0 ? round(($completed / $totalTasks) * 100) : 0;
    
    // Weekly progress data
    $weeklyData = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::now()->subDays($i);
        $count = Task::where('assignee', $user->full_name)
            ->where('status', 'completed')
            ->whereDate('completed_at', $date->toDateString())
            ->count();
        $weeklyData[] = $count;
    }
    
    return response()->json([
        'total_tasks' => $totalTasks,
        'pending' => $pending,
        'in_progress' => $inProgress,
        'completed' => $completed,
        'completion_rate' => $completionRate,
        'weekly_data' => $weeklyData,
        'pending_requests' => $pendingRequests,
    ]);
}
    
    // Get recent tasks for dashboard
    public function getRecentTasks()
    {
        $user = Auth::user();
        $tasks = Task::where('assignee', $user->full_name)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($task) {
                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'description' => $task->description,
                    'priority' => $task->priority,
                    'status' => $task->status,
                    'due_date' => $task->due_date ? Carbon::parse($task->due_date)->format('Y-m-d') : null,
                ];
            });
        
        return response()->json($tasks);
    }
    
    // Get all tasks for the logged-in user (with search)
    public function getTasks(Request $request)
    {
        $user = Auth::user();
        $query = Task::where('assignee', $user->full_name);
        
        if ($request->has('search') && !empty($request->search)) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        
        $tasks = $query->orderBy('created_at', 'desc')
            ->get()
            ->map(function($task) {
                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'description' => $task->description,
                    'priority' => $task->priority,
                    'status' => $task->status,
                    'due_date' => $task->due_date ? Carbon::parse($task->due_date)->format('Y-m-d') : null,
                    'created_at' => $task->created_at,
                ];
            });
        
        return response()->json($tasks);
    }
    
    public function toggleTask($id, Request $request)
{
    $user = Auth::user();
    $task = Task::where('id', $id)->where('assignee', $user->full_name)->firstOrFail();
    
    $newStatus = $request->completed ? 'completed' : 'pending';
    $task->status = $newStatus;
    
    if ($request->completed) {
        $task->completed_at = now();
    } else {
        $task->completed_at = null;
    }
    
    $task->save();
    
    UserActivityLog::create([
        'user_id' => $user->id,
        'action' => $request->completed ? 'task_completed' : 'task_reopened',
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent(),
        'metadata' => ['task_id' => $task->id, 'task_title' => $task->title],
    ]);
    
    return response()->json(['success' => true]);
}
    
    // Get projects
    public function getProjects()
    {
        $user = Auth::user();
        $projects = Project::where('user_id', $user->id)
            ->get()
            ->map(function($project) {
                return [
                    'id' => $project->id,
                    'name' => $project->name,
                    'description' => $project->description,
                    'progress' => $project->progress,
                    'start_date' => $project->start_date ? Carbon::parse($project->start_date)->format('Y-m-d') : null,
                    'end_date' => $project->end_date ? Carbon::parse($project->end_date)->format('Y-m-d') : null,
                    'status' => $project->status,
                ];
            });
        
        return response()->json($projects);
    }
    
    // Get calendar data
    public function getCalendar(Request $request)
    {
        $user = Auth::user();
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);
        
        $firstDay = Carbon::create($year, $month, 1);
        $lastDay = Carbon::create($year, $month, 1)->endOfMonth();
        
        $tasks = Task::where('assignee', $user->full_name)
            ->whereBetween('due_date', [$firstDay->toDateString(), $lastDay->toDateString()])
            ->get(['title', 'due_date', 'status']);
        
        return response()->json([
            'starting_day' => $firstDay->dayOfWeek,
            'days_in_month' => $lastDay->day,
            'tasks' => $tasks,
        ]);
    }
    
    // ========== TASK REQUESTS METHODS ==========
    
    public function getTaskRequests(Request $request)
    {
        $user = Auth::user();
        $query = TaskRequest::where('user_id', $user->id);
        
        if ($request->has('search') && !empty($request->search)) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        
        $requests = $query->orderBy('created_at', 'desc')->get()
            ->map(function($req) {
                return [
                    'id' => $req->id,
                    'title' => $req->title,
                    'description' => $req->description,
                    'priority' => $req->priority,
                    'due_date' => $req->due_date ? Carbon::parse($req->due_date)->format('Y-m-d') : null,
                    'reason' => $req->reason,
                    'status' => $req->status,
                    'admin_feedback' => $req->admin_feedback,
                    'created_at' => $req->created_at,
                ];
            });
        
        return response()->json($requests);
    }
    
    public function requestTask(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
            'reason' => 'nullable|string',
        ]);
        
        $user = Auth::user();
        
        $taskRequest = TaskRequest::create([
            'user_id' => $user->id,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'due_date' => $request->due_date,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);
        
        UserActivityLog::create([
            'user_id' => $user->id,
            'action' => 'task_requested',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => ['request_id' => $taskRequest->id, 'title' => $taskRequest->title],
        ]);
        
        return response()->json(['success' => true, 'request' => $taskRequest]);
    }
    
    // ========== TASK FEEDBACK & STATUS UPDATE ==========
    
    public function requestTaskClarification(Request $request)
    {
        try {
            $request->validate([
                'task_id' => 'required|exists:tasks,id',
                'question' => 'required|string|min:3',
            ]);
            
            $task = Task::findOrFail($request->task_id);
            
            // Log the clarification request
            UserActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'clarification_requested',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'metadata' => [
                    'task_id' => $task->id,
                    'task_title' => $task->title,
                    'question' => $request->question
                ],
            ]);
            
            return response()->json(['success' => true, 'message' => 'Clarification request sent to admin']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
   public function submitTaskFeedback(Request $request)
{
    try {
        $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'status' => 'required|in:pending,in-progress,completed',
            'comments' => 'nullable|string',
        ]);
        
        $task = Task::findOrFail($request->task_id);
        
        // Check if the logged-in user is assigned to this task
        if ($task->assignee !== Auth::user()->full_name) {
            return response()->json(['success' => false, 'message' => 'You are not assigned to this task'], 403);
        }
        
        $oldStatus = $task->status;
        // Convert hyphen to underscore for database compatibility
        $newStatus = str_replace('-', '_', $request->status);
        
        // Update the task
        $task->status = $newStatus;
        
        if ($newStatus === 'completed') {
            $task->completed_at = now();
        } else {
            $task->completed_at = null;
        }
        
        $task->save();
        
        // Log activity
        UserActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'task_status_updated',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => [
                'task_id' => $task->id,
                'task_title' => $task->title,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'comments' => $request->comments
            ],
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Task status updated successfully',
            'task' => [
                'id' => $task->id,
                'status' => $task->status,
                'completed_at' => $task->completed_at
            ]
        ]);
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['success' => false, 'message' => 'Validation failed'], 422);
    } catch (\Exception $e) {
        \Log::error('Task feedback error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Failed to update task status: ' . $e->getMessage()], 500);
    }
}
    // ========== ACTIVITY LOG METHODS ==========
    
    public function getActivityLogPaginated(Request $request)
    {
        $user = Auth::user();
        $query = UserActivityLog::where('user_id', $user->id);
        
        if ($request->has('date') && $request->date) {
            $query->whereDate('created_at', $request->date);
        }
        
        $activities = $query->orderBy('created_at', 'desc')->paginate(15);
        
        $activities->getCollection()->transform(function($activity) {
            return [
                'id' => $activity->id,
                'action' => $activity->action,
                'metadata' => $activity->metadata,
                'created_at' => $activity->created_at,
            ];
        });
        
        return response()->json($activities);
    }
    
    public function clearActivityByDate(Request $request)
    {
        $request->validate(['date' => 'required|date']);
        
        $deleted = UserActivityLog::where('user_id', Auth::id())
            ->whereDate('created_at', $request->date)
            ->delete();
        
        return response()->json(['success' => true, 'deleted_count' => $deleted]);
    }
    
    public function getActivityLog()
    {
        $user = Auth::user();
        $activities = UserActivityLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->map(function($activity) {
                return [
                    'id' => $activity->id,
                    'action' => $activity->action,
                    'metadata' => $activity->metadata,
                    'created_at' => $activity->created_at,
                ];
            });
        
        return response()->json($activities);
    }
}