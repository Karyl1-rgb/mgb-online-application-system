@extends('layouts.admin')

@section('title', 'Profile Management')
@section('page-heading', 'PROFILE MANAGEMENT')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">My Profile</h4>
            <p class="text-muted mb-0">Update your account information and security settings.</p>
        </div>
        <a href="{{ route('admin.profile.password.edit') }}" class="btn btn-outline-success">
            <i class="bi bi-key me-2"></i>Change Password
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Personal Information</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="profileName" class="form-label fw-semibold">Name</label>
                        <input
                            type="text"
                            id="profileName"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', auth()->user()->name) }}"
                            autocomplete="name"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="profileEmail" class="form-label fw-semibold">Email Address</label>
                        <input
                            type="email"
                            id="profileEmail"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', auth()->user()->email) }}"
                            autocomplete="email"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i>Save Profile
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if (auth()->user()->hasPermissionTo('admin-accounts.view'))
        <div class="mt-4">
            <a href="{{ route('admin.accounts.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-people me-2"></i>Manage Administrator Accounts
            </a>
        </div>
    @endif
</div>
@endsection
