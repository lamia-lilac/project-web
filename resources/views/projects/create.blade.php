@extends('layouts.app')
@section('title', 'Create Project')
@section('page-title', 'Create Project')

@section('content')
<div class="card" style="max-width:680px;margin:0 auto">
    <div class="card-header">
        <h3>📁 New Project</h3>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>

    <form method="POST" action="{{ route('projects.store') }}">
        @csrf
        <div class="form-grid">
            <div class="form-group full">
                <label for="name">Project Name *</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Website Redesign" required>
                @error('name') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group full">
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="What is this project about?">{{ old('description') }}</textarea>
                @error('description') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="start_date">Start Date *</label>
                <input id="start_date" type="date" name="start_date" value="{{ old('start_date') }}" required>
                @error('start_date') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="end_date">End Date *</label>
                <input id="end_date" type="date" name="end_date" value="{{ old('end_date') }}" required>
                @error('end_date') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div style="margin-top:24px;display:flex;gap:10px">
            <button type="submit" class="btn btn-primary">✅ Create Project</button>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection