@extends('layouts.admin')

@section('title', 'Admin Accounts')
@section('page-heading', 'PROFILE MANAGEMENT')

@section('content')
@php
    $currentUser = auth()->user();
    $isSuperAdmin = $currentUser->isSuperAdmin();
    $canCreateAccounts = $currentUser->hasPermissionTo('admin-accounts.create');
    $canEditAccounts = $currentUser->hasPermissionTo('admin-accounts.edit');
    $canDeleteAccounts = $currentUser->hasPermissionTo('admin-accounts.delete');
    $canCustomizePermissions = $isSuperAdmin && !$editingAdmin?->isSuperAdmin();
    $editingRole = $editingAdmin?->roles->first();
    $selectedPermissions = old(
        'permissions',
        $editingAdmin && !$editingAdmin->isSuperAdmin()
            ? $editingAdmin->permissions->pluck('id')->all()
            : []
    );
@endphp

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Users &amp; Permissions</h4>
            <p class="text-muted mb-0">
                Create administrator accounts, assign roles, and manage access.
            </p>
        </div>
        @if ($currentUser->hasPermissionTo('profile.manage'))
            <a href="{{ route('admin.profile.index') }}" class="btn btn-outline-success">
                <i class="bi bi-person-circle me-2"></i>My Profile
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Administrator Accounts</div>
                    <h3 class="fw-bold mb-0">{{ $adminCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Active Accounts</div>
                    <h3 class="fw-bold mb-0">{{ $activeAdminCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Available Roles</div>
                    <h3 class="fw-bold mb-0">{{ $roles->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    @if ($canCreateAccounts || $editingAdmin)
        <div class="card border-0 shadow-sm mb-4" id="account-form">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-person-plus me-2 text-success"></i>
                    {{ $editingAdmin ? 'Edit Administrator' : 'Add Administrator' }}
                </h5>
            </div>
            <div class="card-body">
                <form
                    action="{{ $editingAdmin
                        ? route('admin.accounts.update', $editingAdmin)
                        : route('admin.accounts.store') }}"
                    method="POST"
                >
                    @csrf
                    @if ($editingAdmin)
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="adminName" class="form-label fw-semibold">Full Name</label>
                            <input
                                type="text"
                                id="adminName"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $editingAdmin?->name) }}"
                                autocomplete="name"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="adminEmail" class="form-label fw-semibold">Email Address</label>
                            <input
                                type="email"
                                id="adminEmail"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $editingAdmin?->email) }}"
                                autocomplete="email"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="adminPassword" class="form-label fw-semibold">
                                {{ $editingAdmin ? 'New Password (optional)' : 'Password' }}
                            </label>
                            <input
                                type="password"
                                id="adminPassword"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                autocomplete="new-password"
                                {{ $editingAdmin ? '' : 'required' }}
                            >
                            <div class="form-text">
                                Use at least 12 characters with uppercase, lowercase, a number, and a symbol.
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="adminPasswordConfirmation" class="form-label fw-semibold">
                                Confirm Password
                            </label>
                            <input
                                type="password"
                                id="adminPasswordConfirmation"
                                name="password_confirmation"
                                class="form-control"
                                autocomplete="new-password"
                                {{ $editingAdmin ? '' : 'required' }}
                            >
                        </div>

                        <div class="col-md-6">
                            <label for="adminRole" class="form-label fw-semibold">Role</label>
                            @if ($editingAdmin?->isSuperAdmin())
                                <input
                                    type="hidden"
                                    name="role_id"
                                    value="{{ $editingAdmin->roles->firstWhere('name', 'Super Admin')->id }}"
                                >
                                <input type="text" id="adminRole" class="form-control" value="Super Admin" disabled>
                                <div class="form-text">The protected Super Admin role cannot be changed.</div>
                            @else
                                <select
                                    id="adminRole"
                                    name="role_id"
                                    class="form-select @error('role_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Choose a role</option>
                                    @foreach ($assignableRoles as $role)
                                        <option
                                            value="{{ $role->id }}"
                                            {{ (string) old('role_id', $editingRole?->id) === (string) $role->id ? 'selected' : '' }}
                                        >
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('role_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>
                    </div>

                    @if ($canCustomizePermissions)
                        <hr class="my-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <h6 class="fw-bold mb-1">Additional User Permissions</h6>
                                <p class="text-muted small mb-0">
                                    These permissions are added to the selected role's access.
                                </p>
                            </div>
                        </div>
                        <div class="row g-3">
                            @foreach ($permissions as $module => $modulePermissions)
                                <div class="col-12">
                                    <h6 class="text-success fw-semibold mb-2">{{ $module }}</h6>
                                    <div class="row g-2">
                                        @foreach ($modulePermissions as $permission)
                                            <div class="col-md-6 col-lg-4">
                                                <div class="form-check">
                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="{{ $permission->id }}"
                                                        id="accountPermission{{ $permission->id }}"
                                                        {{ in_array($permission->id, $selectedPermissions) ? 'checked' : '' }}
                                                    >
                                                    <label
                                                        class="form-check-label"
                                                        for="accountPermission{{ $permission->id }}"
                                                    >
                                                        {{ $permission->display_name }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info mt-4 mb-0">
                            @if ($editingAdmin?->isSuperAdmin())
                                Super Admin access is protected and cannot be customized per account.
                            @else
                                Individual permissions are managed by a Super Admin. The selected role's permissions will apply.
                            @endif
                        </div>
                    @endif

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        @if ($editingAdmin)
                            <a href="{{ route('admin.accounts.index') }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        @endif
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-lg me-1"></i>
                            {{ $editingAdmin ? 'Save Account Changes' : 'Create Admin Account' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Registered Administrators</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email Address</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Date Created</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($admins as $admin)
                            @php
                                $isProtectedAdmin = $admin->roles->contains('name', 'Super Admin');
                                $isCurrentAdmin = $currentUser->is($admin);
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $admin->name }}</td>
                                <td>{{ $admin->email }}</td>
                                <td>
                                    @forelse ($admin->roles as $role)
                                        <span class="badge role-badge">{{ $role->name }}</span>
                                    @empty
                                        <span class="badge bg-secondary">Not Assigned</span>
                                    @endforelse
                                </td>
                                <td>
                                    <span class="badge {{ $admin->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $admin->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $admin->created_at?->format('M d, Y') ?? 'N/A' }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        @if ($canEditAccounts && (!$isProtectedAdmin || $isSuperAdmin))
                                            <a
                                                href="{{ route('admin.accounts.edit', $admin) }}"
                                                class="btn btn-sm btn-outline-primary"
                                                title="Edit account"
                                            >
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            @if (!$isProtectedAdmin && !$isCurrentAdmin)
                                                <form
                                                    action="{{ route('admin.accounts.toggle-status', $admin) }}"
                                                    method="POST"
                                                >
                                                    @csrf
                                                    @method('PATCH')
                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm {{ $admin->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                                        title="{{ $admin->is_active ? 'Deactivate account' : 'Activate account' }}"
                                                    >
                                                        <i class="bi {{ $admin->is_active ? 'bi-person-dash' : 'bi-person-check' }}"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endif

                                        @if ($canDeleteAccounts
                                            && !$isProtectedAdmin
                                            && !$isCurrentAdmin)
                                            <form
                                                action="{{ route('admin.accounts.destroy', $admin) }}"
                                                method="POST"
                                                onsubmit="return confirm('Permanently delete this administrator account?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete account">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif

                                        @if (($isProtectedAdmin || $isCurrentAdmin) && !$canEditAccounts)
                                            <span class="text-muted small">Protected</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No admin accounts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $admins->links() }}
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-1">Role Permission Matrix</h5>
            <p class="text-muted small mb-0">
                Changes apply to every active user assigned to each role.
            </p>
        </div>
        <div class="card-body">
            @if ($isSuperAdmin)
                <form action="{{ route('admin.accounts.permissions.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    @foreach ($roles->where('is_protected', false) as $role)
                        <input type="hidden" name="role_ids[]" value="{{ $role->id }}">
                    @endforeach
            @endif
                    <div class="table-responsive permission-matrix">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="permission-name-column">Permissions</th>
                                    @foreach ($roles as $role)
                                        <th class="text-center">{{ $role->name }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permissions as $module => $modulePermissions)
                                    <tr class="table-secondary">
                                        <th colspan="{{ $roles->count() + 1 }}">{{ $module }}</th>
                                    </tr>
                                    @foreach ($modulePermissions as $permission)
                                        <tr>
                                            <td>
                                                <span class="fw-semibold">{{ $permission->display_name }}</span>
                                                <small class="d-block text-muted">{{ $permission->name }}</small>
                                            </td>
                                            @foreach ($roles as $role)
                                                <td class="text-center">
                                                    <div class="form-check form-switch d-inline-flex m-0">
                                                        <input
                                                            class="form-check-input permission-toggle"
                                                            type="checkbox"
                                                            role="switch"
                                                            aria-label="{{ $permission->display_name }} for {{ $role->name }}"
                                                            @checked($role->permissions->contains('id', $permission->id))
                                                            @disabled($role->is_protected || !$isSuperAdmin)
                                                            @if (!$role->is_protected)
                                                                name="permissions[{{ $role->id }}][]"
                                                                value="{{ $permission->id }}"
                                                            @endif
                                                        >
                                                    </div>
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
            @if ($isSuperAdmin)
                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-1"></i>Save Permission Changes
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
