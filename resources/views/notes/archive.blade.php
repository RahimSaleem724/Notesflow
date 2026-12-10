@extends('layouts.app')

@section('title', 'Archive')
@section('page_title', 'Archived Notes')

@section('content')
    <x-filter-bar :action="route('notes.archive')" :categories="$categories" :tags="$tags" :filters="$filters" />

    @if ($notes->isEmpty())
        <div class="empty-state">
            <div class="mb-3 text-muted" style="font-size: 2.5rem;">
                <i class="bi bi-archive"></i>
            </div>
            <h3 class="h6 fw-bold mb-1">Your archive is empty</h3>
            <p class="text-muted small mb-0">Notes you archive will appear here, out of your main dashboard.</p>
        </div>
    @else
        <div class="row g-3">
            @foreach ($notes as $note)
                <div class="col-12 col-md-6 col-xl-4">
                    <x-note-card :note="$note" :colors="$colors" :isArchiveView="true" />
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $notes->links() }}
        </div>
    @endif
@endsection
