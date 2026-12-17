
@extends('layouts.admin')

@section('title', 'Edit Hiring Announcement')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <a href="{{ route('admin.job-postings.index') }}"
           class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Back to Job Postings
        </a>

        <h2 class="fw-bold mt-3 mb-1">Edit Hiring Announcement</h2>
        <p class="text-muted">Update the details of this hiring opportunity.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.job-postings.update', $jobPosting->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">1. Hiring Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Job Title *</label>
                        <input type="text"
                               name="title"
                               class="form-control"
                               value="{{ old('title', $jobPosting->title) }}"
                               placeholder="Enter hiring title"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Position *</label>
                        <select name="position_id" class="form-select" required>
                            <option value="">Select Position</option>

                            @foreach($positions as $position)
                                <option value="{{ $position->id }}"
                                    {{ old('position_id', $jobPosting->position_id) == $position->id ? 'selected' : '' }}>
                                    {{ $position->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Job Description</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Describe the job responsibilities and other information">{{ old('description', $jobPosting->description) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Place of Assignment *</label>
                        <input type="text"
                               name="place_of_assignment"
                               class="form-control"
                               value="{{ old('place_of_assignment', $jobPosting->place_of_assignment) }}"
                               placeholder="Enter assignment location"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Employment Type</label>
                        <select name="employment_type" class="form-select" required>
                            <option value="">Select Employment Type</option>

                            <option value="Plantilla"
                                {{ old('employment_type', $jobPosting->employment_type) == 'Plantilla' ? 'selected' : '' }}>
                                Plantilla
                            </option>

                            <option value="Contract of Service (COS)"
                                {{ old('employment_type', $jobPosting->employment_type) == 'Contract of Service (COS)' ? 'selected' : '' }}>
                                Contract of Service (COS)
                            </option>

                            <option value="Job Order"
                                {{ old('employment_type', $jobPosting->employment_type) == 'Job Order' ? 'selected' : '' }}>
                                Job Order (JO)
                            </option>

                            <option value="Temporary"
                                {{ old('employment_type', $jobPosting->employment_type) == 'Temporary' ? 'selected' : '' }}>
                                Temporary
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Number of Vacancies *</label>
                        <input type="number"
                               name="number_of_vacancies"
                               class="form-control"
                               min="1"
                               value="{{ old('number_of_vacancies', $jobPosting->number_of_vacancies) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Application Deadline *</label>
                        <input type="date"
                               name="application_deadline"
                               class="form-control"
                               value="{{ old('application_deadline', $jobPosting->application_deadline?->format('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Hiring Status *</label>
                        @if (auth()->user()->hasPermissionTo('job-postings.publish'))
                            <select name="status" class="form-select" required>
                                @foreach(['Draft', 'Published', 'Closed'] as $status)
                                    <option value="{{ $status }}"
                                        {{ old('status', $jobPosting->status) == $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <div class="form-control bg-light">{{ $jobPosting->status }}</div>
                        @endif

                        <small class="text-muted">
                            Published announcements will become visible on the public careers page.
                        </small>
                    </div>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">2. Required Qualifications</h5>
                <small class="text-muted">
                    Select the qualifications applicants must meet.
                </small>
            </div>

            <div class="card-body">
                @php
                    $selectedQualifications = old(
                        'qualifications',
                        $jobPosting->qualifications->pluck('id')->toArray()
                    );
                @endphp

                @forelse($qualifications as $qualification)
                    <div class="form-check border rounded p-3 mb-2">
                        <input class="form-check-input ms-0 me-2"
                               type="checkbox"
                               name="qualifications[]"
                               value="{{ $qualification->id }}"
                               id="qualification{{ $qualification->id }}"
                               {{ in_array($qualification->id, $selectedQualifications) ? 'checked' : '' }}>

                        <label class="form-check-label"
                               for="qualification{{ $qualification->id }}">
                            <strong>{{ $qualification->name }}</strong>

                            <span class="badge bg-light text-dark ms-2">
                                {{ $qualification->category }}
                            </span>

                            @if($qualification->description)
                                <div class="text-muted small mt-1">
                                    {{ $qualification->description }}
                                </div>
                            @endif
                        </label>
                    </div>
                @empty
                    <p class="text-muted mb-0">
                        No active qualifications found. Add qualifications first.
                    </p>
                @endforelse
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">3. Required Documents</h5>
                <small class="text-muted">
                    Select the documents applicants need to submit.
                </small>
            </div>

            <div class="card-body">
                @php
                    $selectedRequirements = old(
                        'requirements',
                        $jobPosting->requirements->pluck('id')->toArray()
                    );
                @endphp

                @forelse($requirements as $requirement)
                    <div class="form-check border rounded p-3 mb-2">
                        <input class="form-check-input ms-0 me-2"
                               type="checkbox"
                               name="requirements[]"
                               value="{{ $requirement->id }}"
                               id="requirement{{ $requirement->id }}"
                               {{ in_array($requirement->id, $selectedRequirements) ? 'checked' : '' }}>

                        <label class="form-check-label"
                               for="requirement{{ $requirement->id }}">
                            <strong>{{ $requirement->name }}</strong>

                            @if($requirement->submission_type === 'Required')
                                <span class="badge bg-danger ms-2">Required</span>
                            @elseif($requirement->submission_type === 'Required - Allow Later Submission')
                                <span class="badge bg-warning text-dark ms-2">
                                    Required - Allow Later Submission
                                </span>
                            @else
                                <span class="badge bg-secondary ms-2">Optional</span>
                            @endif

                            @if($requirement->description)
                                <div class="text-muted small mt-1">
                                    {{ $requirement->description }}
                                </div>
                            @endif
                        </label>
                    </div>
                @empty
                    <p class="text-muted mb-0">
                        No active requirements found. Add requirements first.
                    </p>
                @endforelse
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('admin.job-postings.index') }}"
               class="btn btn-light border">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i> Update Hiring Announcement
            </button>
        </div>

    </form>
</div>
@endsection
