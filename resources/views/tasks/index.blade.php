@extends('layouts.app')
@section('title', 'Tasks')
@section('page-title', 'Task Listing')

@section('topbar-actions')
    @if(in_array(auth()->user()->role, ['admin','manager']))
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">＋ New Task</a>
    @endif
@endsection

@section('content')

{{-- ════ FILTERS ════ --}}
<div class="card" style="margin-bottom:20px">
    <form method="GET" action="{{ route('tasks.index') }}">
        <div class="filters">
            <div class="form-group">
                <label>Project</label>
                <select name="project_id">
                    <option value="">All Projects</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected':'' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="">All Status</option>
                    <option value="pending"     {{ request('status') === 'pending'     ? 'selected':'' }}>Pending</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected':'' }}>In Progress</option>
                    <option value="completed"   {{ request('status') === 'completed'   ? 'selected':'' }}>Completed</option>
                </select>
            </div>

            <div class="form-group">
                <label>Priority</label>
                <select name="priority">
                    <option value="">All Priorities</option>
                    <option value="low"    {{ request('priority') === 'low'    ? 'selected':'' }}>Low</option>
                    <option value="medium" {{ request('priority') === 'medium' ? 'selected':'' }}>Medium</option>
                    <option value="high"   {{ request('priority') === 'high'   ? 'selected':'' }}>High</option>
                </select>
            </div>

            @if(auth()->user()->role !== 'user')
            <div class="form-group">
                <label>Assigned To</label>
                <select name="assigned_to">
                    <option value="">All Users</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('assigned_to') == $u->id ? 'selected':'' }}>
                            {{ $u->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif

            <div class="form-group">
                <label>Deadline From</label>
                <input type="date" name="deadline_from" value="{{ request('deadline_from') }}">
            </div>

            <div class="form-group">
                <label>Deadline To</label>
                <input type="date" name="deadline_to" value="{{ request('deadline_to') }}">
            </div>

            <div style="display:flex;gap:8px;align-self:flex-end">
                <button type="submit" class="btn btn-primary">🔍 Filter</button>
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>
</div>

{{-- ════ TASK TABLE ════ --}}
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Project</th>
                    <th>Assigned To</th>
                    <th>Priority</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($tasks as $task)
            <tr class="{{ $task->is_overdue ? 'overdue-row' : '' }}">
                <td>
                    <strong>{{ $task->title }}</strong>
                    @if($task->is_overdue)
                        <span class="badge badge-overdue" style="margin-left:6px">⚠️ Overdue</span>
                    @endif
                    @if($task->description)
                        <br><small style="color:var(--muted)">{{ Str::limit($task->description, 55) }}</small>
                    @endif
                </td>
                <td>{{ $task->project->name ?? '—' }}</td>
                <td>{{ $task->user->name ?? '—' }}</td>
                <td><span class="badge badge-{{ $task->priority }}">{{ ucfirst($task->priority) }}</span></td>
                <td style="font-size:.82rem">{{ $task->deadline?->format('M d, Y') }}</td>
                <td><span class="badge badge-{{ $task->status }}">{{ ucfirst(str_replace('_',' ',$task->status)) }}</span></td>
                <td>
                    <div style="display:flex;gap:6px;flex-wrap:wrap">
                        {{-- User: only status update for own tasks --}}
                        @if(auth()->user()->role === 'user' && $task->assigned_to === auth()->id())
                            <form method="POST" action="{{ route('tasks.updateStatus', $task) }}" style="display:flex;gap:4px">
                                @csrf @method('PATCH')
                                <select name="status" style="padding:4px 6px;font-size:.76rem">
                                    <option value="pending"     {{ $task->status==='pending'     ?'selected':'' }}>Pending</option>
                                    <option value="in_progress" {{ $task->status==='in_progress' ?'selected':'' }}>In Progress</option>
                                    <option value="completed"   {{ $task->status==='completed'   ?'selected':'' }}>Completed</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Save</button>
                            </form>
                        @endif

                        {{-- Manager / Admin: full edit --}}
                        @if(in_array(auth()->user()->role, ['admin','manager']))
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary btn-sm">✏️ Edit</a>
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete task?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">🗑</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:40px">No tasks found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($tasks->hasPages())
    <div class="pagination">
        {{ $tasks->links() }}
    </div>
    @endif
</div>
@endsection
