<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Task::with(['project', 'user'])
            ->status($request->status)
            ->priority($request->priority)
            ->project($request->project_id)
            ->assigned($request->assigned_to)
            ->deadlineBetween($request->deadline_from, $request->deadline_to);

        // Users only see their own tasks
        if ($user->role === 'user') {
            $query->where('assigned_to', $user->id);
        }

        $tasks    = $query->latest()->paginate(10)->withQueryString();
        $projects = Project::all();
        $users    = User::where('role', 'user')->get();

        return view('tasks.index', compact('tasks', 'projects', 'users'));
    }

    public function create()
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'manager']), 403, 'Only Managers can create tasks.');
        $projects = Project::where('status', 'active')->get();
        $users    = User::where('role', 'user')->get();
        return view('tasks.create', compact('projects', 'users'));
    }

    public function store(Request $request)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'manager']), 403);

        $validated = $request->validate([
            'project_id'  => 'required|exists:projects,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'priority'    => 'required|in:low,medium,high',
            'deadline'    => 'required|date',
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    public function edit(Task $task)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'manager']), 403);
        $projects = Project::all();
        $users    = User::where('role', 'user')->get();
        return view('tasks.edit', compact('task', 'projects', 'users'));
    }

    public function update(Request $request, Task $task)
    {
        $user = auth()->user();

        if ($user->role === 'user') {
            // Users may only update status of their own task
            abort_unless($task->assigned_to === $user->id, 403);

            $request->validate(['status' => 'required|in:pending,in_progress,completed']);
            $task->update(['status' => $request->status]);
        } else {
            // Managers / Admins can update everything
            $validated = $request->validate([
                'project_id'  => 'required|exists:projects,id',
                'title'       => 'required|string|max:255',
                'description' => 'nullable|string',
                'assigned_to' => 'required|exists:users,id',
                'priority'    => 'required|in:low,medium,high',
                'deadline'    => 'required|date',
                'status'      => 'required|in:pending,in_progress,completed',
            ]);
            $task->update($validated);
        }

        // Auto-complete project if all tasks done
        $project = $task->fresh()->project;
        if ($project->tasks()->where('status', '!=', 'completed')->count() === 0 && $project->tasks()->count() > 0) {
            $project->update(['status' => 'completed']);
        } else {
            // Revert to active if not all done
            if ($project->status === 'completed') {
                $project->update(['status' => 'active']);
            }
        }

        return back()->with('success', 'Task updated!');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $user = auth()->user();
        abort_unless($task->assigned_to === $user->id || in_array($user->role, ['admin','manager']), 403);

        $request->validate(['status' => 'required|in:pending,in_progress,completed']);
        $task->update(['status' => $request->status]);

        // Auto-complete project check
        $project = $task->fresh()->project;
        if ($project->tasks()->where('status', '!=', 'completed')->count() === 0 && $project->tasks()->count() > 0) {
            $project->update(['status' => 'completed']);
        } else {
            if ($project->status === 'completed') {
                $project->update(['status' => 'active']);
            }
        }

        return back()->with('success', 'Status updated!');
    }

    public function destroy(Task $task)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'manager']), 403);
        $task->delete();
        return back()->with('success', 'Task deleted.');
    }
}
