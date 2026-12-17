
@extends('layouts.app')

@section('title', 'Application Form')

@section('content')
<div class="container py-5">

    <a href="{{ route('public.job-postings.show', $jobPosting->slug) }}"
       class="btn btn-outline-secondary mb-4">
        ← Back to Job Details
    </a>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4 p-md-5">

            <h2 class="fw-bold">Job Application Form</h2>

            <p class="text-muted">
                Applying for: <strong>{{ $jobPosting->title }}</strong>
            </p>

            <hr>

            <h5 class="fw-bold mb-3">Personal Information</h5>

            <form>
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">First Name</label>
                        <input type="text" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Middle Name</label>
                        <input type="text" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Last Name</label>
                        <input type="text" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact Number</label>
                        <input type="text" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Birthday</label>
                        <input type="date" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Sex</label>
                        <select class="form-select" required>
                            <option value="">Select</option>
                            <option>Male</option>
                            <option>Female</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Civil Status</label>
                        <select class="form-select" required>
                            <option value="">Select</option>
                            <option>Single</option>
                            <option>Married</option>
                            <option>Widowed</option>
                            <option>Separated</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Complete Address</label>
                        <textarea class="form-control" rows="2" required></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Degree / Course</label>
                        <input type="text" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Year Graduated</label>
                        <input type="number" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Eligibility</label>
                        <input type="text" class="form-control">
                    </div>

                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Job Qualifications</h5>

                @forelse($jobPosting->qualifications as $qualification)
                    <div class="mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        {{ $qualification->name }}
                    </div>
                @empty
                    <p class="text-muted">No qualifications specified.</p>
                @endforelse

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Required Documents</h5>

                @forelse($jobPosting->requirements as $requirement)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            {{ $requirement->name }}

                            @if($requirement->is_required)
                                <span class="text-danger">*</span>
                            @else
                                <span class="text-muted">(Optional)</span>
                            @endif
                        </label>

                        <input type="file" class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png">

                        <small class="text-muted">
                            Accepted formats: PDF, JPG, PNG
                        </small>
                    </div>
                @empty
                    <p class="text-muted">No documents specified.</p>
                @endforelse

                <hr class="my-4">

                <div class="text-end">
                    <button type="button" class="btn btn-primary btn-lg" disabled>
                        Submit Application
                    </button>
                    <p class="text-muted small mt-2">
                        Submission functionality will be added in the next step.
                    </p>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
