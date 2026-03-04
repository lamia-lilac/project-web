@extends('layouts.app')
@section('title', 'Create Task')
@section('page-title', 'Create Task')

@section('content')
<div class="card" style="max-width:680px;margin:0 auto">
    <div class="card-header">
        <h3>✅ New Task</h3>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <div class="form-grid">
            <div class="form-group full">
                <label for="title">Task Title *</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Design homepage mockup" required>
                @error('title') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group full">
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Task details...">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="project_id">Project *</label>
                <select id="project_id" name="project_id" required>
                    <option value="">— Select Project —</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected':'' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
                @error('project_id') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="assigned_to">Assign To *</label>
                <select id="assigned_to" name="assigned_to" required>
                    <option value="">— Select User —</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected':'' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('assigned_to') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="priority">Priority *</label>
                <select id="priority" name="priority" required>
                    <option value="">— Select Priority —</option>
                    <option value="low"    {{ old('priority') === 'low'    ? 'selected':'' }}>🟢 Low</option>
                    <option value="medium" {{ old('priority') === 'medium' ? 'selected':'' }}>🟡 Medium</option>
                    <option value="high"   {{ old('priority') === 'high'   ? 'selected':'' }}>🔴 High</option>
                </select>
                @error('priority') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="deadline">Deadline *</label>
                <input id="deadline" type="date" name="deadline" value="{{ old('deadline') }}" required>
                @error('deadline') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div style="margin-top:24px;display:flex;gap:10px">
            <button type="submit" class="btn btn-primary">✅ Create Task</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
