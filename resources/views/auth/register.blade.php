@extends('layouts.guest')

@section('title', 'Create Account — NotesFlow')

@section('content')
<h2 class="h5 fw-bold mb-1">Create your workspace</h2>
<p class="text-muted small mb-4">Organize your thoughts, tasks, and ideas in one place.</p>

<form method="POST" action="{{ route('register') }}" data-loading>
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label small fw-medium">Full name</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
               class="form-control @error('name') is-invalid @enderror" placeholder="John Doe">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label small fw-medium">Email address</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
               class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label small fw-medium">Password</label>
        <input id="password" type="password" name="password" required autocomplete="new-password"
               class="form-control @error('password') is-invalid @enderror" placeholder="Minimum 8 characters">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label small fw-medium">Confirm password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
               class="form-control" placeholder="Re-enter your password">
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2 fw-medium rounded-3" data-loading-text="Creating account...">
        Create Account
    </button>
</form>

<p class="text-center text-muted small mt-4 mb-0">
    Already have an account?
    <a href="{{ route('login') }}" class="fw-medium text-decoration-none">Sign in</a>
</p>
@endsection
