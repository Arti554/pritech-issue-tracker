@extends("layouts.app")

@section("title", "Edit Project")

@section("content")
    <h1>Edit Project</h1>

    <div class="card">
        <form action="{{ route('projects.update', $project) }}" method="POST">
            @csrf
            @method("PUT")

            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $project->name) }}">
            @error('name') <div class="error">{{ $message }}</div> @enderror

            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4">{{ old('description', $project->description) }}</textarea>
            @error('description') <div class="error">{{ $message }}</div> @enderror

            <label for="start_date">Start Date</label>
            <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}">
            @error('start_date') <div class="error">{{ $message }}</div> @enderror

            <label for="deadline">Deadline</label>
            <input type="date" name="deadline" id="deadline" value="{{ old('deadline', $project->deadline?->format('Y-m-d')) }}">
            @error('deadline') <div class="error">{{ $message }}</div> @enderror

            <button type="submit" class="btn btn-primary">Update Project</button>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
