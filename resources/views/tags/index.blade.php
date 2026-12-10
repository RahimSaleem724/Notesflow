@extends('layouts.app')

@section('title', 'Tags')
@section('page_title', 'Tags Management')

@section('content')
    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="panel-card p-4">
                <h2 class="h6 fw-bold mb-3">Create Tag</h2>
                <form method="POST" action="{{ route('tags.store') }}" data-loading>
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-medium">Tag Name</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               maxlength="60"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="e.g., urgent, meeting, reading">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-3" data-loading-text="Adding...">
                        <i class="bi bi-plus-lg me-1"></i>Add Tag
                    </button>
                </form>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="panel-card p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h6 fw-bold mb-0">Your Tags</h2>
                    <span class="badge bg-light text-dark border">{{ $tags->total() }} total</span>
                </div>

                @if ($tags->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-tags fs-1 d-block mb-2"></i>
                        <p class="small mb-0">No tags yet. Create tags to label and filter your notes.</p>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($tags as $tag)
                            <div class="list-group-item px-0 py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="tag-pill fs-6 px-3 py-1">#{{ $tag->name }}</span>
                                    <small class="text-muted">{{ $tag->notes_count }} {{ Str::plural('note', $tag->notes_count) }}</small>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('notes.index', ['tag' => $tag->id]) }}" class="btn btn-sm btn-light border rounded-3">
                                        <i class="bi bi-funnel me-1"></i>Filter Notes
                                    </a>

                                    <button type="button"
                                            class="btn btn-sm btn-light border rounded-3"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editTagModal{{ $tag->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form method="POST"
                                          action="{{ route('tags.destroy', $tag) }}"
                                          data-confirm="This tag will be detached from all notes."
                                          data-confirm-title="Delete Tag?"
                                          data-confirm-button="Delete Tag">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- Edit Modal --}}
                            <div class="modal fade" id="editTagModal{{ $tag->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form method="POST" action="{{ route('tags.update', $tag) }}" class="modal-content border-0 shadow rounded-4">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-bottom-0 pb-0">
                                            <h5 class="modal-title h6 fw-bold">Rename Tag</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label class="form-label small fw-medium">Tag Name</label>
                                            <input type="text" name="name" value="{{ $tag->name }}" required maxlength="60" class="form-control">
                                        </div>
                                        <div class="modal-footer border-top-0 pt-0">
                                            <button type="button" class="btn btn-light border rounded-3" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary rounded-3">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-3">
                        {{ $tags->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
