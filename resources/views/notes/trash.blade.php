@extends('layouts.app')

@section('title', 'Trash')
@section('page_title', 'Trash')

@section('topbar_actions')
    @if ($notes->isNotEmpty())
        <form method="POST"
              action="{{ route('notes.trash.empty') }}"
              data-confirm="All notes in Trash will be permanently deleted. This action cannot be undone."
              data-confirm-title="Empty Trash?"
              data-confirm-button="Empty Trash">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 px-3 py-2">
                <i class="bi bi-trash3 me-1"></i>Empty Trash
            </button>
        </form>
    @endif
@endsection

@section('content')
    <form method="GET" action="{{ route('notes.trash') }}" class="panel-card p-3 mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-9">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ $search }}" class="form-control border-start-0 ps-0" placeholder="Search trashed notes...">
                </div>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-grow-1 rounded-3">Search</button>
                @if ($search !== '')
                    <a href="{{ route('notes.trash') }}" class="btn btn-light border rounded-3"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </div>
    </form>

    @if ($notes->isEmpty())
        <div class="empty-state">
            <div class="mb-3 text-muted" style="font-size: 2.5rem;">
                <i class="bi bi-trash3"></i>
            </div>
            <h3 class="h6 fw-bold mb-1">Trash is empty</h3>
            <p class="text-muted small mb-0">Deleted notes are kept here until you restore or permanently delete them.</p>
        </div>
    @else
        <div class="row g-3">
            @foreach ($notes as $note)
                @php $style = $note->colorStyle(); @endphp
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="note-card" style="background-color: {{ $style['bg'] }}; border-color: {{ $style['border'] }};">
                        <div class="note-card-title">{{ $note->title }}</div>
                        <div class="note-card-content">
                            {{ $note->content ? \Illuminate\Support\Str::limit($note->content, 160) : 'No additional content' }}
                        </div>

                        <div class="d-flex align-items-center justify-content-between pt-2 border-top border-dark border-opacity-10 mt-auto">
                            <small class="text-muted" style="font-size: 0.76rem;">
                                Deleted {{ $note->deleted_at->diffForHumans() }}
                            </small>

                            <div class="d-flex align-items-center gap-2">
                                <form method="POST" action="{{ route('notes.restore', $note->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-light border rounded-3">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i>Restore
                                    </button>
                                </form>

                                <form method="POST"
                                      action="{{ route('notes.force-delete', $note->id) }}"
                                      data-confirm="This note will be permanently deleted and cannot be recovered."
                                      data-confirm-title="Delete Permanently?"
                                      data-confirm-button="Delete Forever">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                        <i class="bi bi-x-circle me-1"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $notes->links() }}
        </div>
    @endif
@endsection
