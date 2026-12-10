@props(['action', 'categories', 'tags', 'filters' => []])

<form method="GET" action="{{ $action }}" class="panel-card p-3 mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-12 col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text"
                       name="search"
                       value="{{ $filters['search'] ?? '' }}"
                       class="form-control border-start-0 ps-0"
                       placeholder="Search notes by title or content...">
            </div>
        </div>

        <div class="col-6 col-md-2">
            <select name="category" class="form-select" onchange="this.form.submit()">
                <option value="">All Categories</option>
                <option value="uncategorized" {{ ($filters['category'] ?? '') === 'uncategorized' ? 'selected' : '' }}>
                    Uncategorized
                </option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) ($filters['category'] ?? '') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <select name="tag" class="form-select" onchange="this.form.submit()">
                <option value="">All Tags</option>
                @foreach ($tags as $tag)
                    <option value="{{ $tag->id }}" {{ (string) ($filters['tag'] ?? '') === (string) $tag->id ? 'selected' : '' }}>
                        #{{ $tag->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-md-2">
            <select name="sort" class="form-select" onchange="this.form.submit()">
                <option value="newest" {{ ($filters['sort'] ?? 'newest') === 'newest' ? 'selected' : '' }}>Newest First</option>
                <option value="oldest" {{ ($filters['sort'] ?? '') === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                <option value="updated" {{ ($filters['sort'] ?? '') === 'updated' ? 'selected' : '' }}>Recently Updated</option>
            </select>
        </div>

        <div class="col-6 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-dark flex-grow-1 rounded-3">Filter</button>
            @if (!empty($filters['search']) || !empty($filters['category']) || !empty($filters['tag']) || (($filters['sort'] ?? 'newest') !== 'newest'))
                <a href="{{ $action }}" class="btn btn-light border rounded-3" title="Reset filters">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </div>
</form>
