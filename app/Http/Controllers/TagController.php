<?php

namespace App\Http\Controllers;

use App\Http\Requests\TagRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(Request $request): View
    {
        $tags = $request->user()
            ->tags()
            ->withCount('notes')
            ->orderBy('name')
            ->paginate(20);

        return view('tags.index', [
            'tags' => $tags,
        ]);
    }

    public function store(TagRequest $request): RedirectResponse
    {
        $request->user()->tags()->create($request->validated());

        return back()->with('toast', 'Tag created successfully.');
    }

    public function update(TagRequest $request, Tag $tag): RedirectResponse
    {
        Gate::authorize('update', $tag);

        $tag->update($request->validated());

        return back()->with('toast', 'Tag renamed successfully.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        Gate::authorize('delete', $tag);

        $tag->delete();

        return back()->with('toast', 'Tag deleted successfully.');
    }
}
