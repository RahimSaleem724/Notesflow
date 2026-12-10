@extends('layouts.app')

@section('title', $pageTitle)
@section('page_title', $pageTitle)

@section('content')
    <x-filter-bar
        :action="$isFavoritePage ? route('notes.favorites') : route('notes.index')"
        :categories="$categories"
        :tags="$tags"
        :filters="$filters"
    />

    @if ($notes->isEmpty())
        <div class="empty-state">
            <div class="mb-3 text-muted" style="font-size: 2.5rem;">
                <i class="bi {{ $isFavoritePage ? 'bi-star' : 'bi-journal-x' }}"></i>
            </div>
            <h3 class="h6 fw-bold mb-1">No {{ $isFavoritePage ? 'favorite ' : '' }}notes found</h3>
            <p class="text-muted small mb-3">
                {{ $isFavoritePage ? 'Star any note to keep it quick to reach here.' : 'Try creating a new note or clearing your active filters.' }}
            </p>
            <a href="{{ route('notes.create') }}" class="btn btn-primary btn-sm rounded-3 px-3 py-2">
                <i class="bi bi-plus-lg me-1"></i>Create Note
            </a>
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
@endsection
