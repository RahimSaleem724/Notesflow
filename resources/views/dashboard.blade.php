@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Welcome back, {{ auth()->user()->name }}!</h2>
            <p class="text-muted small mb-0">Here's an overview of your personal notes workspace.</p>
        </div>
    </div>

    {{-- Stat Counters --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted small fw-medium mb-1">Total Notes</div>
                    <div class="h3 fw-bold mb-0">{{ $stats['total'] }}</div>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-journal-text"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted small fw-medium mb-1">Pinned Notes</div>
                    <div class="h3 fw-bold mb-0">{{ $stats['pinned'] }}</div>
                </div>
                <div class="stat-icon bg-indigo bg-opacity-10 text-primary" style="background-color: #eef2ff;">
                    <i class="bi bi-pin-angle-fill"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted small fw-medium mb-1">Favorites</div>
                    <div class="h3 fw-bold mb-0">{{ $stats['favorite'] }}</div>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-star-fill"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted small fw-medium mb-1">Archived</div>
                    <div class="h3 fw-bold mb-0">{{ $stats['archived'] }}</div>
                </div>
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                    <i class="bi bi-archive-fill"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Search & Filters --}}
    <x-filter-bar :action="route('dashboard')" :categories="$categories" :tags="$tags" :filters="$filters" />

    {{-- Pinned Notes Section --}}
    @if ($pinnedNotes->isNotEmpty())
        <div class="mb-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-pin-angle-fill text-primary"></i>
                <h3 class="h6 fw-bold text-uppercase text-muted mb-0" style="letter-spacing: 0.04em;">Pinned Notes</h3>
                <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary">{{ $pinnedNotes->count() }}</span>
            </div>
            <div class="row g-3">
                @foreach ($pinnedNotes as $note)
                    <div class="col-12 col-md-6 col-xl-4">
                        <x-note-card :note="$note" :colors="$colors" />
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- All Notes Section --}}
    <div>
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-journal-richtext text-muted"></i>
                <h3 class="h6 fw-bold text-uppercase text-muted mb-0" style="letter-spacing: 0.04em;">
                    {{ $pinnedNotes->isNotEmpty() ? 'Other Notes' : 'All Notes' }}
                </h3>
            </div>
            <a href="{{ route('notes.index') }}" class="small text-decoration-none fw-medium">View all notes <i class="bi bi-arrow-right"></i></a>
        </div>

        @if ($notes->isEmpty() && $pinnedNotes->isEmpty())
            <div class="empty-state">
                <div class="mb-3 text-muted" style="font-size: 2.5rem;">
                    <i class="bi bi-journal-plus"></i>
                </div>
                <h4 class="h6 fw-bold mb-1">No notes found</h4>
                <p class="text-muted small mb-3">Create your first note or adjust your search and filter criteria.</p>
                <a href="{{ route('notes.create') }}" class="btn btn-primary btn-sm rounded-3 px-3 py-2">
                    <i class="bi bi-plus-lg me-1"></i>Create Note
                </a>
            </div>
        @elseif ($notes->isEmpty())
            <div class="panel-card p-4 text-center text-muted small">
                All matching notes are shown in the Pinned section above.
            </div>
        @else
            <div class="row g-3">
                @foreach ($notes as $note)
                    <div class="col-12 col-md-6 col-xl-4">
                        <x-note-card :note="$note" :colors="$colors" />
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $notes->links() }}
            </div>
        @endif
    </div>
@endsection
