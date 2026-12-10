<div class="d-flex flex-column h-100">
    <div class="d-flex align-items-center gap-2 px-2 mb-4">
        <img src="{{ asset('assests/NotesFlow Gradient Note Logo.png') }}"
             alt="NotesFlow Logo"
             style="width: 38px; height: 38px; object-fit: contain; border-radius: 10px;">
        <div>
            <div class="fw-bold fs-6 lh-1">NotesFlow</div>
            <small class="text-muted" style="font-size: 0.72rem;">Private Workspace</small>
        </div>
    </div>

    <div class="mb-3 px-1">
        <a href="{{ route('notes.create') }}" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2 rounded-3 py-2 fw-medium">
            <i class="bi bi-plus-lg"></i>
            <span>New Note</span>
        </a>
    </div>

    <nav class="flex-grow-1 overflow-auto">
        <div class="sidebar-section-label">Workspace</div>
        <a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('notes.index') }}" class="sidebar-nav-link {{ request()->routeIs('notes.index') || request()->routeIs('notes.create') || request()->routeIs('notes.edit') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i>
            <span>All Notes</span>
        </a>
        <a href="{{ route('notes.favorites') }}" class="sidebar-nav-link {{ request()->routeIs('notes.favorites') ? 'active' : '' }}">
            <i class="bi bi-star"></i>
            <span>Favorites</span>
        </a>
        <a href="{{ route('notes.archive') }}" class="sidebar-nav-link {{ request()->routeIs('notes.archive') ? 'active' : '' }}">
            <i class="bi bi-archive"></i>
            <span>Archive</span>
        </a>
        <a href="{{ route('notes.trash') }}" class="sidebar-nav-link {{ request()->routeIs('notes.trash') ? 'active' : '' }}">
            <i class="bi bi-trash3"></i>
            <span>Trash</span>
        </a>

        <div class="sidebar-section-label mt-2">Organize</div>
        <a href="{{ route('categories.index') }}" class="sidebar-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-folder2"></i>
            <span>Categories</span>
        </a>
        <a href="{{ route('tags.index') }}" class="sidebar-nav-link {{ request()->routeIs('tags.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i>
            <span>Tags</span>
        </a>

        <div class="sidebar-section-label mt-2">Account</div>
        <a href="{{ route('profile.edit') }}" class="sidebar-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i>
            <span>Profile Settings</span>
        </a>
    </nav>

    <div class="pt-3 mt-3 border-top">
        <div class="d-flex align-items-center gap-2 px-2 mb-2">
            <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-semibold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.85rem;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-grow-1">
                <div class="fw-semibold text-truncate small">{{ auth()->user()->name }}</div>
                <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ auth()->user()->email }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-light btn-sm w-100 text-start text-danger d-flex align-items-center gap-2 px-2 py-2 rounded-3">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>
