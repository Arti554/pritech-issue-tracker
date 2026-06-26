@extends("layouts.app")

@section("title", "New Project")

@section("content")
    <h1>New Project</h1>

    <div class="card">
        <form action="{{ route('projects.store') }}" method="POST">
            @csrf

            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}">
            @error('name') <div class="error">{{ $message }}</div> @enderror

            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4">{{ old('description') }}</textarea>
            @error('description') <div class="error">{{ $message }}</div> @enderror

            <label for="start_date">Start Date</label>
            <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}">
            @error('start_date') <div class="error">{{ $message }}</div> @enderror

            <label for="deadline">Deadline</label>
            <input type="date" name="deadline" id="deadline" value="{{ old('deadline') }}">
            @error('deadline') <div class="error">{{ $message }}</div> @enderror

            <button type="submit" class="btn btn-primary">Create Project</button>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
