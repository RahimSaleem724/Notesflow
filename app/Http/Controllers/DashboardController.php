<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->only(['search', 'category', 'tag', 'sort']);

        $baseQuery = Note::ownedBy($user->id);

        $stats = [
            'total'    => (clone $baseQuery)->where('is_archived', false)->count(),
            'pinned'   => (clone $baseQuery)->where('is_archived', false)->where('is_pinned', true)->count(),
            'favorite' => (clone $baseQuery)->where('is_archived', false)->where('is_favorite', true)->count(),
            'archived' => (clone $baseQuery)->where('is_archived', true)->count(),
        ];

        $pinnedNotes = Note::ownedBy($user->id)
            ->where('is_archived', false)
            ->where('is_pinned', true)
            ->with(['category', 'tags'])
            ->filter($filters)
            ->get();

        $notes = Note::ownedBy($user->id)
            ->where('is_archived', false)
            ->where('is_pinned', false)
            ->with(['category', 'tags'])
            ->filter($filters)
            ->paginate(12)
            ->withQueryString();

        return view('dashboard', [
            'stats'       => $stats,
            'pinnedNotes' => $pinnedNotes,
            'notes'       => $notes,
            'categories'  => $user->categories()->orderBy('name')->get(),
            'tags'        => $user->tags()->orderBy('name')->get(),
            'filters'     => $filters,
            'colors'      => Note::COLORS,
        ]);
    }
}
