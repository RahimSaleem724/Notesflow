@extends('layouts.guest')

@section('title', 'Sign In — NotesFlow')

@section('content')
<h2 class="h5 fw-bold mb-1">Welcome back</h2>
<p class="text-muted small mb-4">Sign in to access your private notes workspace.</p>

<form method="POST" action="{{ route('login') }}" data-loading>
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label small fw-medium">Email address</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
               class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label for="password" class="form-label small fw-medium mb-0">Password</label>
            <a href="{{ route('password.request') }}" class="small text-decoration-none">Forgot password?</a>
        </div>
        <input id="password" type="password" name="password" required autocomplete="current-password"
               class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
        <label class="form-check-label small text-muted" for="remember">
            Keep me signed in
        </label>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2 fw-medium rounded-3" data-loading-text="Signing in...">
        Sign In
    </button>
</form>

<p class="text-center text-muted small mt-4 mb-0">
    Don't have an account?
    <a href="{{ route('register') }}" class="fw-medium text-decoration-none">Create one</a>
</p>
@endsection
