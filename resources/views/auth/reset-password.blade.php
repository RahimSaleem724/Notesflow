@extends('layouts.guest')

@section('title', 'Set New Password — NotesFlow')

@section('content')
<h2 class="h5 fw-bold mb-1">Set a new password</h2>
<p class="text-muted small mb-4">Choose a strong password for your account.</p>

<form method="POST" action="{{ route('password.update') }}" data-loading>
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div class="mb-3">
        <label for="email" class="form-label small fw-medium">Email address</label>
        <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required
               class="form-control @error('email') is-invalid @enderror">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label small fw-medium">New password</label>
        <input id="password" type="password" name="password" required autocomplete="new-password"
               class="form-control @error('password') is-invalid @enderror" placeholder="Minimum 8 characters">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label small fw-medium">Confirm new password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
               class="form-control" placeholder="Re-enter new password">
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2 fw-medium rounded-3" data-loading-text="Resetting...">
        Reset Password
    </button>
</form>
@endsection
