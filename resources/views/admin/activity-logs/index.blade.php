
@extends('layouts.admin')

@section('title', 'Activity Logs')
@section('page-heading', 'ADMIN ACTIVITY LOGS')

@section('content')

<style>
    .activity-page {
        color: #263b38;
    }

    .activity-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .activity-header h4 {
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #123f39;
    }

    .activity-header p {
        color: #71817d;
        font-size: 13px;
        margin: 0;
    }

    .activity-card {
        background: #fff;
        border: 1px solid #e4ebe8;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0, 45, 39, .04);
        margin-bottom: 20px;
    }

    .activity-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #edf1ef;
    }

    .activity-card-header h5 {
        font-size: 15px;
        font-weight: 700;
        color: #174b42;
        margin: 0;
    }

    .activity-card-body {
        padding: 20px;
    }

    .activity-page .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #53645f;
        margin-bottom: 6px;
    }

    .activity-page .form-control,
    .activity-page .form-select {
        font-size: 13px;
        min-height: 39px;
        border-color: #dce5e1;
    }

    .activity-page .form-control:focus,
    .activity-page .form-select:focus {
        border-color: #087779;
        box-shadow: 0 0 0 3px rgba(8, 119, 121, .10);
    }

    .activity-table {
        margin: 0;
        min-width: 850px;
    }

    .activity-table thead th {
        background: #f3f7f5;
        color: #48605a;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 13px 15px;
        white-space: nowrap;
        border-bottom: 1px solid #e3ebe7;
    }

    .activity-table tbody td {
        padding: 14px 15px;
        font-size: 13px;
        color: #43534f;
        vertical-align: middle;
        border-color: #edf1ef;
    }

    .activity-table tbody tr:hover {
        background: #f9fbfa;
    }

    .activity-user {
        font-weight: 700;
        color: #174b42;
    }

    .activity-description {
        max-width: 330px;
        line-height: 1.5;
    }

    .activity-module {
        display: inline-block;
        background: #eaf4f1;
        color: #176052;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .activity-action {
        font-weight: 600;
        color: #344d46;
    }

    .activity-date {
        white-space: nowrap;
        color: #64756f;
        font-size: 12px;
    }

    .activity-empty {
        padding: 45px 20px !important;
        text-align: center;
        color: #82908b !important;
    }

    .activity-empty i {
        display: block;
        font-size: 30px;
        margin-bottom: 10px;
    }

    .activity-pagination {
        padding: 15px 20px;
        border-top: 1px solid #edf1ef;
    }

    .activity-pagination .pagination {
        margin-bottom: 0;
    }

    .activity-pagination .page-link {
        color: #176052;
        font-size: 12px;
    }

    .activity-pagination .active .page-link {
        background: #07564e;
        border-color: #07564e;
        color: #fff;
    }

    @media (max-width: 768px) {
        .activity-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .activity-card-body {
            padding: 15px;
        }
    }
</style>

<div class="activity-page">

    {{-- PAGE INTRODUCTION --}}
    <div class="activity-header">
        <div>
            <h4>Activity and Audit Trail</h4>
            <p>
                Monitor and review actions performed within the MGB Online Application Portal.
            </p>
        </div>
    </div>

    {{-- FILTERS --}}
    <div class="activity-card">

        <div class="activity-card-header">
            <h5>
                <i class="bi bi-funnel me-2"></i>
                Search and Filter Activities
            </h5>
        </div>

        <div class="activity-card-body">

            <form method="GET" action="{{ route('admin.activity-logs.index') }}">

                <div class="row g-3">

                    <div class="col-lg-4 col-md-6">
                        <label class="form-label">Search Activities</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search administrator or activity..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label">Module</label>
                        <select name="module" class="form-select">
                            <option value="">All Modules</option>

                            @foreach ($modules as $module)
                                <option value="{{ $module }}"
                                    {{ request('module') === $module ? 'selected' : '' }}>
                                    {{ $module }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label">Action</label>
                        <select name="action" class="form-select">
                            <option value="">All Actions</option>

                            @foreach ($actions as $action)
                                <option value="{{ $action }}"
                                    {{ request('action') === $action ? 'selected' : '' }}>
                                    {{ $action }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label">Date From</label>
                        <input
                            type="date"
                            name="date_from"
                            class="form-control"
                            value="{{ request('date_from') }}"
                        >
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label">Date To</label>
                        <input
                            type="date"
                            name="date_to"
                            class="form-control"
                            value="{{ request('date_to') }}"
                        >
                    </div>

                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">

                    <button type="submit" class="btn btn-success btn-sm px-4">
                        <i class="bi bi-search me-1"></i>
                        Apply Filters
                    </button>

                    <a href="{{ route('admin.activity-logs.index') }}"
                       class="btn btn-outline-secondary btn-sm px-4">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>

                </div>

            </form>

        </div>
    </div>

    {{-- ACTIVITY TABLE --}}
    <div class="activity-card">

        <div class="activity-card-header d-flex justify-content-between align-items-center">
            <h5>
                <i class="bi bi-clock-history me-2"></i>
                Recorded Activities
            </h5>

            <span class="text-muted small">
                {{ $activityLogs->total() }} record(s)
            </span>
        </div>

        <div class="table-responsive">

            <table class="table activity-table">

                <thead>
                    <tr>
                        <th>Administrator / User</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>Description</th>
                        <th>IP Address</th>
                        <th>Date and Time</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($activityLogs as $log)

                        <tr>

                            <td>
                                <div class="activity-user">
                                    {{ $log->user_name ?? 'Unknown User' }}
                                </div>
                            </td>

                            <td>
                                <span class="activity-action">
                                    {{ $log->action }}
                                </span>
                            </td>

                            <td>
                                <span class="activity-module">
                                    {{ $log->module }}
                                </span>
                            </td>

                            <td>
                                <div class="activity-description">
                                    {{ $log->description }}
                                </div>
                            </td>

                            <td>
                                <span class="text-muted">
                                    {{ $log->ip_address ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <div class="activity-date">
                                    {{ $log->created_at->format('M d, Y') }}
                                    <br>
                                    {{ $log->created_at->format('h:i A') }}
                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="activity-empty">
                                <i class="bi bi-journal-x"></i>
                                <strong>No activity records found.</strong>
                                <div class="small mt-1">
                                    Try changing your search or filter criteria.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if ($activityLogs->hasPages())
            <div class="activity-pagination">
                {{ $activityLogs->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
