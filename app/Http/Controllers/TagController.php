<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::orderBy('name')->get();
        return response()->json($tags);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:tags,name',
            'color' => 'nullable|string|max:20',
        ]);

        $tag = Tag::create($validated);

        return response()->json($tag, 201);
    }

    public function attach(Request $request, Issue $issue)
    {
        $validated = $request->validate([
            'tag_id' => 'required|exists:tags,id',
        ]);

        $issue->tags()->syncWithoutDetaching([$validated['tag_id']]);

        return response()->json([
            'message' => 'Tag attached.',
            'tags' => $issue->tags,
        ]);
    }

    public function detach(Issue $issue, Tag $tag)
    {
        $issue->tags()->detach($tag->id);

        return response()->json([
            'message' => 'Tag detached.',
            'tags' => $issue->tags()->get(),
        ]);
    }
}
