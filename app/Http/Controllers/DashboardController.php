<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $data = [];

        if ($user->role === 'admin') {
            $data['totalProjects']    = Project::count();
            $data['totalTasks']       = Task::count();
            $data['overdueTasks']     = Task::where('deadline', '<', now()->toDateString())
                                            ->where('status', '!=', 'completed')
                                            ->count();
            $totalTasks               = $data['totalTasks'];
            $completedTasks           = Task::where('status', 'completed')->count();
            $data['completedPercent'] = $totalTasks > 0
                                        ? round(($completedTasks / $totalTasks) * 100)
                                        : 0;

        } elseif ($user->role === 'manager') {
            // Tasks created (tasks in projects — managers don't have a created_by, 
            // so we show all tasks for now scoped to tasks they manage)
            $data['myTasks']       = Task::count();
            $data['pendingTasks']  = Task::where('status', 'pending')->count();
            $data['inProgressTasks'] = Task::where('status', 'in_progress')->count();

        } else {
            // Regular user
            $data['myTasks']     = Task::where('assigned_to', $user->id)->get();
            $data['overdueTasks'] = Task::where('assigned_to', $user->id)
                                        ->where('deadline', '<', now()->toDateString())
                                        ->where('status', '!=', 'completed')
                                        ->count();
        }

        return view('dashboard', compact('data', 'user'));
    }
}
