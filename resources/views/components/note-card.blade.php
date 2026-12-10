@props(['note', 'colors' => \App\Models\Note::COLORS, 'isArchiveView' => false])

@php
    $style = $note->colorStyle();
@endphp

<div class="note-card" data-note-color="{{ $note->color }}" style="background-color: {{ $style['bg'] }}; border-color: {{ $style['border'] }};">
    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
        <a href="{{ route('notes.edit', $note) }}" class="note-card-title text-decoration-none stretched-link-title">
            {{ $note->title }}
        </a>

        <div class="d-flex align-items-center gap-1 flex-shrink-0">
            @unless($isArchiveView)
                <form method="POST" action="{{ route('notes.pin', $note) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="note-action-btn {{ $note->is_pinned ? 'is-active-pin' : '' }}"
                            title="{{ $note->is_pinned ? 'Unpin note' : 'Pin note' }}">
                        <i class="bi {{ $note->is_pinned ? 'bi-pin-fill' : 'bi-pin-angle' }}"></i>
                    </button>
                </form>
            @endunless

            <form method="POST" action="{{ route('notes.favorite', $note) }}">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="note-action-btn {{ $note->is_favorite ? 'is-active-fav' : '' }}"
                        title="{{ $note->is_favorite ? 'Remove from favorites' : 'Add to favorites' }}">
                    <i class="bi {{ $note->is_favorite ? 'bi-star-fill' : 'bi-star' }}"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="note-card-content">
        @if ($note->content)
            {{ \Illuminate\Support\Str::limit($note->content, 170) }}
        @else
            <span class="text-muted fst-italic">No additional content</span>
        @endif
    </div>

    @if ($note->category || $note->tags->isNotEmpty())
        <div class="d-flex flex-wrap align-items-center gap-1 mb-3">
            @if ($note->category)
                <a href="{{ route('notes.index', ['category' => $note->category->id]) }}" class="category-badge text-decoration-none">
                    <i class="bi bi-folder2"></i>
                    <span>{{ $note->category->name }}</span>
                </a>
            @endif

            @foreach ($note->tags as $tag)
                <a href="{{ route('notes.index', ['tag' => $tag->id]) }}" class="tag-pill text-decoration-none">
                    #{{ $tag->name }}
                </a>
            @endforeach
        </div>
    @endif

    <div class="d-flex align-items-center justify-content-between pt-2 border-top border-dark border-opacity-10 mt-auto">
        <small class="text-muted" style="font-size: 0.76rem;" title="Updated {{ $note->updated_at->diffForHumans() }}">
            <i class="bi bi-calendar3 me-1"></i>{{ $note->created_at->format('M d, Y') }}
        </small>

        <div class="d-flex align-items-center gap-1">
            {{-- Quick Color Picker --}}
            <div class="dropdown">
                <button class="note-action-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Change color">
                    <i class="bi bi-palette"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end p-2 shadow-sm border-0 rounded-3" style="min-width: 190px;">
                    <div class="small text-muted fw-medium px-1 mb-2">Note color</div>
                    <div class="d-flex flex-wrap gap-2 px-1">
                        @foreach ($colors as $key => $meta)
                            <form method="POST" action="{{ route('notes.color', $note) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="color" value="{{ $key }}">
                                <button type="submit"
                                        class="rounded-circle border {{ $note->color === $key ? 'border-primary border-2' : 'border-secondary-subtle' }}"
                                        style="width: 24px; height: 24px; background-color: {{ $meta['bg'] }};"
                                        title="{{ $meta['label'] }}"></button>
                            </form>
                        @endforeach
                    </div>
                </div>
            </div>

            <a href="{{ route('notes.edit', $note) }}" class="note-action-btn" title="Edit note">
                <i class="bi bi-pencil"></i>
            </a>

            <form method="POST" action="{{ route('notes.archive.toggle', $note) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="note-action-btn" title="{{ $note->is_archived ? 'Unarchive note' : 'Archive note' }}">
                    <i class="bi {{ $note->is_archived ? 'bi-box-arrow-up' : 'bi-archive' }}"></i>
                </button>
            </form>

            <form method="POST"
                  action="{{ route('notes.destroy', $note) }}"
                  data-confirm="This note will be moved to Trash. You can restore it later."
                  data-confirm-title="Move to Trash?"
                  data-confirm-button="Move to Trash">
                @csrf
                @method('DELETE')
                <button type="submit" class="note-action-btn text-danger" title="Move to trash">
                    <i class="bi bi-trash3"></i>
                </button>
            </form>
        </div>
    </div>
</div>
