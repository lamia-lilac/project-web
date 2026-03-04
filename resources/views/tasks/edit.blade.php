@extends('layouts.app')
@section('title', 'Edit Task')
@section('page-title', 'Edit Task')

@section('content')
<div class="card" style="max-width:680px;margin:0 auto">
    <div class="card-header">
        <h3>✏️ Edit Task</h3>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>

    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="form-group full">
                <label for="title">Task Title *</label>
                <input id="title" type="text" name="title" value="{{ old('title', $task->title) }}" required>
                @error('title') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group full">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description', $task->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="project_id">Project *</label>
                <select id="project_id" name="project_id" required>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ old('project_id', $task->project_id) == $project->id ? 'selected':'' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="assigned_to">Assigned To *</label>
                <select id="assigned_to" name="assigned_to" required>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('assigned_to', $task->assigned_to) == $user->id ? 'selected':'' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="priority">Priority *</label>
                <select id="priority" name="priority" required>
                    <option value="low"    {{ old('priority', $task->priority) === 'low'    ? 'selected':'' }}>🟢 Low</option>
                    <option value="medium" {{ old('priority', $task->priority) === 'medium' ? 'selected':'' }}>🟡 Medium</option>
                    <option value="high"   {{ old('priority', $task->priority) === 'high'   ? 'selected':'' }}>🔴 High</option>
                </select>
            </div>

            <div class="form-group">
                <label for="deadline">Deadline *</label>
                <input id="deadline" type="date" name="deadline" value="{{ old('deadline', $task->deadline?->format('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    <option value="pending"     {{ old('status', $task->status) === 'pending'     ? 'selected':'' }}>⏳ Pending</option>
                    <option value="in_progress" {{ old('status', $task->status) === 'in_progress' ? 'selected':'' }}>🔄 In Progress</option>
                    <option value="completed"   {{ old('status', $task->status) === 'completed'   ? 'selected':'' }}>✅ Completed</option>
                </select>
            </div>
        </div>

        <div style="margin-top:24px;display:flex;gap:10px">
            <button type="submit" class="btn btn-primary">💾 Update Task</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
