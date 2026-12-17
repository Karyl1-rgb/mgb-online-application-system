@extends('layouts.admin')

@section('title', 'Change Password')
@section('page-heading', 'PROFILE MANAGEMENT')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('admin.profile.index') }}" class="text-decoration-none text-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to My Profile
        </a>
        <h4 class="fw-bold mt-3 mb-1">Change Password</h4>
        <p class="text-muted mb-0">Confirm your current password before setting a new one.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.profile.password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="currentPassword" class="form-label fw-semibold">Current Password</label>
                    <input
                        type="password"
                        id="currentPassword"
                        name="current_password"
                        class="form-control @error('current_password') is-invalid @enderror"
                        autocomplete="current-password"
                        required
                    >
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="newPassword" class="form-label fw-semibold">New Password</label>
                        <input
                            type="password"
                            id="newPassword"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            autocomplete="new-password"
                            required
                        >
                        <div class="form-text">
                            Use at least 12 characters with uppercase, lowercase, a number, and a symbol.
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="newPasswordConfirmation" class="form-label fw-semibold">
                            Confirm New Password
                        </label>
                        <input
                            type="password"
                            id="newPasswordConfirmation"
                            name="password_confirmation"
                            class="form-control"
                            autocomplete="new-password"
                            required
                        >
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-shield-lock me-1"></i>Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
