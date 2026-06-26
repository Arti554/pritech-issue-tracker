@extends("layouts.app")

@section("title", "Issues")

@section("content")
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h1>Issues</h1>
        <a href="{{ route('issues.create') }}" class="btn btn-primary">+ New Issue</a>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('issues.index') }}" style="display: flex; gap: 1rem; align-items: end;">
            <div style="flex:1;">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="">All</option>
                    <option value="open" @selected(request('status') == 'open')>Open</option>
                    <option value="in_progress" @selected(request('status') == 'in_progress')>In Progress</option>
                    <option value="closed" @selected(request('status') == 'closed')>Closed</option>
                </select>
            </div>
            <div style="flex:1;">
                <label for="priority">Priority</label>
                <select name="priority" id="priority">
                    <option value="">All</option>
                    <option value="low" @selected(request('priority') == 'low')>Low</option>
                    <option value="medium" @selected(request('priority') == 'medium')>Medium</option>
                    <option value="high" @selected(request('priority') == 'high')>High</option>
                </select>
            </div>
            <div style="flex:1;">
                <label for="tag">Tag</label>
                <select name="tag" id="tag">
                    <option value="">All</option>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->id }}" @selected(request('tag') == $tag->id)>{{ $tag->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex:0 0 auto; margin-bottom: 1rem;">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('issues.index') }}" class="btn btn-secondary">Clear</a>
            </div>
        </form>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Project</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Comments</th>
                    <th>Tags</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($issues as $issue)
                    <tr>
                        <td><a href="{{ route('issues.show', $issue) }}">{{ $issue->title }}</a></td>
                        <td>{{ $issue->project->name }}</td>
                        <td><span class="badge badge-{{ $issue->status }}">{{ $issue->status }}</span></td>
                        <td><span class="badge badge-{{ $issue->priority }}">{{ $issue->priority }}</span></td>
                        <td>{{ $issue->comments_count }}</td>
                        <td>{{ $issue->tags_count }}</td>
                        <td>
                            <a href="{{ route('issues.edit', $issue) }}" class="btn btn-secondary">Edit</a>
                            <form action="{{ route('issues.destroy', $issue) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this issue?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No issues found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
