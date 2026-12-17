
@extends('layouts.public')

@section('title', $jobPosting->title)

@section('content')

<style>
    .job-detail-page {
        background: #f2f6f5;
        min-height: 85vh;
        padding: 25px 3%;
        color: #263b38;
    }

    .job-detail-container {
        width: 100%;
        max-width: 1700px;
        margin: 0 auto;
    }

    .job-back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #075e55;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .job-back-link:hover {
        color: #003f39;
    }

    .job-main-card {
        background: #fff;
        border: 1px solid #dce8e5;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 55, 48, .07);
    }

    /* JOB HEADER */

    .job-header {
        background: linear-gradient(120deg, #003f39, #08766b);
        color: white;
        padding: 28px 35px;
    }

    .job-status {
        display: inline-block;
        background: #d1fae5;
        color: #065f46;
        padding: 6px 13px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .job-header h1 {
        font-size: clamp(24px, 2.2vw, 32px);
        font-weight: 800;
        margin: 0 0 7px;
        line-height: 1.3;
    }

    .job-position {
        color: #d5ebe6;
        font-size: 15px;
        margin: 0;
    }

    /* BODY */

    .job-body {
        padding: 25px 30px 30px;
    }

    .job-section {
        margin-bottom: 24px;
    }

    .job-section-title {
        font-size: 17px;
        font-weight: 800;
        color: #075e55;
        margin-bottom: 13px;
        padding-bottom: 10px;
        border-bottom: 1px solid #dce8e5;
    }

    /* OVERVIEW */

    .job-overview-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }

    .job-info-card {
        display: flex;
        align-items: center;
        gap: 11px;
        background: #f5f9f8;
        border: 1px solid #dce8e5;
        border-radius: 9px;
        padding: 13px;
        min-width: 0;
    }

    .job-info-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e0efec;
        color: #08766b;
        border-radius: 9px;
        font-size: 18px;
    }

    .job-info-label {
        color: #71827e;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .job-info-value {
        color: #203b36;
        font-weight: 750;
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    /* LANDSCAPE CONTENT COLUMNS */

    .job-content-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(320px, 1fr);
        gap: 22px;
        align-items: start;
    }

    .job-content-column {
        min-width: 0;
    }

    .job-panel {
        background: #fff;
        border: 1px solid #dce8e5;
        border-radius: 10px;
        padding: 19px;
        margin-bottom: 17px;
    }

    .job-description {
        color: #52635f;
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
        margin: 0;
    }

    /* QUALIFICATIONS AND REQUIREMENTS */

    .job-list {
        display: grid;
        gap: 9px;
    }

    .job-list-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px;
        border: 1px solid #e1ebe8;
        border-radius: 8px;
        background: #f9fbfa;
        color: #344b46;
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .job-list-item > i {
        color: #07816f;
        font-size: 15px;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .job-list-item strong {
        color: #263e38;
        font-size: 13px;
    }

    .job-list-description {
        color: #71827e;
        font-size: 12px;
        line-height: 1.6;
        margin: 5px 0 0;
    }

    .job-document-icon {
        color: #08766b !important;
    }

    .job-document-badge {
        display: inline-block;
        margin-top: 6px;
        padding: 4px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 750;
    }

    .job-required {
        background: #fee2e2;
        color: #b91c1c;
    }

    .job-later {
        background: #fef3c7;
        color: #92400e;
    }

    .job-optional {
        background: #e2e8f0;
        color: #475569;
    }

    .job-empty {
        color: #71827e;
        background: #f5f9f8;
        padding: 14px;
        border-radius: 8px;
        font-size: 12px;
        border: 1px dashed #cbdcd7;
    }

    /* APPLICATION PANEL */

    .job-apply-panel {
        background: #f2f8f6;
        border: 1px solid #cfe3dd;
        border-radius: 10px;
        padding: 20px;
        position: sticky;
        top: 20px;
    }

    .job-apply-panel h3 {
        color: #075e55;
        font-size: 17px;
        font-weight: 800;
        margin: 0 0 8px;
    }

    .job-apply-panel p {
        color: #657873;
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 16px;
    }

    .job-apply-detail {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #dce8e5;
        font-size: 12px;
    }

    .job-apply-detail span {
        color: #71827e;
    }

    .job-apply-detail strong {
        color: #263e38;
        text-align: right;
    }

    .job-apply-button {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        width: 100%;
        background: #08766b;
        color: white;
        text-decoration: none;
        font-size: 14px;
        font-weight: 750;
        padding: 13px 18px;
        border-radius: 8px;
        margin-top: 17px;
        transition: .2s ease;
    }

    .job-apply-button:hover {
        background: #045b52;
        color: white;
        transform: translateY(-2px);
    }

    .job-apply-note {
        color: #71827e;
        font-size: 11px;
        line-height: 1.6;
        text-align: center;
        margin: 12px 0 0;
    }

    /* RESPONSIVE DESIGN */

    @media (max-width: 1100px) {
        .job-overview-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .job-content-grid {
            grid-template-columns: minmax(0, 1.2fr) minmax(280px, 1fr);
        }
    }

    @media (max-width: 768px) {
        .job-detail-page {
            padding: 20px 12px 35px;
        }

        .job-header {
            padding: 23px 20px;
        }

        .job-body {
            padding: 18px;
        }

        .job-content-grid {
            grid-template-columns: 1fr;
        }

        .job-apply-panel {
            position: static;
        }
    }

    @media (max-width: 480px) {
        .job-overview-grid {
            grid-template-columns: 1fr;
        }

        .job-info-card {
            padding: 12px;
        }

        .job-header h1 {
            font-size: 23px;
        }

        .job-panel {
            padding: 15px;
        }
    }
</style>

<div class="job-detail-page">
    <div class="job-detail-container">

        {{-- Back to Careers --}}
        <a href="{{ route('public.job-postings.index') }}"
           class="job-back-link">
            <i class="bi bi-arrow-left"></i>
            Back to Careers
        </a>

        <div class="job-main-card">

            {{-- JOB HEADER --}}
            <div class="job-header">

                <span class="job-status">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    {{ $jobPosting->status }}
                </span>

                <h1>{{ $jobPosting->title }}</h1>

                <p class="job-position">
                    <i class="bi bi-briefcase me-2"></i>
                    {{ $jobPosting->position->title ?? 'Position' }}
                </p>

            </div>

            <div class="job-body">

                {{-- JOB OVERVIEW --}}
                <section class="job-section">

                    <h2 class="job-section-title">
                        <i class="bi bi-info-circle me-2"></i>
                        Job Overview
                    </h2>

                    <div class="job-overview-grid">

                        <div class="job-info-card">
                            <div class="job-info-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div>
                                <div class="job-info-label">Place of Assignment</div>
                                <div class="job-info-value">
                                    {{ $jobPosting->place_of_assignment }}
                                </div>
                            </div>
                        </div>

                        <div class="job-info-card">
                            <div class="job-info-icon">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div>
                                <div class="job-info-label">Employment Type</div>
                                <div class="job-info-value">
                                    {{ $jobPosting->employment_type ?? 'Not specified' }}
                                </div>
                            </div>
                        </div>

                        <div class="job-info-card">
                            <div class="job-info-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <div>
                                <div class="job-info-label">Number of Vacancies</div>
                                <div class="job-info-value">
                                    {{ $jobPosting->number_of_vacancies }}
                                </div>
                            </div>
                        </div>

                        <div class="job-info-card">
                            <div class="job-info-icon">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <div>
                                <div class="job-info-label">Application Deadline</div>
                                <div class="job-info-value">
                                    {{ $jobPosting->application_deadline?->format('F d, Y') ?? 'Not specified' }}
                                </div>
                            </div>
                        </div>

                    </div>

                </section>

                {{-- LANDSCAPE TWO-COLUMN CONTENT --}}
                <div class="job-content-grid">

                    {{-- LEFT COLUMN --}}
                    <div class="job-content-column">

                        {{-- JOB DESCRIPTION --}}
                        <section class="job-panel">

                            <h2 class="job-section-title">
                                <i class="bi bi-card-text me-2"></i>
                                Job Description
                            </h2>

                            <p class="job-description">
                                {{ $jobPosting->description ?: 'No job description has been provided.' }}
                            </p>

                        </section>

                        {{-- QUALIFICATIONS --}}
                        <section class="job-panel mb-0">

                            <h2 class="job-section-title">
                                <i class="bi bi-mortarboard me-2"></i>
                                Qualifications
                            </h2>

                            <div class="job-list">

                                @forelse($jobPosting->qualifications as $qualification)

                                    <div class="job-list-item">

                                        <i class="bi bi-check-circle-fill"></i>

                                        <div>
                                            <strong>
                                                {{ $qualification->name }}
                                            </strong>

                                            @if($qualification->description)
                                                <p class="job-list-description">
                                                    {{ $qualification->description }}
                                                </p>
                                            @endif
                                        </div>

                                    </div>

                                @empty

                                    <div class="job-empty">
                                        No specific qualifications listed.
                                    </div>

                                @endforelse

                            </div>

                        </section>

                    </div>

                    {{-- RIGHT COLUMN --}}
                    <div class="job-content-column">

                        {{-- DOCUMENTARY REQUIREMENTS --}}
                        <section class="job-panel">

                            <h2 class="job-section-title">
                                <i class="bi bi-folder2-open me-2"></i>
                                Documentary Requirements
                            </h2>

                            <div class="job-list">

                                @forelse($jobPosting->requirements as $requirement)

                                    <div class="job-list-item">

                                        <i class="bi bi-file-earmark-text job-document-icon"></i>

                                        <div>
                                            <strong>
                                                {{ $requirement->name }}
                                            </strong>

                                            <br>

                                            @if($requirement->submission_type === 'Required')
                                                <span class="job-document-badge job-required">
                                                    Required
                                                </span>
                                            @elseif($requirement->submission_type === 'Required - Allow Later Submission')
                                                <span class="job-document-badge job-later">
                                                    Required - Allow Later Submission
                                                </span>
                                            @else
                                                <span class="job-document-badge job-optional">
                                                    Optional
                                                </span>
                                            @endif

                                            @if($requirement->description)
                                                <p class="job-list-description">
                                                    {{ $requirement->description }}
                                                </p>
                                            @endif
                                        </div>

                                    </div>

                                @empty

                                    <div class="job-empty">
                                        No specific documents listed.
                                    </div>

                                @endforelse

                            </div>

                        </section>

                        {{-- APPLICATION SUMMARY --}}
                        <aside class="job-apply-panel">

                            <h3>
                                <i class="bi bi-send-check me-2"></i>
                                Interested in this Position?
                            </h3>

                            <p>
                                Review the position details, qualifications,
                                and documentary requirements before applying.
                            </p>

                            <div class="job-apply-detail">
                                <span>Position</span>
                                <strong>
                                    {{ $jobPosting->position->title ?? 'Not specified' }}
                                </strong>
                            </div>

                            <div class="job-apply-detail">
                                <span>Vacancies</span>
                                <strong>
                                    {{ $jobPosting->number_of_vacancies }}
                                </strong>
                            </div>

                            <div class="job-apply-detail">
                                <span>Assignment</span>
                                <strong>
                                    {{ $jobPosting->place_of_assignment }}
                                </strong>
                            </div>

                            <div class="job-apply-detail">
                                <span>Deadline</span>
                                <strong>
                                    {{ $jobPosting->application_deadline?->format('F d, Y') ?? 'Not specified' }}
                                </strong>
                            </div>

                            <a href="{{ route('public.applications.create', $jobPosting->id) }}"
                               class="job-apply-button">

                                <i class="bi bi-send"></i>
                                Apply for this Position

                            </a>

                            <p class="job-apply-note">
                                Please ensure that your information and
                                required documents are ready before proceeding.
                            </p>

                        </aside>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

@endsection
