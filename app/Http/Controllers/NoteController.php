<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use App\Models\Note;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        return $this->renderFilteredList(
            $request,
            isArchived: false,
            view: 'notes.index',
            pageTitle: 'All Notes'
        );
    }

    public function favorites(Request $request): View
    {
        return $this->renderFilteredList(
            $request,
            isArchived: false,
            view: 'notes.index',
            pageTitle: 'Favorite Notes',
            forcedFilters: ['favorite' => true]
        );
    }

    public function archive(Request $request): View
    {
        return $this->renderFilteredList(
            $request,
            isArchived: true,
            view: 'notes.archive',
            pageTitle: 'Archived Notes'
        );
    }

    public function trash(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->input('search', ''));

        $notes = Note::onlyTrashed()
            ->ownedBy($user->id)
            ->with(['category', 'tags'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('deleted_at')
            ->paginate(12)
            ->withQueryString();

        return view('notes.trash', [
            'notes'  => $notes,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        $user = $request->user();

        return view('notes.create', [
            'categories' => $user->categories()->orderBy('name')->get(),
            'tags'       => $user->tags()->orderBy('name')->get(),
            'colors'     => Note::COLORS,
        ]);
    }

    public function store(NoteRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $note = $request->user()->notes()->create([
            'title'       => $validated['title'],
            'content'     => $validated['content'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'color'       => $validated['color'],
            'is_pinned'   => $validated['is_pinned'] ?? false,
            'is_favorite' => $validated['is_favorite'] ?? false,
        ]);

        $note->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('dashboard')
            ->with('toast', 'Note created successfully.');
    }

    public function show(Note $note): RedirectResponse
    {
        Gate::authorize('view', $note);

        return redirect()->route('notes.edit', $note);
    }

    public function edit(Request $request, Note $note): View
    {
        Gate::authorize('update', $note);

        $user = $request->user();
        $note->load('tags');

        return view('notes.edit', [
            'note'       => $note,
            'categories' => $user->categories()->orderBy('name')->get(),
            'tags'       => $user->tags()->orderBy('name')->get(),
            'colors'     => Note::COLORS,
        ]);
    }

    public function update(NoteRequest $request, Note $note): RedirectResponse
    {
        Gate::authorize('update', $note);

        $validated = $request->validated();

        $note->update([
            'title'       => $validated['title'],
            'content'     => $validated['content'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'color'       => $validated['color'],
            'is_pinned'   => $validated['is_pinned'] ?? false,
            'is_favorite' => $validated['is_favorite'] ?? false,
        ]);

        $note->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('notes.edit', $note)
            ->with('toast', 'Note updated successfully.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        Gate::authorize('delete', $note);

        $note->delete();

        return back()->with('toast', 'Note moved to trash.');
    }

    public function togglePin(Request $request, Note $note): RedirectResponse|JsonResponse
    {
        Gate::authorize('update', $note);

        $note->update(['is_pinned' => ! $note->is_pinned]);

        $message = $note->is_pinned ? 'Note pinned.' : 'Note unpinned.';

        if ($request->expectsJson()) {
            return response()->json(['status' => true, 'is_pinned' => $note->is_pinned, 'message' => $message]);
        }

        return back()->with('toast', $message);
    }

    public function toggleFavorite(Request $request, Note $note): RedirectResponse|JsonResponse
    {
        Gate::authorize('update', $note);

        $note->update(['is_favorite' => ! $note->is_favorite]);

        $message = $note->is_favorite ? 'Added to favorites.' : 'Removed from favorites.';

        if ($request->expectsJson()) {
            return response()->json(['status' => true, 'is_favorite' => $note->is_favorite, 'message' => $message]);
        }

        return back()->with('toast', $message);
    }

    public function toggleArchive(Request $request, Note $note): RedirectResponse|JsonResponse
    {
        Gate::authorize('update', $note);

        $archived = ! $note->is_archived;
        $note->update([
            'is_archived' => $archived,
            'is_pinned'   => $archived ? false : $note->is_pinned,
        ]);

        $message = $archived ? 'Note archived.' : 'Note restored from archive.';

        if ($request->expectsJson()) {
            return response()->json(['status' => true, 'is_archived' => $note->is_archived, 'message' => $message]);
        }

        return back()->with('toast', $message);
    }

    public function updateColor(Request $request, Note $note): RedirectResponse|JsonResponse
    {
        Gate::authorize('update', $note);

        $validated = $request->validate([
            'color' => ['required', 'string', Rule::in(array_keys(Note::COLORS))],
        ]);

        $note->update(['color' => $validated['color']]);

        if ($request->expectsJson()) {
            return response()->json(['status' => true, 'color' => $note->color, 'message' => 'Note color updated.']);
        }

        return back()->with('toast', 'Note color updated.');
    }

    public function restore(int $id): RedirectResponse
    {
        $note = Note::onlyTrashed()->findOrFail($id);
        Gate::authorize('restore', $note);

        $note->restore();

        return back()->with('toast', 'Note restored from trash.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $note = Note::onlyTrashed()->findOrFail($id);
        Gate::authorize('forceDelete', $note);

        $note->tags()->detach();
        $note->forceDelete();

        return back()->with('toast', 'Note permanently deleted.');
    }

    public function emptyTrash(Request $request): RedirectResponse
    {
        $trashed = Note::onlyTrashed()->ownedBy($request->user()->id)->get();

        foreach ($trashed as $note) {
            $note->tags()->detach();
            $note->forceDelete();
        }

        return back()->with('toast', 'Trash emptied.');
    }

    private function renderFilteredList(
        Request $request,
        bool $isArchived,
        string $view,
        string $pageTitle,
        array $forcedFilters = []
    ): View {
        $user = $request->user();
        $filters = array_merge(
            $request->only(['search', 'category', 'tag', 'favorite', 'pinned', 'sort']),
            $forcedFilters
        );

        $notes = Note::ownedBy($user->id)
            ->where('is_archived', $isArchived)
            ->with(['category', 'tags'])
            ->orderByDesc('is_pinned')
            ->filter($filters)
            ->paginate(12)
            ->withQueryString();

        return view($view, [
            'pageTitle'  => $pageTitle,
            'notes'      => $notes,
            'categories' => $user->categories()->orderBy('name')->get(),
            'tags'       => $user->tags()->orderBy('name')->get(),
            'filters'    => $filters,
            'colors'     => Note::COLORS,
            'isFavoritePage' => ! empty($forcedFilters['favorite']),
        ]);
    }
}
