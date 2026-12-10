<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NotesFlow')</title>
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
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ asset('assests/NotesFlow Gradient Note Logo.png') }}"
                         alt="NotesFlow Logo"
                         style="width: 40px; height: 40px; object-fit: contain; border-radius: 10px;">
                    <div>
                        <div class="fw-bold fs-5 lh-1">NotesFlow</div>
                        <small class="text-muted">Personal Notes Workspace</small>
                    </div>
                </div>
                <button type="button" class="btn btn-light border btn-sm rounded-3 px-2 py-1" data-theme-toggle title="Toggle dark mode" aria-label="Toggle dark mode">
                    <i class="bi bi-moon-stars"></i>
                </button>
            </div>

            @if (session('status'))
                <div class="alert alert-success py-2 px-3 small" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
