<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Task;
use App\Models\TaskRequest;
use App\Models\Meeting;
use App\Models\EmailLog;
use App\Models\Notification;
use App\Models\UserActivityLog;
use App\Models\TaskFeedback;
use App\Models\ClarificationRequest;
use App\Models\Project;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        return view('admin.dashboard');
    }

    public function getStats()
    {
        try {
            $totalStaff = User::where('role', 'staff')->count();
            $totalTasks = Task::count();
            $pendingRequests = TaskRequest::where('status', 'pending')->count();
            $completedTasks = Task::where('status', 'completed')->count();
            
            $weeklyData = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $count = Task::where('status', 'completed')
                    ->whereDate('completed_at', $date->toDateString())
                    ->count();
                $weeklyData[] = $count;
            }
            
            return response()->json([
                'total_staff' => $totalStaff,
                'total_tasks' => $totalTasks,
                'pending_requests' => $pendingRequests,
                'completed_tasks' => $completedTasks,
                'weekly_data' => $weeklyData,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'total_staff' => 0,
                'total_tasks' => 0,
                'pending_requests' => 0,
                'completed_tasks' => 0,
                'weekly_data' => [0,0,0,0,0,0,0],
            ]);
        }
    }

    public function getStaff(Request $request)
    {
        try {
            $query = User::where('role', 'staff')->orWhere('role', 'manager')->orWhere('role', 'admin');
            
            if ($request->has('search') && !empty($request->search)) {
                $query->where(function($q) use ($request) {
                    $q->where('first_name', 'like', '%' . $request->search . '%')
                      ->orWhere('last_name', 'like', '%' . $request->search . '%')
                      ->orWhere('email', 'like', '%' . $request->search . '%')
                      ->orWhere('department', 'like', '%' . $request->search . '%');
                });
            }
            
            $staff = $query->select('id', 'first_name', 'last_name', 'email', 'phone', 'position', 'department', 'role', 'is_active')
                ->orderBy('first_name')
                ->get()
                ->map(function($user) {
                    $tasksCount = Task::where('assigned_to', $user->id)->count();
                    $completedCount = Task::where('assigned_to', $user->id)->where('status', 'completed')->count();
                    
                    return [
                        'id' => $user->id,
                        'name' => $user->full_name,
                        'email' => $user->email,
                        'phone' => $user->phone ?? 'N/A',
                        'position' => $user->position,
                        'department' => $user->department,
                        'role' => $user->role,
                        'is_active' => $user->is_active,
                        'tasks_count' => $tasksCount,
                        'completed_count' => $completedCount,
                    ];
                });
            
            return response()->json($staff);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }

    public function toggleAdminRole($id, Request $request)
    {
        try {
            $user = User::findOrFail($id);
            
            if ($user->id === Auth::id()) {
                return response()->json(['success' => false, 'message' => 'You cannot change your own role'], 400);
            }
            
            $newRole = $user->role === 'admin' ? 'staff' : 'admin';
            $user->role = $newRole;
            $user->save();
            
            UserActivityLog::create([
                'user_id' => Auth::id(),
                'action' => $newRole === 'admin' ? 'user_promoted_to_admin' : 'admin_demoted_to_staff',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'metadata' => ['user_id' => $user->id, 'user_name' => $user->full_name],
            ]);
            
            return response()->json(['success' => true, 'new_role' => $newRole]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getStaffTasks($id)
    {
        try {
            $staff = User::findOrFail($id);
            $tasks = Task::where('assigned_to', $id)
                ->orWhere('assignee', $staff->full_name)
                ->orderBy('created_at', 'desc')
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
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }

    public function assignTask(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);
        
        try {
            $staff = User::findOrFail($request->user_id);
            
            $task = Task::create([
                'title' => $request->title,
                'description' => $request->description,
                'priority' => $request->priority,
                'status' => 'pending',
                'assignee' => $staff->full_name,
                'assigned_to' => $staff->id,
                'created_by' => Auth::id(),
                'due_date' => $request->due_date,
            ]);
            
            UserActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'task_assigned',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'metadata' => ['task_id' => $task->id, 'assigned_to' => $staff->full_name, 'task_title' => $task->title],
            ]);
            
            $this->sendTaskAssignedEmail($staff, $task);
            
            Notification::create([
                'user_id' => $staff->id,
                'type' => 'task_assigned',
                'title' => 'New Task Assigned',
                'message' => "You have been assigned a new task: {$task->title}",
                'data' => json_encode(['task_id' => $task->id, 'task_title' => $task->title]),
                'is_read' => false,
            ]);
            
            return response()->json(['success' => true, 'task' => $task]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    public function sendTaskReminder($id, Request $request)
    {
        try {
            $task = Task::findOrFail($id);
            $staff = User::where('id', $task->assigned_to)->orWhere('full_name', $task->assignee)->first();
            
            if (!$staff) {
                return response()->json(['success' => false, 'message' => 'Staff not found'], 404);
            }
            
            $this->sendTaskReminderEmail($staff, $task);
            
            Notification::create([
                'user_id' => $staff->id,
                'type' => 'task_reminder',
                'title' => 'Task Reminder',
                'message' => "Reminder: Task '{$task->title}' is due soon.",
                'data' => json_encode(['task_id' => $task->id]),
                'is_read' => false,
            ]);
            
            return response()->json(['success' => true, 'message' => 'Reminder sent']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    public function sendBulkReminders(Request $request)
    {
        try {
            $overdueTasks = Task::where('due_date', '<', Carbon::now())
                ->where('status', '!=', 'completed')
                ->get();
            
            $sentCount = 0;
            foreach ($overdueTasks as $task) {
                $staff = User::where('id', $task->assigned_to)->orWhere('full_name', $task->assignee)->first();
                if ($staff) {
                    $this->sendTaskReminderEmail($staff, $task);
                    $sentCount++;
                }
            }
            
            return response()->json(['success' => true, 'sent_count' => $sentCount]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    private function sendTaskAssignedEmail($staff, $task)
    {
        try {
            $dueDate = $task->due_date ? $task->due_date : 'Not set';
            $description = $task->description ? $task->description : 'No description';
            
            Mail::send([], [], function ($message) use ($staff, $task, $dueDate, $description) {
                $message->to($staff->email)
                    ->subject('New Task Assigned: ' . $task->title)
                    ->setBody("Hello {$staff->first_name},\n\nYou have been assigned a new task:\n\nTitle: {$task->title}\nDescription: {$description}\nPriority: {$task->priority}\nDue Date: {$dueDate}\n\nPlease login to your dashboard to view and manage this task.\n\nBest regards,\nCodeBridge Team", 'text/plain');
            });
        } catch (\Exception $e) {
            Log::error('Failed to send email: ' . $e->getMessage());
        }
    }
    
    private function sendTaskReminderEmail($staff, $task)
    {
        try {
            $dueDate = $task->due_date ? $task->due_date : 'Not set';
            $status = $task->status;
            
            Mail::send([], [], function ($message) use ($staff, $task, $dueDate, $status) {
                $message->to($staff->email)
                    ->subject('Task Reminder: ' . $task->title)
                    ->setBody("Hello {$staff->first_name},\n\nThis is a reminder for your task:\n\nTitle: {$task->title}\nStatus: {$status}\nDue Date: {$dueDate}\n\nPlease update the status of this task in your dashboard.\n\nBest regards,\nCodeBridge Team", 'text/plain');
            });
        } catch (\Exception $e) {
            Log::error('Failed to send reminder email: ' . $e->getMessage());
        }
    }
    
    private function sendEmailToStaff($staff, $subject, $messageBody)
    {
        try {
            Mail::send([], [], function ($message) use ($staff, $subject, $messageBody) {
                $message->to($staff->email)
                    ->subject($subject)
                    ->setBody($messageBody, 'text/plain');
            });
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send email: ' . $e->getMessage());
            return false;
        }
    }

    public function getTaskRequests(Request $request)
    {
        try {
            $query = TaskRequest::with('user')
                ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
                ->orderBy('created_at', 'desc');
            
            $requests = $query->get()->map(function($req) {
                return [
                    'id' => $req->id,
                    'staff_id' => $req->user_id,
                    'staff_name' => $req->user->full_name ?? 'Unknown',
                    'department' => $req->user->department ?? 'General',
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
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }

    public function approveRequest($id, Request $request)
    {
        try {
            $taskRequest = TaskRequest::findOrFail($id);
            
            if ($taskRequest->status !== 'pending') {
                return response()->json(['success' => false, 'message' => 'This request has already been processed'], 400);
            }
            
            $task = Task::create([
                'title' => $taskRequest->title,
                'description' => $taskRequest->description,
                'priority' => $taskRequest->priority,
                'status' => 'pending',
                'assignee' => $taskRequest->user->full_name,
                'assigned_to' => $taskRequest->user_id,
                'created_by' => Auth::id(),
                'due_date' => $taskRequest->due_date,
            ]);
            
            $taskRequest->status = 'approved';
            $taskRequest->admin_feedback = $request->input('feedback');
            $taskRequest->save();
            
            $this->sendTaskAssignedEmail($taskRequest->user, $task);
            
            Notification::create([
                'user_id' => $taskRequest->user_id,
                'type' => 'task_approved',
                'title' => 'Task Request Approved',
                'message' => "Your task request '{$taskRequest->title}' has been approved and assigned to you.",
                'data' => json_encode(['task_id' => $task->id]),
                'is_read' => false,
            ]);
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function rejectRequest($id, Request $request)
    {
        try {
            $taskRequest = TaskRequest::findOrFail($id);
            
            if ($taskRequest->status !== 'pending') {
                return response()->json(['success' => false, 'message' => 'This request has already been processed'], 400);
            }
            
            $taskRequest->status = 'rejected';
            $taskRequest->admin_feedback = $request->input('feedback');
            $taskRequest->save();
            
            $feedback = $request->input('feedback') ?? 'Not provided';
            $this->sendEmailToStaff($taskRequest->user, 'Task Request Rejected', "Hello,\n\nYour task request '{$taskRequest->title}' has been rejected.\n\nFeedback: {$feedback}");
            
            Notification::create([
                'user_id' => $taskRequest->user_id,
                'type' => 'task_rejected',
                'title' => 'Task Request Rejected',
                'message' => "Your task request '{$taskRequest->title}' has been rejected.",
                'data' => json_encode(['request_id' => $taskRequest->id]),
                'is_read' => false,
            ]);
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function sendEmail(Request $request)
    {
        $request->validate([
            'to' => 'required|array',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);
        
        try {
            $recipients = User::whereIn('id', $request->to)->get();
            $sentCount = 0;
            
            foreach ($recipients as $recipient) {
                if ($this->sendEmailToStaff($recipient, $request->subject, $request->message)) {
                    EmailLog::create([
                        'user_id' => $recipient->id,
                        'sent_by' => Auth::id(),
                        'subject' => $request->subject,
                        'message' => $request->message,
                        'status' => 'sent',
                        'sent_at' => now(),
                    ]);
                    $sentCount++;
                }
            }
            
            return response()->json(['success' => true, 'message' => "Email sent to {$sentCount} recipient(s)"]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function sendBroadcast(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'department' => 'nullable|string',
        ]);
        
        try {
            $query = User::where('role', 'staff');
            if ($request->department && $request->department !== 'all' && $request->department !== '') {
                $query->where('department', $request->department);
            }
            $recipients = $query->get();
            
            foreach ($recipients as $recipient) {
                $this->sendEmailToStaff($recipient, $request->subject, $request->message);
                
                EmailLog::create([
                    'user_id' => $recipient->id,
                    'sent_by' => Auth::id(),
                    'subject' => $request->subject,
                    'message' => $request->message,
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
                
                Notification::create([
                    'user_id' => $recipient->id,
                    'type' => 'broadcast',
                    'title' => $request->subject,
                    'message' => $request->message,
                    'is_read' => false,
                ]);
            }
            
            return response()->json(['success' => true, 'message' => 'Broadcast sent to ' . count($recipients) . ' staff members']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getTaskFeedback(Request $request)
    {
        try {
            $query = TaskFeedback::with(['user', 'task'])
                ->orderBy('created_at', 'desc');
            
            $feedback = $query->paginate(20)->through(function($feedback) {
                return [
                    'id' => $feedback->id,
                    'staff_name' => $feedback->user->full_name ?? 'Unknown',
                    'task_title' => $feedback->task->title ?? 'Unknown',
                    'old_status' => $feedback->old_status,
                    'new_status' => $feedback->new_status,
                    'comments' => $feedback->comments,
                    'created_at' => $feedback->created_at,
                ];
            });
            
            return response()->json($feedback);
        } catch (\Exception $e) {
            return response()->json(['data' => []]);
        }
    }

    public function getClarificationRequests(Request $request)
    {
        try {
            $query = ClarificationRequest::with(['user', 'task'])
                ->where('status', 'pending')
                ->orderBy('created_at', 'desc');
            
            $requests = $query->paginate(20)->through(function($request) {
                return [
                    'id' => $request->id,
                    'staff_name' => $request->user->full_name ?? 'Unknown',
                    'task_title' => $request->task->title ?? 'Unknown',
                    'question' => $request->question,
                    'created_at' => $request->created_at,
                ];
            });
            
            return response()->json($requests);
        } catch (\Exception $e) {
            return response()->json(['data' => []]);
        }
    }

    public function answerClarification($id, Request $request)
    {
        $request->validate([
            'answer' => 'required|string|min:3',
        ]);
        
        try {
            $clarification = ClarificationRequest::findOrFail($id);
            $clarification->answer = $request->answer;
            $clarification->status = 'answered';
            $clarification->save();
            
            $this->sendEmailToStaff($clarification->user, 'Clarification Answered', "Hello,\n\nYour question about task '{$clarification->task->title}' has been answered.\n\nAnswer: {$request->answer}\n\nPlease login to your dashboard for more details.");
            
            Notification::create([
                'user_id' => $clarification->user_id,
                'type' => 'clarification_answered',
                'title' => 'Clarification Answered',
                'message' => 'Your question about task "' . $clarification->task->title . '" has been answered.',
                'data' => json_encode(['clarification_id' => $clarification->id]),
                'is_read' => false,
            ]);
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getProjectsByDepartment(Request $request)
    {
        try {
            $projects = Project::orderBy('created_at', 'desc')->get()->map(function($project) {
                return [
                    'id' => $project->id,
                    'name' => $project->name,
                    'code' => $project->code,
                    'description' => $project->description,
                    'department' => $project->department,
                    'status' => $project->status,
                    'progress' => $project->progress,
                    'start_date' => $project->start_date,
                    'end_date' => $project->end_date,
                ];
            });
            
            return response()->json($projects);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }

    public function createProject(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:projects',
            'description' => 'nullable|string',
            'department' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);
        
        try {
            $project = Project::create($request->all());
            return response()->json(['success' => true, 'project' => $project]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    public function getProjectStaff($id)
    {
        try {
            $project = Project::findOrFail($id);
            $staff = $project->assignedUsers()->get(['users.id', 'users.first_name', 'users.last_name', 'users.department', 'users.position']);
            return response()->json($staff);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }
    
    public function assignStaffToProject(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'staff_ids' => 'required|array',
            'staff_ids.*' => 'exists:users,id'
        ]);
        
        try {
            $project = Project::findOrFail($request->project_id);
            $project->assignedUsers()->syncWithoutDetaching($request->staff_ids);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getMeetings(Request $request)
    {
        try {
            $meetings = Meeting::with('scheduler')->orderBy('date_time', 'asc')->get();
            return response()->json($meetings);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }

    public function scheduleMeeting(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date_time' => 'required|date',
            'duration' => 'required|integer',
            'attendees' => 'nullable|array',
            'location' => 'nullable|string',
        ]);
        
        try {
            $meeting = Meeting::create([
                'title' => $request->title,
                'scheduled_by' => Auth::id(),
                'date_time' => Carbon::parse($request->date_time),
                'duration' => $request->duration,
                'location' => $request->location,
                'attendees' => json_encode($request->attendees ?? []),
                'status' => 'scheduled',
            ]);
            
            if ($request->attendees) {
                foreach ($request->attendees as $attendeeId) {
                    $staff = User::find($attendeeId);
                    if ($staff) {
                        $dateTime = Carbon::parse($request->date_time)->format('M d, Y h:i A');
                        $location = $request->location ?? 'TBD';
                        $this->sendEmailToStaff($staff, 'Meeting Scheduled: ' . $request->title, "Hello,\n\nYou have been invited to a meeting:\n\nTitle: {$request->title}\nDate: {$dateTime}\nLocation: {$location}\n\nPlease join on time.");
                    }
                }
            }
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    public function getAllTasks(Request $request)
    {
        try {
            $tasks = Task::orderBy('created_at', 'desc')->get()->map(function($task) {
                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'description' => $task->description,
                    'priority' => $task->priority,
                    'status' => $task->status,
                    'assignee' => $task->assignee,
                    'due_date' => $task->due_date ? Carbon::parse($task->due_date)->format('Y-m-d') : null,
                    'created_at' => $task->created_at,
                ];
            });
            return response()->json($tasks);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }
}