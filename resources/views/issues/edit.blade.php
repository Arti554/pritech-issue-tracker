@extends("layouts.app")

@section("title", "Edit Issue")

@section("content")
    <h1>Edit Issue</h1>

    <div class="card">
        <form action="{{ route('issues.update', $issue) }}" method="POST">
            @csrf
            @method("PUT")

            <label for="project_id">Project</label>
            <select name="project_id" id="project_id">
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}" @selected(old('project_id', $issue->project_id) == $project->id)>{{ $project->name }}</option>
                @endforeach
            </select>
            @error('project_id') <div class="error">{{ $message }}</div> @enderror

            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="{{ old('title', $issue->title) }}">
            @error('title') <div class="error">{{ $message }}</div> @enderror

            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4">{{ old('description', $issue->description) }}</textarea>
            @error('description') <div class="error">{{ $message }}</div> @enderror

            <label for="status">Status</label>
            <select name="status" id="status">
                <option value="open" @selected(old('status', $issue->status) == 'open')>Open</option>
                <option value="in_progress" @selected(old('status', $issue->status) == 'in_progress')>In Progress</option>
                <option value="closed" @selected(old('status', $issue->status) == 'closed')>Closed</option>
            </select>
            @error('status') <div class="error">{{ $message }}</div> @enderror

            <label for="priority">Priority</label>
            <select name="priority" id="priority">
                <option value="low" @selected(old('priority', $issue->priority) == 'low')>Low</option>
                <option value="medium" @selected(old('priority', $issue->priority) == 'medium')>Medium</option>
                <option value="high" @selected(old('priority', $issue->priority) == 'high')>High</option>
            </select>
            @error('priority') <div class="error">{{ $message }}</div> @enderror

            <label for="due_date">Due Date</label>
            <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $issue->due_date?->format('Y-m-d')) }}">
            @error('due_date') <div class="error">{{ $message }}</div> @enderror

            <button type="submit" class="btn btn-primary">Update Issue</button>
            <a href="{{ route('issues.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
