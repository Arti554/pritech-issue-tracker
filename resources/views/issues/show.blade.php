@extends("layouts.app")

@section("title", $issue->title)

@section("content")
    <h1>{{ $issue->title }}</h1>
    <p><strong>Project:</strong> <a href="{{ route('projects.show', $issue->project) }}">{{ $issue->project->name }}</a></p>
    <p>{{ $issue->description }}</p>
    <p>
        <span class="badge badge-{{ $issue->status }}">{{ $issue->status }}</span>
        <span class="badge badge-{{ $issue->priority }}">{{ $issue->priority }}</span>
        @if ($issue->due_date)
            &nbsp; <strong>Due:</strong> {{ $issue->due_date->format('M d, Y') }}
        @endif
    </p>

    <a href="{{ route('issues.edit', $issue) }}" class="btn btn-secondary">Edit Issue</a>
    <a href="{{ route('issues.index') }}" class="btn btn-secondary">Back to Issues</a>

    <div class="card" style="margin-top: 2rem;">
        <h2>Tags</h2>
        <div id="tag-list">
            @foreach ($issue->tags as $tag)
                <span class="badge" style="background: {{ $tag->color ?? '#6b7280' }};" data-tag-id="{{ $tag->id }}">
                    {{ $tag->name }}
                    <button onclick="detachTag({{ $tag->id }})" style="background:none;border:none;color:white;cursor:pointer;margin-left:4px;">&times;</button>
                </span>
            @endforeach
        </div>

        <div style="margin-top: 1rem;">
            <select id="tag-select">
                <option value="">Select a tag to add...</option>
                @foreach ($allTags as $tag)
                    <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                @endforeach
            </select>
            <button onclick="attachTag()" class="btn btn-primary">Add Tag</button>
        </div>

        <div style="margin-top: 1rem; display: flex; gap: 0.5rem;">
            <input type="text" id="new-tag-name" placeholder="New tag name" style="margin-bottom:0;">
            <button onclick="createTag()" class="btn btn-secondary">Create New Tag</button>
        </div>
        <div id="tag-error" class="error"></div>
    </div>

    <div class="card" style="margin-top: 2rem;">
        <h2>Comments</h2>
        <form id="comment-form" style="margin-bottom: 1.5rem;">
            <label for="author_name">Your Name</label>
            <input type="text" id="author_name" name="author_name">
            <div class="error" id="author_name-error"></div>

            <label for="body">Comment</label>
            <textarea id="body" name="body" rows="3"></textarea>
            <div class="error" id="body-error"></div>

            <button type="submit" class="btn btn-primary">Add Comment</button>
        </form>

        <div id="comments-list"></div>
        <div id="comments-pagination" style="margin-top: 1rem;"></div>
    </div>

    <script>
        const issueId = {{ $issue->id }};
        const csrfToken = '{{ csrf_token() }}';

        function loadComments(page = 1) {
            fetch(`/issues/${issueId}/comments?page=${page}`)
                .then(res => res.json())
                .then(data => {
                    const list = document.getElementById('comments-list');
                    list.innerHTML = data.data.map(c => `
                        <div class="card" style="margin-bottom:0.5rem;">
                            <strong>${c.author_name}</strong>
                            <p style="margin:0.3rem 0;">${c.body}</p>
                            <small style="color:#6b7280;">${new Date(c.created_at).toLocaleString()}</small>
                        </div>
                    `).join('') || '<p>No comments yet.</p>';

                    const pag = document.getElementById('comments-pagination');
                    let buttons = '';
                    if (data.current_page > 1) {
                        buttons += `<button class="btn btn-secondary" onclick="loadComments(${data.current_page - 1})">Previous</button> `;
                    }
                    if (data.current_page < data.last_page) {
                        buttons += `<button class="btn btn-secondary" onclick="loadComments(${data.current_page + 1})">Next</button>`;
                    }
                    pag.innerHTML = buttons;
                });
        }

        document.getElementById('comment-form').addEventListener('submit', function (e) {
            e.preventDefault();
            document.getElementById('author_name-error').textContent = '';
            document.getElementById('body-error').textContent = '';

            const author_name = document.getElementById('author_name').value;
            const body = document.getElementById('body').value;

            fetch(`/issues/${issueId}/comments`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ author_name, body }),
            })
            .then(async res => {
                const data = await res.json();
                if (!res.ok) {
                    if (data.errors) {
                        if (data.errors.author_name) document.getElementById('author_name-error').textContent = data.errors.author_name[0];
                        if (data.errors.body) document.getElementById('body-error').textContent = data.errors.body[0];
                    }
                    return;
                }
                document.getElementById('comment-form').reset();
                loadComments(1);
            });
        });

        function attachTag() {
            const tagId = document.getElementById('tag-select').value;
            document.getElementById('tag-error').textContent = '';
            if (!tagId) return;

            fetch(`/issues/${issueId}/tags`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ tag_id: tagId }),
            })
            .then(res => res.json())
            .then(data => {
                renderTags(data.tags);
                document.getElementById('tag-select').value = '';
            });
        }

        function detachTag(tagId) {
            fetch(`/issues/${issueId}/tags/${tagId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            })
            .then(res => res.json())
            .then(data => renderTags(data.tags));
        }

        function createTag() {
            const name = document.getElementById('new-tag-name').value;
            document.getElementById('tag-error').textContent = '';
            if (!name) return;

            fetch(`/tags`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ name }),
            })
            .then(async res => {
                const data = await res.json();
                if (!res.ok) {
                    document.getElementById('tag-error').textContent = data.errors?.name?.[0] || 'Error creating tag.';
                    return;
                }
                const select = document.getElementById('tag-select');
                const opt = document.createElement('option');
                opt.value = data.id;
                opt.textContent = data.name;
                select.appendChild(opt);
                document.getElementById('new-tag-name').value = '';
            });
        }

        function renderTags(tags) {
            const list = document.getElementById('tag-list');
            list.innerHTML = tags.map(t => `
                <span class="badge" style="background: ${t.color ?? '#6b7280'};" data-tag-id="${t.id}">
                    ${t.name}
                    <button onclick="detachTag(${t.id})" style="background:none;border:none;color:white;cursor:pointer;margin-left:4px;">&times;</button>
                </span>
            `).join('');
        }

        loadComments();
    </script>
@endsection
