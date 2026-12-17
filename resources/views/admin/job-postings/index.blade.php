
@extends('layouts.admin')

@section('title', 'Job Posting Management')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Job Posting Management</h2>
            <p class="text-muted mb-0">Manage and publish available hiring announcements.</p>
        </div>

        @if (auth()->user()->hasPermissionTo('job-postings.create'))
            <a href="{{ route('admin.job-postings.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Create Hiring
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Job Title</th>
                            <th>Position</th>
                            <th>Assignment</th>
                            <th>Vacancies</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($jobPostings as $job)
                            <tr>
                                <td>{{ $jobPostings->firstItem() + $loop->index }}</td>

                                <td>
                                    <span class="fw-semibold">{{ $job->title }}</span>
                                </td>

                                <td>{{ $job->position->title ?? 'N/A' }}</td>

                                <td>{{ $job->place_of_assignment }}</td>

                                <td>{{ $job->number_of_vacancies }}</td>

                                <td>
                                    {{ $job->application_deadline
                                        ? $job->application_deadline->format('M d, Y')
                                        : 'N/A' }}
                                </td>

                                <td>
                                    @if($job->status === 'Published')
                                        <span class="badge bg-success">Published</span>
                                    @elseif($job->status === 'Closed')
                                        <span class="badge bg-secondary">Closed</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Draft</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if (auth()->user()->hasPermissionTo('job-postings.edit'))
                                        <a href="{{ route('admin.job-postings.edit', $job->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    @endif

                                    @if (auth()->user()->hasPermissionTo('job-postings.delete'))
                                        <form action="{{ route('admin.job-postings.destroy', $job->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this hiring announcement?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-briefcase fs-1 text-muted"></i>
                                    <h6 class="mt-3 fw-semibold">No Hiring Announcements Yet</h6>
                                    <p class="text-muted mb-3">
                                        Start by creating your first hiring announcement.
                                    </p>
                                    @if (auth()->user()->hasPermissionTo('job-postings.create'))
                                        <a href="{{ route('admin.job-postings.create') }}"
                                           class="btn btn-primary btn-sm">
                                            Create Hiring
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $jobPostings->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
