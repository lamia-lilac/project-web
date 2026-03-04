@extends('layouts.app')
@section('title', 'Projects')
@section('page-title', 'Projects')

@section('topbar-actions')
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('projects.create') }}" class="btn btn-primary">＋ New Project</a>
    @endif
@endsection

@section('content')
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Dates</th>
                    <th>Status</th>
                    <th>Progress</th>
                    <th>Tasks</th>
                    @if(auth()->user()->role === 'admin') <th>Actions</th> @endif
                </tr>
            </thead>
            <tbody>
            @forelse($projects as $project)
            <tr>
                <td style="color:var(--muted)">{{ $project->id }}</td>
                <td>
                    <strong>{{ $project->name }}</strong>
                    @if($project->description)
                        <br><small style="color:var(--muted)">{{ Str::limit($project->description, 60) }}</small>
                    @endif
                </td>
                <td style="font-size:.8rem;color:var(--muted)">
                    {{ \Carbon\Carbon::parse($project->start_date)->format('M d, Y') }}
                    <br>→ {{ \Carbon\Carbon::parse($project->end_date)->format('M d, Y') }}
                </td>
                <td>
                    <span class="badge badge-{{ $project->status }}">
                        {{ ucfirst($project->status) }}
                    </span>
                </td>
                <td style="min-width:140px">
                    <div class="progress-wrap">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width:{{ $project->progress }}%"></div>
                        </div>
                        <span class="progress-label">{{ $project->progress }}%</span>
                    </div>
                </td>
                <td>{{ $project->tasks()->count() }}</td>
                @if(auth()->user()->role === 'admin')
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary btn-sm">✏️ Edit</a>
                        <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">🗑 Delete</button>
                        </form>
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:var(--muted);padding:40px">
                    No projects found.
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('projects.create') }}" style="color:var(--accent2)">Create one →</a>
                    @endif
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($projects->hasPages())
    <div class="pagination" style="margin-top:20px">
        {{ $projects->links() }}
    </div>
    @endif
</div>
@endsection