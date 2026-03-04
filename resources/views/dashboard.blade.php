@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
@php $user = auth()->user(); @endphp

{{-- ════ ADMIN DASHBOARD ════ --}}
@if($user->role === 'admin')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">📁</div>
        <div class="stat-value">{{ $data['totalProjects'] }}</div>
        <div class="stat-label">Total Projects</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">✅</div>
        <div class="stat-value">{{ $data['totalTasks'] }}</div>
        <div class="stat-label">Total Tasks</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🔴</div>
        <div class="stat-value" style="color:#f87171">{{ $data['overdueTasks'] }}</div>
        <div class="stat-label">Overdue Tasks</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📊</div>
        <div class="stat-value" style="color:#86efac">{{ $data['completedPercent'] }}%</div>
        <div class="stat-label">Completion Rate</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Recent Projects</h3>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary btn-sm">View All →</a>
    </div>
    @php $projects = \App\Models\Project::latest()->take(5)->get(); @endphp
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Status</th><th>Progress</th><th>Tasks</th></tr></thead>
            <tbody>
            @forelse($projects as $project)
            <tr>
                <td><strong>{{ $project->name }}</strong></td>
                <td><span class="badge badge-{{ $project->status }}">{{ ucfirst($project->status) }}</span></td>
                <td>
                    <div class="progress-wrap">
                        <div class="progress-bar"><div class="progress-fill" style="width:{{ $project->progress }}%"></div></div>
                        <span class="progress-label">{{ $project->progress }}%</span>
                    </div>
                </td>
                <td>{{ $project->tasks()->count() }}</td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:30px">No projects yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ════ MANAGER DASHBOARD ════ --}}
@elseif($user->role === 'manager')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">📋</div>
        <div class="stat-value">{{ $data['myTasks'] }}</div>
        <div class="stat-label">Total Tasks</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⏳</div>
        <div class="stat-value" style="color:#fcd34d">{{ $data['pendingTasks'] }}</div>
        <div class="stat-label">Pending Tasks</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🔄</div>
        <div class="stat-value" style="color:#818cf8">{{ $data['inProgressTasks'] }}</div>
        <div class="stat-label">In Progress</div>
    </div>
</div>
<div style="display:flex;gap:12px;margin-top:4px">
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">＋ Create Task</a>
    <a href="{{ route('tasks.index') }}"  class="btn btn-secondary">View All Tasks</a>
</div>

{{-- ════ USER DASHBOARD ════ --}}
@else
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🗂️</div>
        <div class="stat-value">{{ $data['myTasks']->count() }}</div>
        <div class="stat-label">My Tasks</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🔴</div>
        <div class="stat-value" style="color:#f87171">{{ $data['overdueTasks'] }}</div>
        <div class="stat-label">Overdue Tasks</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>My Tasks</h3>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm">View All →</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Title</th><th>Project</th><th>Priority</th><th>Deadline</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($data['myTasks'] as $task)
            <tr class="{{ $task->is_overdue ? 'overdue-row' : '' }}">
                <td>
                    {{ $task->title }}
                    @if($task->is_overdue) <span class="badge badge-overdue">Overdue</span> @endif
                </td>
                <td>{{ $task->project->name ?? '—' }}</td>
                <td><span class="badge badge-{{ $task->priority }}">{{ ucfirst($task->priority) }}</span></td>
                <td>{{ $task->deadline?->format('M d, Y') }}</td>
                <td><span class="badge badge-{{ $task->status }}">{{ ucfirst(str_replace('_',' ',$task->status)) }}</span></td>
                <td>
                    <form method="POST" action="{{ route('tasks.updateStatus', $task) }}" style="display:flex;gap:6px;align-items:center">
                        @csrf @method('PATCH')
                        <select name="status" style="padding:4px 8px;font-size:.78rem">
                            <option value="pending" {{ $task->status==='pending'?'selected':'' }}>Pending</option>
                            <option value="in_progress" {{ $task->status==='in_progress'?'selected':'' }}>In Progress</option>
                            <option value="completed" {{ $task->status==='completed'?'selected':'' }}>Completed</option>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">Save</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:30px">No tasks assigned to you.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection
