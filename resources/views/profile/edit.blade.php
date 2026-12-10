@extends('layouts.app')

@section('title', 'Profile Settings')
@section('page_title', 'Profile Settings')

@section('content')
    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="panel-card p-4">
                <h2 class="h6 fw-bold mb-1">Profile Information</h2>
                <p class="text-muted small mb-4">Update your account's display name and email address.</p>

                <form method="POST" action="{{ route('profile.update') }}" data-loading>
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-medium">Full Name</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $user->name) }}"
                               required
                               class="form-control @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label small fw-medium">Email Address</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email', $user->email) }}"
                               required
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary rounded-3 px-4" data-loading-text="Saving...">
                        Save Profile
                    </button>
                </form>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="panel-card p-4">
                <h2 class="h6 fw-bold mb-1">Change Password</h2>
                <p class="text-muted small mb-4">Use a strong, unique password to keep your notes secure.</p>

                <form method="POST" action="{{ route('profile.password') }}" data-loading>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-medium">Current Password</label>
                        <input type="password"
                               id="current_password"
                               name="current_password"
                               required
                               class="form-control @error('current_password') is-invalid @enderror">
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-medium">New Password</label>
                        <input type="password"
                               id="password"
                               name="password"
                               required
                               class="form-control @error('password') is-invalid @enderror">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-medium">Confirm New Password</label>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               required
                               class="form-control">
                    </div>

                    <button type="submit" class="btn btn-dark rounded-3 px-4" data-loading-text="Updating...">
                        Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
