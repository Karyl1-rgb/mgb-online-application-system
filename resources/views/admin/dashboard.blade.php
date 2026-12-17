
@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-heading', 'ADMIN DASHBOARD')

@section('content')
    <div class="content-header">
        <h4>APPLICATION</h4>

        <div class="header-actions">
            <button class="icon-button" title="Notifications">
                <i class="bi bi-bell-fill"></i>
                <span class="notification-dot"></span>
            </button>

            @if (auth()->user()->hasPermissionTo('profile.manage'))
                <a href="{{ route('admin.profile.index') }}" class="icon-button" title="Admin Profile">
                    <i class="bi bi-person-circle"></i>
                </a>
            @endif
        </div>
    </div>

    {{-- Dashboard Statistics --}}
    <div class="dashboard-cards">

        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div class="card-info">
                <p>Total Applications</p>
                <h3>{{ $totalApplications }}</h3>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div class="card-info">
                <p>Pending</p>
                <h3>{{ $pendingApplications }}</h3>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="card-info">
                <p>Approved</p>
                <h3>{{ $acceptedApplications }}</h3>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-briefcase"></i>
            </div>
            <div class="card-info">
                <p>Available Positions</p>
                <h3>{{ $availablePositions }}</h3>
            </div>
        </div>

    </div>

    {{-- Application List --}}
    <section class="application-section">

        <div class="table-toolbar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text"
                       placeholder="Search applicant name"
                       disabled
                       title="Search will be connected in the Application Management page">
            </div>

            <select class="filter-select" disabled>
                <option value="">All Positions</option>
            </select>

            <select class="filter-select" disabled>
                <option value="">All Statuses</option>
            </select>

            @if (auth()->user()->hasPermissionTo('applications.view'))
                <a href="{{ route('admin.applications.index') }}"
                   class="export-button text-decoration-none">
                    <i class="bi bi-eye"></i> View All
                </a>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table application-table">

                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Position</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($applications as $application)

                        <tr>
                            <td>
                                <strong>
                                    {{ $application->first_name }}
                                    {{ $application->middle_name }}
                                    {{ $application->last_name }}
                                </strong>
                                <br>
                                <small class="text-muted">
                                    {{ $application->email }}
                                </small>
                            </td>

                            <td>
                                {{ $application->jobPosting->position->title
                                    ?? $application->jobPosting->title
                                    ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $application->created_at->format('M d, Y') }}
                            </td>

                            <td>
                                <span class="badge bg-secondary">
                                    {{ $application->status }}
                                </span>
                            </td>

                            <td>
                                @if (auth()->user()->hasPermissionTo('applications.view'))
                                    <a href="{{ route('admin.applications.show', $application->id) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-table">
                                <i class="bi bi-inbox"></i>
                                <p>No applications found.</p>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

    </section>
@endsection
