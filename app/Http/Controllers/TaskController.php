<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // Display tasks
    public function index(Request $request)
    {
        $query = Task::with('user');

        if ($request->name) {
            $query->whereHas('user', fn ($q) => $q->where('name', 'LIKE', "%{$request->name}%"));
        }

        if ($request->email) {
            $query->whereHas('user', fn ($q) => $q->where('email', 'LIKE', "%{$request->email}%"));
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->start_date) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }

        $tasks = $query->orderBy('id', 'desc')->paginate(5);

        if ($request->ajax()) {
            return view('laravel-examples.task-table', compact('tasks'))->render();
        }

        $users = User::select('id', 'name', 'email')->get();
        return view('laravel-examples.task-assign', compact('tasks', 'users'));
    }

    // Store new task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'task_title' => 'required|string|max:255',
            'description'=> 'required|string|max:255',
            'task_type'  => 'required|string',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'assigned_user' => 'required|exists:users,id',
            'status' => 'required',
        ]);

        $task = Task::create($validated);

        return response()->json([
            'success' => true,
            'task' => $task,
        ]);
    }

    // Get task (for edit modal)
    public function show(Task $task)
    {
        return response()->json($task);
    }

    // Update task
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'task_title' => 'required|string|max:255',
            'description'=> 'required|string|max:255',
            'task_type'  => 'required|string',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'assigned_user' => 'required|exists:users,id',
            'status' => 'required',
        ]);

        $task->update($validated);

        return response()->json(['success' => true, 'task' => $task]);
    }

    // get task according to user id


// Get tasks for the logged-in user

public function getMyTasks(Request $request)
{
    $userId = Auth::id();

    $tasks = Task::where('assigned_user', $userId)
                 ->orderBy('id', 'desc')
                 ->get();

    // Group tasks by status
    $grouped = [
        'Assigned' => $tasks->where('status', 'Pending')->values(),
        'In Progress' => $tasks->where('status', 'In Progress')->values(),
        'Done' => $tasks->where('status', 'Completed')->values(),
    ];

    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'tasks' => $grouped,
        ]);
    }

    return view('laravel-examples.my-task', compact('grouped'));
}


    // Delete task
    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json(['success' => true]);
    }


    public function updateStatus(Request $request, Task $task)
{
    $request->validate([
        'status' => 'required|in:Pending,In Progress,Completed'
    ]);

    $task->update(['status' => $request->status]);

    return response()->json(['success' => true]);
}


public function storeFeedback(Request $request, Task $task)
{
    $request->validate([
        'feedback' => 'required|string'
    ]);

    $task->feedback = $request->feedback;
    $task->save();

    return response()->json(['success' => true]);
}


public function dashboard()
{
    $totalUsers = User::count();
    $totalTasks = Task::count();

    $tasksByStatus = [
        'Pending' => Task::where('status', 'Pending')->count(),
        'In Progress' => Task::where('status', 'In Progress')->count(),
        'Completed' => Task::where('status', 'Completed')->count(),
    ];

    $assignedTasks = Task::whereNotNull('assigned_user')->count();
    $unassignedTasks = Task::whereNull('assigned_user')->count();


    $usersProgress = User::withCount([
        'tasks as pending_tasks_count' => fn ($query) => $query->where('status', 'Pending'),
        'tasks as in_progress_tasks_count' => fn ($query) => $query->where('status', 'In Progress'),
        'tasks as completed_tasks_count' => fn ($query) => $query->where('status', 'Completed'),
        'tasks as total_tasks_count'
    ])->get();

    return view('dashboard', compact(
        'totalUsers',
        'totalTasks',
        'tasksByStatus',
        'assignedTasks',
        'unassignedTasks',
        'usersProgress'
    ));
}

public function userDashboard() {
    $user = Auth::user();
    // Get tasks of logged-in user
    $tasks = Task::where('assigned_user', $user->id)->get();
    // Summary
    $totalTasks = $tasks->count(); $tasksByStatus = [ 'Pending' => $tasks->where('status', 'Pending')->count(), 'In Progress' => $tasks->where('status', 'In Progress')->count(), 'Completed' => $tasks->where('status', 'Completed')->count(), ];
    // Completed %
    $completedPercent = $totalTasks > 0 ? round(($tasksByStatus['Completed'] / $totalTasks) * 100) : 0;
    return view('user_dashboard', compact( 'user', 'tasks', 'totalTasks', 'tasksByStatus', 'completedPercent' )); }


}

