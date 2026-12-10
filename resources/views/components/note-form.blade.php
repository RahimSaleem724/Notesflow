@props([
    'action',
    'method' => 'POST',
    'note' => null,
    'categories',
    'tags',
    'colors',
    'submitLabel' => 'Save Note',
])

@php
    $selectedTags = old('tags', $note ? $note->tags->pluck('id')->all() : []);
    $selectedColor = old('color', $note->color ?? 'default');
@endphp

<form method="POST" action="{{ $action }}" data-loading>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="panel-card p-4">
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold small">Note Title <span class="text-danger">*</span></label>
                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title', $note->title ?? '') }}"
                           required
                           maxlength="255"
                           class="form-control form-control-lg @error('title') is-invalid @enderror"
                           placeholder="Give your note a clear title...">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-0">
                    <label for="content" class="form-label fw-semibold small">Content</label>
                    <textarea id="content"
                              name="content"
                              rows="12"
                              class="form-control @error('content') is-invalid @enderror"
                              placeholder="Write your thoughts, meeting notes, checklists, or ideas...">{{ old('content', $note->content ?? '') }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="panel-card p-4 mb-4">
                <h3 class="h6 fw-bold mb-3">Organization & Style</h3>

                <div class="mb-3">
                    <label for="category_id" class="form-label small fw-medium">Category</label>
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                        <option value="">No Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('category_id', $note->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text small">
                        <a href="{{ route('categories.index') }}" class="text-decoration-none">Manage categories</a>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-medium d-block">Tags</label>
                    @if ($tags->isEmpty())
                        <p class="text-muted small mb-1">No tags created yet.</p>
                    @else
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($tags as $tag)
                                <div class="form-check form-check-inline m-0">
                                    <input class="btn-check"
                                           type="checkbox"
                                           name="tags[]"
                                           id="tag_{{ $tag->id }}"
                                           value="{{ $tag->id }}"
                                           {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}>
                                    <label class="btn btn-outline-secondary btn-sm rounded-pill px-3" for="tag_{{ $tag->id }}">
                                        #{{ $tag->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <div class="form-text small mt-1">
                        <a href="{{ route('tags.index') }}" class="text-decoration-none">Manage tags</a>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-medium d-block">Note Color</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($colors as $key => $meta)
                            <div>
                                <input class="color-swatch-radio"
                                       type="radio"
                                       name="color"
                                       id="color_{{ $key }}"
                                       value="{{ $key }}"
                                       {{ $selectedColor === $key ? 'checked' : '' }}>
                                <label class="color-swatch-label"
                                       for="color_{{ $key }}"
                                       style="background-color: {{ $meta['bg'] }};"
                                       title="{{ $meta['label'] }}">
                                    @if ($selectedColor === $key)
                                        <i class="bi bi-check2 small text-dark"></i>
                                    @endif
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <hr class="my-3">

                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_pinned" name="is_pinned" value="1"
                           {{ old('is_pinned', $note->is_pinned ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label small fw-medium" for="is_pinned">
                        <i class="bi bi-pin-angle me-1 text-primary"></i>Pin to top of dashboard
                    </label>
                </div>

                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_favorite" name="is_favorite" value="1"
                           {{ old('is_favorite', $note->is_favorite ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label small fw-medium" for="is_favorite">
                        <i class="bi bi-star me-1 text-warning"></i>Mark as favorite
                    </label>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary py-2 fw-medium rounded-3" data-loading-text="Saving...">
                    <i class="bi bi-check2-circle me-1"></i>{{ $submitLabel }}
                </button>
                <a href="{{ url()->previous() === url()->current() ? route('dashboard') : url()->previous() }}" class="btn btn-light border py-2 rounded-3">
                    Cancel
                </a>
            </div>
        </div>
    </div>
</form>
