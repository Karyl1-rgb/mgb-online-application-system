
@extends('layouts.admin')

@section('title', 'Recruitment Reports')
@section('page-heading', 'RECRUITMENT REPORTS')

@section('content')

<div class="container-fluid">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Recruitment Reports and Analysis</h4>
            <p class="text-muted mb-0">
                Review recruitment performance and generate reports for management decisions.
            </p>
        </div>
    </div>

    {{-- EXISTING APPLICATION STATISTICS --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Applications</p>
                    <h3 class="fw-bold">{{ $totalApplications }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Accepted</p>
                    <h3 class="fw-bold text-success">
                        {{ $acceptedApplications }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Disqualified</p>
                    <h3 class="fw-bold text-danger">
                        {{ $disqualifiedApplications }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Rejected</p>
                    <h3 class="fw-bold text-warning">
                        {{ $rejectedApplications }}
                    </h3>
                </div>
            </div>
        </div>

    </div>


    {{-- FIVE REPORT CARDS --}}
    <div class="mb-3">
        <h5 class="fw-bold mb-1">Recruitment Analysis</h5>
        <p class="text-muted mb-0">
            Select a report to view its detailed analysis.
        </p>
    </div>

    <div class="row g-3 mb-4">

        {{-- REPORT A --}}
        <div class="col-xl col-md-4 col-sm-6">
            <button type="button"
                    class="btn text-start w-100 h-100 p-0 border-0"
                    data-bs-toggle="modal"
                    data-bs-target="#demandReportModal">

                <div class="card border-0 shadow-sm h-100 report-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <i class="bi bi-briefcase fs-2 text-success"></i>
                            <i class="bi bi-arrow-up-right text-muted"></i>
                        </div>
                        <h6 class="fw-bold">Job Position Demand</h6>
                        <p class="text-muted small mb-0">
                            Compare vacancies and applicant interest for each job posting.
                        </p>
                    </div>
                </div>
            </button>
        </div>

        {{-- REPORT B --}}
        <div class="col-xl col-md-4 col-sm-6">
            <button type="button"
                    class="btn text-start w-100 h-100 p-0 border-0"
                    data-bs-toggle="modal"
                    data-bs-target="#successReportModal">

                <div class="card border-0 shadow-sm h-100 report-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <i class="bi bi-clipboard-check fs-2 text-primary"></i>
                            <i class="bi bi-arrow-up-right text-muted"></i>
                        </div>
                        <h6 class="fw-bold">Recruitment Success</h6>
                        <p class="text-muted small mb-0">
                            Review application statuses and recruitment outcomes.
                        </p>
                    </div>
                </div>
            </button>
        </div>

        {{-- REPORT C --}}
        <div class="col-xl col-md-4 col-sm-6">
            <button type="button"
                    class="btn text-start w-100 h-100 p-0 border-0"
                    data-bs-toggle="modal"
                    data-bs-target="#complianceReportModal">

                <div class="card border-0 shadow-sm h-100 report-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <i class="bi bi-file-earmark-check fs-2 text-warning"></i>
                            <i class="bi bi-arrow-up-right text-muted"></i>
                        </div>
                        <h6 class="fw-bold">Document Compliance</h6>
                        <p class="text-muted small mb-0">
                            Identify complete applications and missing requirements.
                        </p>
                    </div>
                </div>
            </button>
        </div>

        {{-- REPORT D --}}
        <div class="col-xl col-md-4 col-sm-6">
            <button type="button"
                    class="btn text-start w-100 h-100 p-0 border-0"
                    data-bs-toggle="modal"
                    data-bs-target="#timelineReportModal">

                <div class="card border-0 shadow-sm h-100 report-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <i class="bi bi-calendar3 fs-2 text-info"></i>
                            <i class="bi bi-arrow-up-right text-muted"></i>
                        </div>
                        <h6 class="fw-bold">Recruitment Timeline</h6>
                        <p class="text-muted small mb-0">
                            Examine application volume by month and year.
                        </p>
                    </div>
                </div>
            </button>
        </div>

        {{-- REPORT E --}}
        <div class="col-xl col-md-4 col-sm-6">
            <button type="button"
                    class="btn text-start w-100 h-100 p-0 border-0"
                    data-bs-toggle="modal"
                    data-bs-target="#interviewReportModal">

                <div class="card border-0 shadow-sm h-100 report-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <i class="bi bi-people fs-2 text-danger"></i>
                            <i class="bi bi-arrow-up-right text-muted"></i>
                        </div>
                        <h6 class="fw-bold">Interview Performance</h6>
                        <p class="text-muted small mb-0">
                            Review interview activities and outcomes.
                        </p>
                    </div>
                </div>
            </button>
        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- MODAL A: JOB POSITION DEMAND --}}
    {{-- ========================================================= --}}

    <div class="modal fade" id="demandReportModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold">Job Position Demand Analysis</h5>
                        <small class="text-muted">
                            Vacancy availability and applicant interest per job posting
                        </small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="demandReportContent">

                    <div class="row g-3 mb-4">

                        <div class="col-md-3">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <small class="text-muted">Job Postings</small>
                                    <h4 class="fw-bold">{{ $totalJobPostings }}</h4>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <small class="text-muted">Total Vacancies</small>
                                    <h4 class="fw-bold">{{ $totalVacancies }}</h4>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <small class="text-muted">Total Applicants</small>
                                    <h4 class="fw-bold">{{ $totalDemandApplicants }}</h4>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <small class="text-muted">Accepted Applicants</small>
                                    <h4 class="fw-bold text-success">
                                        {{ $totalDemandAccepted }}
                                    </h4>
                                </div>
                            </div>
                        </div>

                    </div>

                    <h6 class="fw-bold mb-3">Demand per Job Posting</h6>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Job Posting</th>
                                    <th>Position</th>
                                    <th>Posting Status</th>
                                    <th>Vacancies</th>
                                    <th>Applicants</th>
                                    <th>Applicants per Vacancy</th>
                                    <th>Accepted</th>
                                    <th>Vacancy Utilization</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jobPostings as $posting)
                                    @php
                                        $acceptedForPosting = $posting->applications()
                                            ->where('status', 'Accepted')
                                            ->count();
                                    @endphp

                                    <tr>
                                        <td>{{ $posting->title }}</td>
                                        <td>{{ $posting->position->title ?? 'N/A' }}</td>
                                        <td>{{ $posting->status }}</td>
                                        <td>{{ $posting->number_of_vacancies }}</td>
                                        <td>{{ $posting->applications_count }}</td>
                                        <td>{{ number_format($posting->applicants_per_vacancy, 2) }}</td>
                                        <td>{{ $acceptedForPosting }}</td>
                                        <td>
                                            {{ number_format($posting->vacancy_utilization, 2) }}%
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            No job posting records available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-light border mt-3 mb-0">
                        <strong>How to interpret:</strong>
                        Applicants per Vacancy measures applicant interest relative to
                        available vacancies. Vacancy Utilization compares accepted
                        applicants with the number of vacancies.
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-outline-secondary"
                            onclick="printReport('demandReportContent', 'Job Position Demand Analysis')">
                        <i class="bi bi-printer"></i> Print Report
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>


    {{-- ========================================================= --}}
    {{-- MODAL B: RECRUITMENT SUCCESS --}}
    {{-- ========================================================= --}}

    <div class="modal fade" id="successReportModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold">Recruitment Success Analysis</h5>
                        <small class="text-muted">
                            Application status distribution and recruitment outcomes
                        </small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="successReportContent">

                    <div class="row g-3 mb-4">

                        <div class="col-md-4">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <small class="text-muted">Total Applications</small>
                                    <h4 class="fw-bold">{{ $totalApplications }}</h4>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <small class="text-muted">Accepted Applicants</small>
                                    <h4 class="fw-bold text-success">
                                        {{ $totalRecruitmentAccepted }}
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <small class="text-muted">Acceptance Rate</small>
                                    <h4 class="fw-bold">
                                        {{ number_format($acceptanceRate, 2) }}%
                                    </h4>
                                </div>
                            </div>
                        </div>

                    </div>

                    <h6 class="fw-bold mb-3">Application Status Summary</h6>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Application Status</th>
                                    <th>Total Applicants</th>
                                    <th>Percentage of Applications</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recruitmentSuccess as $record)
                                    <tr>
                                        <td>{{ $record['status'] }}</td>
                                        <td>{{ $record['total'] }}</td>
                                        <td>
                                            {{ $totalApplications > 0
                                                ? number_format(($record['total'] / $totalApplications) * 100, 2)
                                                : '0.00' }}%
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-light border mt-3 mb-0">
                        <strong>How to interpret:</strong>
                        The acceptance rate is the percentage of all recorded applications
                        whose current status is Accepted. It is not a measure of completed
                        recruitment time.
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-outline-secondary"
                            onclick="printReport('successReportContent', 'Recruitment Success Analysis')">
                        <i class="bi bi-printer"></i> Print Report
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>


    {{-- ========================================================= --}}
    {{-- MODAL C: DOCUMENT COMPLIANCE --}}
    {{-- ========================================================= --}}

    <div class="modal fade" id="complianceReportModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold">Applicant Document Compliance Analysis</h5>
                        <small class="text-muted">
                            Submitted documents, missing requirements, and follow-up documents
                        </small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="complianceReportContent">

                    <div class="row g-3 mb-4">

                        <div class="col-md-4">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <small class="text-muted">Complete Applications</small>
                                    <h4 class="fw-bold text-success">
                                        {{ $completeApplications }}
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <small class="text-muted">Incomplete Applications</small>
                                    <h4 class="fw-bold text-danger">
                                        {{ $incompleteApplications }}
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <small class="text-muted">Pending Follow-up</small>
                                    <h4 class="fw-bold text-warning">
                                        {{ $followUpApplications }}
                                    </h4>
                                </div>
                            </div>
                        </div>

                    </div>

                    <h6 class="fw-bold mb-3">Applicant Compliance Records</h6>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tracking Number</th>
                                    <th>Applicant Name</th>
                                    <th>Job Posting</th>
                                    <th>Missing Required Documents</th>
                                    <th>Allowed for Later Submission</th>
                                    <th>Compliance Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($complianceApplications as $record)
                                    <tr>
                                        <td>{{ $record['tracking_number'] }}</td>
                                        <td>{{ $record['applicant_name'] }}</td>
                                        <td>{{ $record['position'] }}</td>
                                        <td>
                                            @if(count($record['missing_required']))
                                                <ul class="mb-0 ps-3">
                                                    @foreach($record['missing_required'] as $missing)
                                                        <li>{{ $missing }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <span class="text-muted">None</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(count($record['pending_later']))
                                                <ul class="mb-0 ps-3">
                                                    @foreach($record['pending_later'] as $pending)
                                                        <li>{{ $pending }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <span class="text-muted">None</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($record['status'] === 'Complete')
                                                <span class="badge bg-success">Complete</span>
                                            @elseif($record['status'] === 'Incomplete')
                                                <span class="badge bg-danger">Incomplete</span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    Pending Follow-up
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            No application compliance records available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <h6 class="fw-bold mt-4 mb-3">Most Frequently Missing Requirements</h6>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Requirement</th>
                                    <th>Number of Applicants Missing It</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($missingRequirementCounts as $requirement => $count)
                                    <tr>
                                        <td>{{ $requirement }}</td>
                                        <td>{{ $count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">
                                            No missing requirements found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-light border mt-3 mb-0">
                        <strong>How to interpret:</strong>
                        Required documents are counted as incomplete when missing.
                        Required - Allow Later Submission documents are listed separately
                        as pending follow-up. Optional documents are excluded.
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-outline-secondary"
                            onclick="printReport('complianceReportContent', 'Applicant Document Compliance Analysis')">
                        <i class="bi bi-printer"></i> Print Report
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>


    {{-- ========================================================= --}}
    {{-- MODAL D: RECRUITMENT TIMELINE --}}
    {{-- ========================================================= --}}

    <div class="modal fade" id="timelineReportModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold">Recruitment Timeline Analysis</h5>
                        <small class="text-muted">
                            Monthly application volume and recruitment activity
                        </small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="timelineReportContent">

                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body">
                            <small class="text-muted">Total Applications Recorded</small>
                            <h3 class="fw-bold">{{ $totalApplications }}</h3>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3">Applications per Month</h6>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Month and Year</th>
                                    <th>Number of Applications</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recruitmentTimeline as $record)
                                    <tr>
                                        <td>{{ $record['label'] }}</td>
                                        <td>{{ $record['total'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted py-4">
                                            No timeline records available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-light border mt-3 mb-0">
                        <strong>How to interpret:</strong>
                        This report groups applications according to their recorded
                        submission month and year. It can help identify periods with
                        higher or lower applicant activity.
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-outline-secondary"
                            onclick="printReport('timelineReportContent', 'Recruitment Timeline Analysis')">
                        <i class="bi bi-printer"></i> Print Report
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>


    {{-- ========================================================= --}}
    {{-- MODAL E: INTERVIEW PERFORMANCE --}}
    {{-- ========================================================= --}}

    <div class="modal fade" id="interviewReportModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold">Interview Performance Analysis</h5>
                        <small class="text-muted">
                            Interview schedules and outcomes across job postings
                        </small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="interviewReportContent">

                    <div class="row g-3 mb-4">

                        <div class="col-md-4">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <small class="text-muted">Total Interviews</small>
                                    <h4 class="fw-bold">{{ $totalInterviews }}</h4>
                                </div>
                            </div>
                        </div>

                        @foreach($interviewPerformance as $record)
                            <div class="col-md-2">
                                <div class="card bg-light border-0 h-100">
                                    <div class="card-body">
                                        <small class="text-muted">{{ $record['status'] }}</small>
                                        <h4 class="fw-bold">{{ $record['total'] }}</h4>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>

                    <h6 class="fw-bold mb-3">Interview Activity per Job Posting</h6>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Job Posting</th>
                                    <th>Total Interviews</th>
                                    <th>Scheduled</th>
                                    <th>Completed</th>
                                    <th>Cancelled</th>
                                    <th>Rescheduled</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($interviewsByPosting as $record)
                                    <tr>
                                        <td>{{ $record['title'] }}</td>
                                        <td>{{ $record['total'] }}</td>
                                        <td>{{ $record['scheduled'] }}</td>
                                        <td>{{ $record['completed'] }}</td>
                                        <td>{{ $record['cancelled'] }}</td>
                                        <td>{{ $record['rescheduled'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            No interview records available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-light border mt-3 mb-0">
                        <strong>How to interpret:</strong>
                        This report summarizes interview activity based on the current
                        status of each interview record.
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-outline-secondary"
                            onclick="printReport('interviewReportContent', 'Interview Performance Analysis')">
                        <i class="bi bi-printer"></i> Print Report
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>


    {{-- ========================================================= --}}
    {{-- EXISTING APPLICANT RECORDS FILTERS --}}
    {{-- ========================================================= --}}

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('admin.reports.index') }}"
                  method="GET"
                  id="reportFilterForm">

                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Application Status
                        </label>

                        <select name="status" id="statusFilter" class="form-select">

                            <option value="All"
                                {{ request('status', 'All') == 'All' ? 'selected' : '' }}>
                                All Applications
                            </option>

                            @foreach([
                                'Submitted',
                                'Under Review',
                                'For Compliance',
                                'Qualified',
                                'Disqualified',
                                'Accepted',
                                'Rejected'
                            ] as $status)

                                <option value="{{ $status }}"
                                    {{ request('status') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>

                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Search Applicant
                        </label>

                        <input type="text"
                               name="search"
                               id="searchFilter"
                               class="form-control"
                               placeholder="Name, email, tracking no."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Date From</label>

                        <input type="date"
                               name="date_from"
                               id="dateFromFilter"
                               class="form-control"
                               value="{{ request('date_from') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Date To</label>

                        <input type="date"
                               name="date_to"
                               id="dateToFilter"
                               class="form-control"
                               value="{{ request('date_to') }}">
                    </div>

                    <div class="col-md-2">
                        <a href="{{ route('admin.reports.index') }}"
                           class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Reset Filters
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>


    {{-- EXISTING FILTER SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('reportFilterForm');
            const status = document.getElementById('statusFilter');
            const search = document.getElementById('searchFilter');
            const dateFrom = document.getElementById('dateFromFilter');
            const dateTo = document.getElementById('dateToFilter');

            let searchTimer;

            status.addEventListener('change', function () {
                form.submit();
            });

            dateFrom.addEventListener('change', function () {
                form.submit();
            });

            dateTo.addEventListener('change', function () {
                form.submit();
            });

            search.addEventListener('input', function () {
                clearTimeout(searchTimer);

                searchTimer = setTimeout(function () {
                    form.submit();
                }, 500);
            });
        });
    </script>


    {{-- EXISTING APPLICANT RECORDS TABLE --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Applicant Records</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Tracking Number</th>
                            <th>Applicant Name</th>
                            <th>Position Applied</th>
                            <th>Date Applied</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($applications as $application)

                            <tr>

                                <td class="fw-semibold">
                                    {{ $application->tracking_number }}
                                </td>

                                <td>
                                    {{ $application->first_name }}
                                    {{ $application->middle_name }}
                                    {{ $application->last_name }}
                                </td>

                                <td>
                                    {{ $application->jobPosting->position->title ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $application->created_at->format('M d, Y') }}
                                </td>

                                <td>
                                    @php
                                        $statusClass = match($application->status) {
                                            'Accepted' => 'success',
                                            'Disqualified' => 'danger',
                                            'Rejected' => 'warning',
                                            'Qualified' => 'info',
                                            'For Compliance' => 'primary',
                                            default => 'secondary',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ $application->status }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="text-center text-muted py-4">
                                    No application records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $applications->links() }}
            </div>

        </div>
    </div>

</div>


{{-- REPORT CARD STYLING --}}
<style>
    .report-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-radius: 10px;
    }

    .report-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 16px rgba(0, 0, 0, 0.10) !important;
    }

    .report-card h6 {
        color: #173c36;
    }
</style>

@endsection
