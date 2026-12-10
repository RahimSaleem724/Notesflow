@extends('layouts.app')

@section('title', 'Edit Note')
@section('page_title', 'Edit Note')

@section('topbar_actions')
    <form method="POST" action="{{ route('notes.archive.toggle', $note) }}">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-light border btn-sm rounded-3 px-3 py-2">
            <i class="bi {{ $note->is_archived ? 'bi-box-arrow-up' : 'bi-archive' }} me-1"></i>
            {{ $note->is_archived ? 'Unarchive' : 'Archive' }}
        </button>
    </form>

    <form method="POST"
          action="{{ route('notes.destroy', $note) }}"
          data-confirm="This note will be moved to Trash."
          data-confirm-title="Move to Trash?"
          data-confirm-button="Move to Trash">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 px-3 py-2">
            <i class="bi bi-trash3 me-1"></i>Trash
        </button>
    </form>
@endsection

@section('content')
    <x-note-form
        :action="route('notes.update', $note)"
        method="PUT"
        :note="$note"
        :categories="$categories"
        :tags="$tags"
        :colors="$colors"
        submitLabel="Update Note"
    />
@endsection
