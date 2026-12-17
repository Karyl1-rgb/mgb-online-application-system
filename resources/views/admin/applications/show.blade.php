
@extends('layouts.admin')

@section('title', 'Applicant Details')
@section('page-heading', 'APPLICANT DETAILS')

@section('content')

@php
    $requirements = $application->jobPosting?->requirements ?? collect();
    $documents = $application->documents ?? collect();

    /*
    |--------------------------------------------------------------------------
    | Match uploaded documents with job posting requirements
    |--------------------------------------------------------------------------
    */
    $documentGroups = $requirements->map(function ($requirement) use ($documents) {

        $uploaded = $documents->filter(function ($document) use ($requirement) {
            return strcasecmp(
                trim($document->document_type ?? ''),
                trim($requirement->name ?? '')
            ) === 0;
        });

        $submissionType = $requirement->submission_type
            ?? (($requirement->is_required ?? false) ? 'Required' : 'Optional');

        if ($uploaded->isNotEmpty()) {
            $status = 'Submitted';
        } elseif ($submissionType === 'Required') {
            $status = 'Missing';
        } elseif ($submissionType === 'Required - Allow Later Submission') {
            $status = 'Pending Submission';
        } else {
            $status = 'Optional';
        }

        return [
            'requirement' => $requirement,
            'documents' => $uploaded,
            'status' => $status,
        ];
    });

    /*
    |--------------------------------------------------------------------------
    | Find uploaded documents that do not match current requirements
    |--------------------------------------------------------------------------
    */
    $matchedDocumentIds = $documentGroups
        ->flatMap(function ($group) {
            return $group['documents']->pluck('id');
        })
        ->all();

    $unmatchedDocuments = $documents->filter(function ($document) use ($matchedDocumentIds) {
        return !in_array($document->id, $matchedDocumentIds);
    });

    $currentUser = auth()->user();
    $canReviewApplications = $currentUser->hasPermissionTo('applications.review');
    $canAcceptApplications = $currentUser->hasPermissionTo('applications.accept');
    $canRejectApplications = $currentUser->hasPermissionTo('applications.reject');
    $canUpdateApplicationStatus = $canReviewApplications
        || $canAcceptApplications
        || $canRejectApplications;

    $submittedCount = $documentGroups->where('status', 'Submitted')->count();
    $missingCount = $documentGroups->where('status', 'Missing')->count();
    $pendingCount = $documentGroups->where('status', 'Pending Submission')->count();
    $optionalCount = $documentGroups->where('status', 'Optional')->count();
    $totalRequirements = $requirements->count();

    $completion = $totalRequirements > 0
        ? round(($submittedCount / $totalRequirements) * 100)
        : 0;
@endphp

<style>
    .applicant-header {
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 25px;
    }

    .applicant-avatar {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #e8f0fe;
        color: #2457a6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        flex-shrink: 0;
    }

    .applicant-tabs {
        border-bottom: 1px solid #dee2e6;
        gap: 8px;
    }

    .applicant-tabs .nav-link {
        color: #6c757d;
        font-weight: 600;
        border: none;
        border-bottom: 3px solid transparent;
        border-radius: 0;
        padding: 13px 18px;
    }

    .applicant-tabs .nav-link.active {
        color: #0d6efd;
        background: transparent;
        border-bottom-color: #0d6efd;
    }

    .section-card {
        border: 1px solid #e9ecef;
        border-radius: 10px;
        background: #fff;
        margin-bottom: 20px;
    }

    .section-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e9ecef;
    }

    .section-card-body {
        padding: 22px;
    }

    .info-label {
        color: #6c757d;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .info-value {
        font-weight: 600;
        color: #343a40;
        margin-bottom: 0;
        overflow-wrap: anywhere;
    }

    .document-item {
        border: 1px solid #e9ecef;
        border-radius: 9px;
        padding: 16px;
        margin-bottom: 12px;
        background: #fff;
    }

    .document-icon {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f4f9;
        color: #2457a6;
        font-size: 20px;
        flex-shrink: 0;
    }

    .summary-card {
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 16px;
        height: 100%;
        background: #fff;
    }

    .summary-number {
        font-size: 25px;
        font-weight: 700;
    }

    .progress {
        height: 9px;
        border-radius: 10px;
    }

    @media (max-width: 576px) {
        .applicant-tabs {
            flex-wrap: nowrap;
            overflow-x: auto;
        }

        .applicant-tabs .nav-link {
            white-space: nowrap;
            padding: 12px;
        }
    }
</style>

<div class="container-fluid py-4">

 {{-- Back to Dashboard Button --}}
<div class="mb-4">
    <a href="{{ route('admin.dashboard') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Dashboard
    </a>
</div>

    {{-- Success and Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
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

    {{-- Applicant Header --}}
    <div class="applicant-header shadow-sm mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div class="d-flex align-items-center gap-3">

                <div class="applicant-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <h4 class="fw-bold mb-1">
                        {{ $application->first_name }}
                        {{ $application->middle_name }}
                        {{ $application->last_name }}
                    </h4>

                    <p class="text-muted mb-1">
                        <i class="bi bi-envelope me-1"></i>
                        {{ $application->email }}
                    </p>

                    <small class="text-muted">
                        Tracking Number:
                        <strong>{{ $application->tracking_number }}</strong>
                    </small>
                </div>

            </div>

            <div>
                @php
                    $statusClass = match($application->status) {
                        'Accepted', 'Qualified' => 'success',
                        'Rejected', 'Disqualified' => 'danger',
                        'For Compliance' => 'warning',
                        'Under Review' => 'primary',
                        default => 'secondary',
                    };
                @endphp

                <span class="badge bg-{{ $statusClass }} fs-6 px-3 py-2">
                    {{ $application->status }}
                </span>

                <p class="text-muted small mt-2 mb-0">
                    Submitted:
                    {{ $application->created_at->format('F d, Y h:i A') }}
                </p>
            </div>

        </div>
    </div>

    {{-- Applicant Navigation Tabs --}}
    <ul class="nav nav-tabs applicant-tabs mb-4" id="applicantTabs" role="tablist">

        <li class="nav-item" role="presentation">
            <button class="nav-link active"
                    id="profile-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#profile"
                    type="button"
                    role="tab">
                <i class="bi bi-person me-1"></i>
                Profile
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link"
                    id="applications-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#applications"
                    type="button"
                    role="tab">
                <i class="bi bi-briefcase me-1"></i>
                Applications
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link"
                    id="documents-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#documents"
                    type="button"
                    role="tab">
                <i class="bi bi-folder2-open me-1"></i>
                Documents

                @if($missingCount > 0)
                    <span class="badge bg-danger ms-1">{{ $missingCount }}</span>
                @endif
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link"
                    id="activity-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#activity"
                    type="button"
                    role="tab">
                <i class="bi bi-clock-history me-1"></i>
                Activity
            </button>
        </li>

    </ul>

    <div class="tab-content" id="applicantTabsContent">

        {{-- ======================================================
             PROFILE TAB
        ======================================================= --}}
        <div class="tab-pane fade show active" id="profile" role="tabpanel">

            <div class="section-card shadow-sm">

                <div class="section-card-header">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-person-lines-fill me-2"></i>
                        Personal Information
                    </h5>
                </div>

                <div class="section-card-body">
                    <div class="row g-4">

                        <div class="col-md-4">
                            <p class="info-label">First Name</p>
                            <p class="info-value">{{ $application->first_name }}</p>
                        </div>

                        <div class="col-md-4">
                            <p class="info-label">Middle Name</p>
                            <p class="info-value">{{ $application->middle_name ?: 'N/A' }}</p>
                        </div>

                        <div class="col-md-4">
                            <p class="info-label">Last Name</p>
                            <p class="info-value">{{ $application->last_name }}</p>
                        </div>

                        <div class="col-md-4">
                            <p class="info-label">Email Address</p>
                            <p class="info-value">{{ $application->email }}</p>
                        </div>

                        <div class="col-md-4">
                            <p class="info-label">Contact Number</p>
                            <p class="info-value">{{ $application->contact_number }}</p>
                        </div>

                        <div class="col-md-4">
                            <p class="info-label">Birthday</p>
                            <p class="info-value">
                                {{ $application->birthday?->format('F d, Y') ?? 'N/A' }}
                            </p>
                        </div>

                        <div class="col-md-4">
                            <p class="info-label">Sex</p>
                            <p class="info-value">{{ $application->sex ?: 'N/A' }}</p>
                        </div>

                        <div class="col-md-4">
                            <p class="info-label">Civil Status</p>
                            <p class="info-value">{{ $application->civil_status ?: 'N/A' }}</p>
                        </div>

                        <div class="col-md-12">
                            <p class="info-label">Complete Address</p>
                            <p class="info-value">{{ $application->address ?: 'N/A' }}</p>
                        </div>

                    </div>
                </div>
            </div>

            <div class="section-card shadow-sm">

                <div class="section-card-header">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-mortarboard me-2"></i>
                        Educational Background and Eligibility
                    </h5>
                </div>

                <div class="section-card-body">
                    <div class="row g-4">

                        <div class="col-md-4">
                            <p class="info-label">Degree / Course</p>
                            <p class="info-value">{{ $application->degree_course ?: 'N/A' }}</p>
                        </div>

                        <div class="col-md-4">
                            <p class="info-label">Year Graduated</p>
                            <p class="info-value">{{ $application->year_graduated ?: 'N/A' }}</p>
                        </div>

                        <div class="col-md-4">
                            <p class="info-label">Eligibility</p>
                            <p class="info-value">{{ $application->eligibility ?: 'N/A' }}</p>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- ======================================================
             APPLICATIONS TAB
        ======================================================= --}}
        <div class="tab-pane fade" id="applications" role="tabpanel">

            <div class="section-card shadow-sm">

                <div class="section-card-header">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-briefcase me-2"></i>
                        Application Information
                    </h5>
                </div>

                <div class="section-card-body">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <p class="info-label">Position Applied For</p>
                            <p class="info-value">
                                {{ $application->jobPosting?->position?->title
                                    ?? $application->jobPosting?->title
                                    ?? 'N/A' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <p class="info-label">Hiring Announcement</p>
                            <p class="info-value">
                                {{ $application->jobPosting?->title ?? 'N/A' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <p class="info-label">Date Submitted</p>
                            <p class="info-value">
                                {{ $application->created_at->format('F d, Y') }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <p class="info-label">Current Status</p>
                            <p class="info-value">{{ $application->status }}</p>
                        </div>

                    </div>

                    @if ($canUpdateApplicationStatus)
                        <hr class="my-4">

                        <h6 class="fw-bold mb-3">Update Application Status</h6>

                        <form action="{{ route('admin.applications.update-status', $application->id) }}"
                              method="POST">

                            @csrf
                            @method('PATCH')

                            <div class="row g-3 align-items-end">

                                <div class="col-md-8">
                                    <label for="status" class="form-label">Select New Status</label>

                                    <select name="status" id="status" class="form-select" required>
                                        @foreach([
                                            'Submitted',
                                            'Under Review',
                                            'Qualified',
                                            'Disqualified',
                                            'For Compliance',
                                            'Accepted',
                                            'Rejected'
                                        ] as $status)
                                            @php
                                                $canSetStatus = match ($status) {
                                                    'Accepted' => $canAcceptApplications,
                                                    'Rejected', 'Disqualified' => $canRejectApplications,
                                                    default => $canReviewApplications,
                                                };
                                            @endphp
                                            @if ($canSetStatus || $application->status === $status)
                                                <option value="{{ $status }}"
                                                    {{ $application->status === $status ? 'selected' : '' }}
                                                    @disabled(!$canSetStatus)>
                                                    {{ $status }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-save me-1"></i>
                                        Update Status
                                    </button>
                                </div>

                            </div>
                        </form>
                    @endif

                </div>
            </div>

        </div>

        {{-- ======================================================
             DOCUMENTS TAB
        ======================================================= --}}
        <div class="tab-pane fade" id="documents" role="tabpanel">

            {{-- Document Summary --}}
            <div class="row g-3 mb-4">

                <div class="col-6 col-lg-3">
                    <div class="summary-card shadow-sm">
                        <p class="text-muted small mb-1">Total Requirements</p>
                        <div class="summary-number">{{ $totalRequirements }}</div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="summary-card shadow-sm">
                        <p class="text-muted small mb-1">Submitted</p>
                        <div class="summary-number text-success">{{ $submittedCount }}</div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="summary-card shadow-sm">
                        <p class="text-muted small mb-1">Missing</p>
                        <div class="summary-number text-danger">{{ $missingCount }}</div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="summary-card shadow-sm">
                        <p class="text-muted small mb-1">Pending Submission</p>
                        <div class="summary-number text-warning">{{ $pendingCount }}</div>
                    </div>
                </div>

            </div>

            {{-- Completion Progress --}}
            <div class="section-card shadow-sm">

                <div class="section-card-body">

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>Document Submission Progress</strong>
                        <strong>{{ $completion }}%</strong>
                    </div>

                    <div class="progress">
                        <div class="progress-bar bg-success"
                             role="progressbar"
                             style="width: {{ $completion }}%"
                             aria-valuenow="{{ $completion }}"
                             aria-valuemin="0"
                             aria-valuemax="100">
                        </div>
                    </div>

                    <small class="text-muted d-block mt-2">
                        {{ $submittedCount }} out of {{ $totalRequirements }} requirements submitted.
                    </small>

                </div>
            </div>

            {{-- Document Filters --}}
            <div class="section-card shadow-sm">

                <div class="section-card-header">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-folder2-open me-2"></i>
                            Required Documents Checklist
                        </h5>

                        <div class="btn-group btn-group-sm flex-wrap" role="group">

                            <button type="button"
                                    class="btn btn-primary document-filter active"
                                    data-filter="all">
                                All
                            </button>

                            <button type="button"
                                    class="btn btn-outline-success document-filter"
                                    data-filter="submitted">
                                Submitted
                            </button>

                            <button type="button"
                                    class="btn btn-outline-danger document-filter"
                                    data-filter="missing">
                                Missing
                            </button>

                            <button type="button"
                                    class="btn btn-outline-warning document-filter"
                                    data-filter="pending">
                                Pending
                            </button>

                            <button type="button"
                                    class="btn btn-outline-secondary document-filter"
                                    data-filter="optional">
                                Optional
                            </button>

                        </div>

                    </div>
                </div>

                <div class="section-card-body">

                    @if($requirements->isEmpty())

                        <div class="text-center py-5">
                            <i class="bi bi-folder-x display-5 text-muted"></i>
                            <h6 class="fw-bold mt-3">No Requirements Found</h6>
                            <p class="text-muted mb-0">
                                No document requirements are currently attached to this job posting.
                            </p>
                        </div>

                    @else

                        @foreach($documentGroups as $group)

                            @php
                                $requirement = $group['requirement'];
                                $uploadedFiles = $group['documents'];
                                $status = $group['status'];

                                $filterValue = match($status) {
                                    'Submitted' => 'submitted',
                                    'Missing' => 'missing',
                                    'Pending Submission' => 'pending',
                                    default => 'optional',
                                };

                                $badgeClass = match($status) {
                                    'Submitted' => 'success',
                                    'Missing' => 'danger',
                                    'Pending Submission' => 'warning',
                                    default => 'secondary',
                                };
                            @endphp

                            <div class="document-item document-checklist-item"
                                 data-status="{{ $filterValue }}">

                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">

                                    <div class="d-flex gap-3">

                                        <div class="document-icon">
                                            <i class="bi bi-file-earmark-text"></i>
                                        </div>

                                        <div>
                                            <h6 class="fw-bold mb-1">
                                                {{ $requirement->name }}
                                            </h6>

                                            @if($requirement->description)
                                                <p class="text-muted small mb-1">
                                                    {{ $requirement->description }}
                                                </p>
                                            @endif

                                            <small class="text-muted">
                                                {{ $uploadedFiles->count() }}
                                                {{ Str::plural('file', $uploadedFiles->count()) }}
                                                uploaded
                                            </small>
                                        </div>

                                    </div>

                                    <span class="badge bg-{{ $badgeClass }} px-3 py-2">
                                        {{ $status }}
                                    </span>

                                </div>

                                @if($uploadedFiles->isNotEmpty())

                                    <div class="mt-3">

                                        @foreach($uploadedFiles as $document)

                                            <div class="border rounded p-3 mt-2">

                                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                                                    <div>
                                                        <i class="bi bi-file-earmark-pdf text-danger me-2"></i>

                                                        <strong>
                                                            {{ $document->original_filename }}
                                                        </strong>
                                                    </div>

                                                    @if (auth()->user()->hasPermissionTo('applicants.documents.download'))
                                                        <div class="d-flex gap-2">
                                                            <a href="{{ route('admin.applications.documents.view', $document->id) }}"
                                                               target="_blank"
                                                               rel="noopener noreferrer"
                                                               class="btn btn-outline-primary btn-sm">
                                                                <i class="bi bi-eye me-1"></i>View
                                                            </a>
                                                            <a href="{{ route('admin.applications.documents.download', $document->id) }}"
                                                               class="btn btn-outline-success btn-sm">
                                                                <i class="bi bi-download me-1"></i>Download
                                                            </a>
                                                        </div>
                                                    @endif

                                                </div>

                                            </div>

                                        @endforeach

                                    </div>

                                @elseif($status === 'Missing')

                                    <div class="alert alert-danger py-2 px-3 mt-3 mb-0 small">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        The applicant has not uploaded this required document.
                                    </div>

                                @elseif($status === 'Pending Submission')

                                    <div class="alert alert-warning py-2 px-3 mt-3 mb-0 small">
                                        <i class="bi bi-clock me-1"></i>
                                        This document may be submitted later by the applicant.
                                    </div>

                                @else

                                    <div class="alert alert-light border py-2 px-3 mt-3 mb-0 small">
                                        <i class="bi bi-info-circle me-1"></i>
                                        This document is optional and has not been uploaded.
                                    </div>

                                @endif

                            </div>

                        @endforeach

                    @endif

                    {{-- Uploaded documents without a matching current requirement --}}
                    @if($unmatchedDocuments->isNotEmpty())

                        <hr class="my-4">

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-file-earmark-check me-2"></i>
                            Other Uploaded Documents
                        </h6>

                        <p class="text-muted small">
                            These files were uploaded but do not match the current names of the job posting requirements.
                        </p>

                        @foreach($unmatchedDocuments as $document)

                            <div class="document-item">

                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                                    <div>
                                        <strong>{{ $document->document_type }}</strong>

                                        <p class="text-muted small mb-0">
                                            {{ $document->original_filename }}
                                        </p>
                                    </div>

                                    @if (auth()->user()->hasPermissionTo('applicants.documents.download'))
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.applications.documents.view', $document->id) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-eye me-1"></i>View
                                            </a>
                                            <a href="{{ route('admin.applications.documents.download', $document->id) }}"
                                               class="btn btn-outline-success btn-sm">
                                                <i class="bi bi-download me-1"></i>Download
                                            </a>
                                        </div>
                                    @endif

                                </div>

                            </div>

                        @endforeach

                    @endif

                </div>
            </div>

        </div>

        {{-- ======================================================
             ACTIVITY TAB
        ======================================================= --}}
        <div class="tab-pane fade" id="activity" role="tabpanel">

            {{-- Previous Messages --}}
            <div class="section-card shadow-sm">

                <div class="section-card-header">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-clock-history me-2"></i>
                        Applicant Communication History
                    </h5>
                </div>

                <div class="section-card-body">

                    @forelse($application->messages ?? collect() as $message)

                        <div class="border rounded p-3 mb-3">

                            <div class="d-flex flex-wrap justify-content-between gap-2">

                                <div>
                                    <h6 class="fw-bold mb-1">
                                        {{ $message->title }}
                                    </h6>

                                    <span class="badge bg-info text-dark">
                                        {{ $message->type }}
                                    </span>
                                </div>

                                <small class="text-muted">
                                    {{ $message->created_at->format('F d, Y h:i A') }}
                                </small>

                            </div>

                            <p class="mt-3 mb-2">
                                {{ $message->message }}
                            </p>

                            @if($message->response_deadline)
                                <small class="text-muted">
                                    <i class="bi bi-calendar-event me-1"></i>
                                    Response Deadline:
                                    {{ $message->response_deadline->format('F d, Y') }}
                                </small>
                            @endif

                            @if($message->email_sent_at)
                                <div class="mt-2">
                                    <span class="badge bg-success">
                                        Email sending completed
                                    </span>
                                </div>
                            @endif

                        </div>

                    @empty

                        <div class="text-center py-4">
                            <i class="bi bi-chat-square-text display-5 text-muted"></i>
                            <p class="text-muted mt-3 mb-0">
                                No messages have been sent to this applicant yet.
                            </p>
                        </div>

                    @endforelse

                </div>
            </div>

            @if (auth()->user()->hasPermissionTo('applications.message'))
                {{-- Send Message --}}
                <div class="section-card shadow-sm">

                <div class="section-card-header">
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-chat-left-text me-2"></i>
                        Send Applicant Message
                    </h5>

                    <small class="text-muted">
                        Send important announcements and instructions to this applicant.
                    </small>
                    </div>

                <div class="section-card-body">

                    <form action="{{ route('admin.applications.messages.store', $application->id) }}"
                          method="POST">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Message Type</label>

                            <select name="type" class="form-select" required>
                                <option value="General Notice">General Notice</option>
                                <option value="For Compliance">For Compliance</option>
                                <option value="Office Visit">Office Visit</option>
                                <option value="Application Update">Application Update</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Message Title</label>

                            <input type="text"
                                   name="title"
                                   class="form-control"
                                   value="{{ old('title') }}"
                                   placeholder="Enter message title"
                                   maxlength="255"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Message</label>

                            <textarea name="message"
                                      class="form-control"
                                      rows="5"
                                      maxlength="5000"
                                      placeholder="Write your message to the applicant..."
                                      required>{{ old('message') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Response Deadline
                                <span class="text-muted fw-normal">(Optional)</span>
                            </label>

                            <input type="date"
                                   name="response_deadline"
                                   class="form-control"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('response_deadline') }}">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-1"></i>
                            Send Message
                        </button>

                    </form>

                </div>
            </div>
            @endif

        </div>

    </div>

</div>

{{-- Document Filter Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const filterButtons = document.querySelectorAll('.document-filter');
    const documentItems = document.querySelectorAll('.document-checklist-item');

    filterButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const selectedFilter = this.dataset.filter;

            filterButtons.forEach(function (item) {
                item.classList.remove('active', 'btn-primary');
                item.classList.add('btn-outline-secondary');
            });

            this.classList.add('active');
            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-primary');

            documentItems.forEach(function (item) {

                if (
                    selectedFilter === 'all' ||
                    item.dataset.status === selectedFilter
                ) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }

            });

        });

    });

});
</script>

@endsection
