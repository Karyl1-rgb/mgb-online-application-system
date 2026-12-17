
@extends('layouts.admin')

@section('title', 'Accepted Applicants')
@section('page-heading', 'ACCEPTED APPLICANTS')

@section('content')

<div class="container-fluid py-4">

    {{-- Page Description --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Applicant Management</h4>
        <p class="text-muted mb-0">
            View and manage applicants whose applications have been accepted.
        </p>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Accepted Applicants Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-person-check me-2"></i>
                        Accepted Applicants
                    </h5>
                    <small class="text-muted">
                        Total accepted applicants: {{ $applicants->total() }}
                    </small>
                </div>

                <form action="{{ route('admin.applicants.index') }}"
                      method="GET"
                      class="d-flex gap-2">

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search applicant..."
                           value="{{ request('search') }}">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                        Search
                    </button>

                    @if(request('search'))
                        <a href="{{ route('admin.applicants.index') }}"
                           class="btn btn-outline-secondary">
                            Clear
                        </a>
                    @endif

                </form>

            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Tracking Number</th>
                            <th>Applicant Name</th>
                            <th>Email Address</th>
                            <th>Position Applied For</th>
                            <th>Date Accepted</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($applicants as $applicant)

                            <tr>
                                <td class="ps-4">
                                    {{ $applicants->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>{{ $applicant->tracking_number }}</strong>
                                </td>

                                <td>
                                    {{ $applicant->first_name }}
                                    {{ $applicant->middle_name }}
                                    {{ $applicant->last_name }}
                                </td>

                                <td>{{ $applicant->email }}</td>

                                <td>
                                    {{ $applicant->jobPosting->position->title
                                        ?? $applicant->jobPosting->title
                                        ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $applicant->updated_at->format('M d, Y') }}
                                </td>

                                <td>
                                    <span class="badge bg-success">
                                        Accepted
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if (auth()->user()->hasPermissionTo('applications.view'))
                                        <a href="{{ route('admin.applications.show', $applicant->id) }}"
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye me-1"></i>
                                            View Details
                                        </a>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5">

                                    <i class="bi bi-person-x fs-1 text-muted"></i>

                                    <h6 class="fw-bold mt-3">
                                        No Accepted Applicants Found
                                    </h6>

                                    <p class="text-muted mb-0">
                                        Applicants will appear here once their
                                        application status is changed to Accepted.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Pagination --}}
        @if($applicants->hasPages())
            <div class="card-footer bg-white">
                {{ $applicants->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
