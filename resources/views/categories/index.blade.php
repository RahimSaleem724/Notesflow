@extends('layouts.app')

@section('title', 'Categories')
@section('page_title', 'Categories Management')

@section('content')
    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="panel-card p-4">
                <h2 class="h6 fw-bold mb-3">Create Category</h2>
                <form method="POST" action="{{ route('categories.store') }}" data-loading>
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-medium">Category Name</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               maxlength="100"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="e.g., Work, Personal, Ideas">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-3" data-loading-text="Adding...">
                        <i class="bi bi-plus-lg me-1"></i>Add Category
                    </button>
                </form>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="panel-card p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h6 fw-bold mb-0">Your Categories</h2>
                    <span class="badge bg-light text-dark border">{{ $categories->total() }} total</span>
                </div>

                @if ($categories->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-folder2 fs-1 d-block mb-2"></i>
                        <p class="small mb-0">No categories yet. Create your first category on the left.</p>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($categories as $category)
                            <div class="list-group-item px-0 py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                        <i class="bi bi-folder2"></i>
                                    </span>
                                    <div>
                                        <div class="fw-semibold">{{ $category->name }}</div>
                                        <small class="text-muted">{{ $category->notes_count }} active {{ Str::plural('note', $category->notes_count) }}</small>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('notes.index', ['category' => $category->id]) }}" class="btn btn-sm btn-light border rounded-3">
                                        <i class="bi bi-eye me-1"></i>View Notes
                                    </a>

                                    <button type="button"
                                            class="btn btn-sm btn-light border rounded-3"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editCategoryModal{{ $category->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form method="POST"
                                          action="{{ route('categories.destroy', $category) }}"
                                          data-confirm="Notes in this category will remain safe and become uncategorized."
                                          data-confirm-title="Delete Category?"
                                          data-confirm-button="Delete Category">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- Edit Modal --}}
                            <div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form method="POST" action="{{ route('categories.update', $category) }}" class="modal-content border-0 shadow rounded-4">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-bottom-0 pb-0">
                                            <h5 class="modal-title h6 fw-bold">Edit Category</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label class="form-label small fw-medium">Category Name</label>
                                            <input type="text" name="name" value="{{ $category->name }}" required maxlength="100" class="form-control">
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
                        {{ $categories->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
