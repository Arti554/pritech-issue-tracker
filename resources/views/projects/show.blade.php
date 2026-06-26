@extends("layouts.app")

@section("title", $project->name)

@section("content")
    <h1>{{ $project->name }}</h1>
    <p>{{ $project->description }}</p>
    <p>
        <strong>Start:</strong> {{ $project->start_date?->format('M d, Y') ?? '-' }} &nbsp;|&nbsp;
        <strong>Deadline:</strong> {{ $project->deadline?->format('M d, Y') ?? '-' }}
    </p>

    <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary">Edit Project</a>
    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Back to Projects</a>

    <h2 style="margin-top: 2rem;">Issues</h2>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Comments</th>
                    <th>Tags</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($project->issues as $issue)
                    <tr>
                        <td>{{ $issue->title }}</td>
                        <td><span class="badge badge-{{ $issue->status }}">{{ $issue->status }}</span></td>
                        <td><span class="badge badge-{{ $issue->priority }}">{{ $issue->priority }}</span></td>
                        <td>{{ $issue->comments_count }}</td>
                        <td>{{ $issue->tags_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No issues yet for this project.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
