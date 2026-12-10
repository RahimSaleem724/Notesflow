@extends('layouts.guest')

@section('title', 'Forgot Password — NotesFlow')

@section('content')
<h2 class="h5 fw-bold mb-1">Reset your password</h2>
<p class="text-muted small mb-4">Enter your email address and we'll send you a password reset link.</p>

<form method="POST" action="{{ route('password.email') }}" data-loading>
    @csrf

    <div class="mb-4">
        <label for="email" class="form-label small fw-medium">Email address</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
               class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2 fw-medium rounded-3" data-loading-text="Sending link...">
        Send Reset Link
    </button>
</form>

<p class="text-center text-muted small mt-4 mb-0">
    Remembered your password?
    <a href="{{ route('login') }}" class="fw-medium text-decoration-none">Back to sign in</a>
</p>
@endsection
