<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — NotesFlow</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/png" href="{{ asset('assests/NotesFlow Gradient Note Logo.png') }}">
    <script>
        (function () {
            const t = localStorage.getItem('notesflow_theme') || 'light';
            document.documentElement.setAttribute('data-theme', t);
            document.documentElement.setAttribute('data-bs-theme', t);
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="app-shell">
        {{-- Desktop Sidebar --}}
        <aside class="app-sidebar d-none d-lg-flex">
            @include('partials.sidebar-nav')
        </aside>

        {{-- Mobile Offcanvas Sidebar --}}
        <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="width: 270px;">
            <div class="offcanvas-body p-3">
                @include('partials.sidebar-nav')
            </div>
        </div>

        {{-- Main Content Area --}}
        <div class="app-main">
            <header class="app-topbar d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-light btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Toggle menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h1 class="h5 mb-0 fw-semibold">@yield('page_title', 'Dashboard')</h1>
                </div>

                <div class="d-flex align-items-center gap-2">
                    @yield('topbar_actions')
                    <button type="button" class="btn btn-light border btn-sm rounded-3 px-2 py-2" data-theme-toggle title="Toggle dark mode" aria-label="Toggle dark mode">
                        <i class="bi bi-moon-stars"></i>
                    </button>
                    <a href="{{ route('notes.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 rounded-3 px-3 py-2">
                        <i class="bi bi-plus-lg"></i>
                        <span class="d-none d-sm-inline">Create Note</span>
                    </a>
                </div>
            </header>

            <main class="app-content flex-grow-1">
                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4" role="alert">
                        <div class="fw-semibold small mb-1"><i class="bi bi-exclamation-triangle me-1"></i>Please fix the following errors:</div>
                        <ul class="mb-0 small ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    @if (session('toast'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                window.showToast(@json(session('toast')), 'success');
            });
        </script>
    @endif

    @if (session('error_toast'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                window.showToast(@json(session('error_toast')), 'error');
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>
