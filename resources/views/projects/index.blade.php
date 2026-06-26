@extends("layouts.app")

@section("title", "Projects")

@section("content")
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h1>Projects</h1>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">+ New Project</a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Issues</th>
                    <th>Deadline</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($projects as $project)
                    <tr>
                        <td><a href="{{ route('projects.show', $project) }}">{{ $project->name }}</a></td>
                        <td>{{ Str::limit($project->description, 50) }}</td>
                        <td>{{ $project->issues_count }}</td>
                        <td>{{ $project->deadline ? $project->deadline->format('M d, Y') : '-' }}</td>
                        <td>
                            <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary">Edit</a>
                            <form action="{{ route('projects.destroy', $project) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this project?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No projects yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
