
@extends('layouts.admin')

@section('title', 'Interview Management')
@section('page-heading', 'INTERVIEW MANAGEMENT')

@section('content')

@php
    $currentUser = auth()->user();

    $canSchedule = $currentUser->hasPermissionTo('interviews.create');
    $canEdit = $currentUser->hasPermissionTo('interviews.edit');
    $canCancel = $currentUser->hasPermissionTo('interviews.cancel');
    $canComplete = $currentUser->hasPermissionTo('interviews.complete');

    $calendarEvents = $interviews->map(function ($interview) {
        $application = $interview->application;

        return [
            'id' => $interview->id,
            'application_id' => $interview->application_id,
            'interviewer_id' => $interview->interviewer_id,
            'date' => $interview->interview_date->format('Y-m-d'),
            'start_time' => \Carbon\Carbon::parse($interview->start_time)->format('H:i'),
            'end_time_raw' => \Carbon\Carbon::parse($interview->end_time)->format('H:i'),
            'time' => \Carbon\Carbon::parse($interview->start_time)->format('h:i A'),
            'end_time' => \Carbon\Carbon::parse($interview->end_time)->format('h:i A'),
            'applicant' => trim(($application->first_name ?? '') . ' ' . ($application->last_name ?? '')),
            'tracking_number' => $application->tracking_number ?? '',
            'position' => $application->jobPosting->position->title ?? 'N/A',
            'interviewer' => $interview->interviewer->name ?? 'Unassigned',
            'type' => $interview->interview_type,
            'venue' => $interview->venue,
            'meeting_link' => $interview->meeting_link,
            'instructions' => $interview->instructions,
            'status' => $interview->status,
        ];
    })->values();
@endphp

<style>
    .interview-dashboard {
        padding-bottom: 25px;
    }

    .interview-summary-card {
        background: #fff;
        border: 1px solid #e5e9ef;
        border-radius: 10px;
        padding: 18px;
        height: 100%;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        background: #edf2f8;
        color: #173b63;
    }

    .summary-info small {
        color: #718096;
        display: block;
        font-size: 12px;
    }

    .summary-info h4 {
        margin: 3px 0 0;
        font-weight: 700;
        color: #24364b;
    }

    .calendar-panel {
        background: #fff;
        border: 1px solid #e5e9ef;
        border-radius: 10px;
        overflow: hidden;
    }

    .calendar-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 18px 20px;
        border-bottom: 1px solid #e5e9ef;
    }

    .calendar-toolbar h4 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #24364b;
    }

    .calendar-navigation {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .calendar-navigation button {
        border: 1px solid #dce3eb;
        background: #fff;
        color: #34495e;
        border-radius: 6px;
        padding: 7px 11px;
    }

    .calendar-navigation button:hover {
        background: #edf2f8;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
    }

    .calendar-weekday {
        text-align: center;
        padding: 12px 5px;
        background: #f5f7fa;
        border-bottom: 1px solid #e5e9ef;
        color: #526579;
        font-size: 12px;
        font-weight: 700;
    }

    .calendar-day {
        min-height: 115px;
        padding: 8px;
        border-right: 1px solid #e5e9ef;
        border-bottom: 1px solid #e5e9ef;
        cursor: pointer;
        background: #fff;
        transition: background .15s;
    }

    .calendar-day:hover {
        background: #f4f7fb;
    }

    .calendar-day.selected {
        background: #edf4fc;
        outline: 2px solid #24588b;
        outline-offset: -2px;
    }

    .calendar-day.other-month {
        background: #f8f9fb;
        color: #a0aab5;
    }

    .calendar-day.today .day-number {
        background: #173b63;
        color: #fff;
        border-radius: 50%;
    }

    .day-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 27px;
        height: 27px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .calendar-event {
        display: block;
        width: 100%;
        border: 0;
        text-align: left;
        padding: 4px 6px;
        border-radius: 4px;
        font-size: 10px;
        margin-top: 4px;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
        cursor: pointer;
    }

    .event-scheduled {
        background: #e3efff;
        color: #174d83;
    }

    .event-completed {
        background: #e1f4e8;
        color: #22683b;
    }

    .event-cancelled {
        background: #fde7e7;
        color: #a52c2c;
    }

    .event-rescheduled {
        background: #fff1d9;
        color: #8a5a0a;
    }

    .more-events {
        display: block;
        font-size: 10px;
        color: #596b7d;
        margin-top: 4px;
    }

    .calendar-bottom {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 300px;
        gap: 20px;
        padding: 20px;
    }

    .daily-schedule {
        border: 1px solid #e5e9ef;
        border-radius: 9px;
        padding: 18px;
        min-height: 190px;
    }

    .daily-schedule h5 {
        color: #24364b;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .daily-interview {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border: 1px solid #e9edf2;
        border-radius: 7px;
        margin-bottom: 9px;
        cursor: pointer;
    }

    .daily-interview:hover {
        background: #f5f8fc;
    }

    .daily-interview strong {
        display: block;
        color: #26394e;
        font-size: 13px;
    }

    .daily-interview small {
        color: #718096;
    }

    .schedule-side {
        background: #f7f9fc;
        border-radius: 9px;
        padding: 17px;
        height: fit-content;
    }

    .schedule-side h6 {
        color: #26394e;
        font-weight: 700;
    }

    .calendar-legend {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
        padding: 12px 20px;
        border-top: 1px solid #e5e9ef;
        font-size: 11px;
        color: #64748b;
    }

    .legend-dot {
        display: inline-block;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        margin-right: 4px;
    }

    @media(max-width: 768px) {
        .calendar-bottom {
            grid-template-columns: 1fr;
        }

        .calendar-day {
            min-height: 85px;
            padding: 4px;
        }

        .calendar-event {
            font-size: 9px;
            padding: 3px;
        }

        .calendar-weekday {
            font-size: 10px;
        }
    }
</style>

<div class="interview-dashboard">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="interview-summary-card">
                <div class="summary-icon"><i class="bi bi-calendar-week"></i></div>
                <div class="summary-info">
                    <small>Total Interviews</small>
                    <h4>{{ $totalInterviews }}</h4>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="interview-summary-card">
                <div class="summary-icon"><i class="bi bi-calendar-event"></i></div>
                <div class="summary-info">
                    <small>Upcoming</small>
                    <h4>{{ $upcomingInterviews }}</h4>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="interview-summary-card">
                <div class="summary-icon"><i class="bi bi-check-circle"></i></div>
                <div class="summary-info">
                    <small>Completed</small>
                    <h4>{{ $completedInterviews }}</h4>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="interview-summary-card">
                <div class="summary-icon"><i class="bi bi-x-circle"></i></div>
                <div class="summary-info">
                    <small>Cancelled</small>
                    <h4>{{ $cancelledInterviews }}</h4>
                </div>
            </div>
        </div>

    </div>

    {{-- SEARCH AND FILTER --}}
    <form method="GET" action="{{ route('admin.interviews.index') }}"
          class="d-flex flex-wrap gap-2 mb-3">

        <input type="text"
               name="search"
               class="form-control"
               style="max-width:300px;"
               placeholder="Search applicant or interviewer..."
               value="{{ request('search') }}">

        <select name="status" class="form-select" style="max-width:190px;">
            <option value="">All Statuses</option>
            <option value="Scheduled" @selected(request('status') === 'Scheduled')>Scheduled</option>
            <option value="Completed" @selected(request('status') === 'Completed')>Completed</option>
            <option value="Cancelled" @selected(request('status') === 'Cancelled')>Cancelled</option>
            <option value="Rescheduled" @selected(request('status') === 'Rescheduled')>Rescheduled</option>
        </select>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-search"></i> Search
        </button>

        <a href="{{ route('admin.interviews.index') }}" class="btn btn-outline-secondary">
            Reset
        </a>

    </form>

    {{-- CALENDAR --}}
    <div class="calendar-panel">

        <div class="calendar-toolbar">

            <h4><i class="bi bi-calendar3 me-2"></i>Interview Calendar</h4>

            <div class="calendar-navigation">
                <button type="button" id="previousMonth" title="Previous month">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <button type="button" id="todayButton">Today</button>

                <button type="button" id="nextMonth" title="Next month">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

            <h4 id="calendarMonthYear"></h4>

        </div>

        <div class="calendar-grid" id="calendarWeekdays">
            <div class="calendar-weekday">Monday</div>
            <div class="calendar-weekday">Tuesday</div>
            <div class="calendar-weekday">Wednesday</div>
            <div class="calendar-weekday">Thursday</div>
            <div class="calendar-weekday">Friday</div>
            <div class="calendar-weekday">Saturday</div>
            <div class="calendar-weekday">Sunday</div>
        </div>

        <div class="calendar-grid" id="calendarDays"></div>

        <div class="calendar-legend">
            <span><i class="legend-dot" style="background:#3b82f6"></i> Scheduled</span>
            <span><i class="legend-dot" style="background:#22a06b"></i> Completed</span>
            <span><i class="legend-dot" style="background:#dc5555"></i> Cancelled</span>
            <span><i class="legend-dot" style="background:#d99b32"></i> Rescheduled</span>
        </div>

        <div class="calendar-bottom">

            {{-- SELECTED DATE INTERVIEWS --}}
            <div class="daily-schedule">
                <h5 id="selectedDateHeading">Select a date</h5>
                <div id="dailyInterviewList">
                    <p class="text-muted mb-0">Click a calendar date to view its interview schedules.</p>
                </div>
            </div>

            {{-- SCHEDULE ACTION --}}
            <div class="schedule-side">
                <h6><i class="bi bi-calendar-plus me-2"></i>Schedule Interview</h6>
                <p class="small text-muted">
                    Select a date on the calendar to view its schedules or create a new interview.
                </p>

                @if($canSchedule)
                    <a href="{{ route('admin.interviews.create') }}"
                       id="scheduleInterviewButton"
                       class="btn btn-primary w-100">
                        <i class="bi bi-plus-circle me-1"></i>
                        Schedule Interview
                    </a>
                @else
                    <button class="btn btn-secondary w-100" disabled>
                        View Only Access
                    </button>
                @endif
            </div>

        </div>

    </div>

</div>

{{-- INTERVIEW DETAILS MODAL --}}
<div class="modal fade" id="interviewDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Interview Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="mb-3">
                    <small class="text-muted">Applicant</small>
                    <h5 id="detailApplicant" class="mb-1"></h5>
                    <span id="detailTracking" class="text-muted small"></span>
                </div>

                <hr>

                <div class="row g-3">

                    <div class="col-6">
                        <small class="text-muted">Position</small>
                        <div id="detailPosition" class="fw-semibold"></div>
                    </div>

                    <div class="col-6">
                        <small class="text-muted">Interviewer</small>
                        <div id="detailInterviewer" class="fw-semibold"></div>
                    </div>

                    <div class="col-6">
                        <small class="text-muted">Date</small>
                        <div id="detailDate"></div>
                    </div>

                    <div class="col-6">
                        <small class="text-muted">Time</small>
                        <div id="detailTime"></div>
                    </div>

                    <div class="col-6">
                        <small class="text-muted">Interview Type</small>
                        <div id="detailType"></div>
                    </div>

                    <div class="col-6">
                        <small class="text-muted">Status</small>
                        <div id="detailStatus"></div>
                    </div>

                    <div class="col-12" id="venueContainer">
                        <small class="text-muted">Venue</small>
                        <div id="detailVenue"></div>
                    </div>

                    <div class="col-12" id="meetingLinkContainer">
                        <small class="text-muted">Meeting Link</small>
                        <div>
                            <a id="detailMeetingLink" href="#" target="_blank" rel="noopener noreferrer">Join Meeting</a>
                        </div>
                    </div>

                    <div class="col-12" id="instructionsContainer">
                        <small class="text-muted">Instructions</small>
                        <div id="detailInstructions"></div>
                    </div>

                </div>

            </div>

            <div class="modal-footer">

                @if($canEdit)
                    <button type="button"
                            class="btn btn-primary"
                            id="editInterviewButton">
                        <i class="bi bi-pencil-square me-1"></i>
                        Edit Interview
                    </button>
                @endif

                @if($canComplete)
                    <form method="POST" id="completeInterviewForm">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="btn btn-success"
                                id="completeInterviewButton">
                            <i class="bi bi-check-circle me-1"></i>
                            Mark as Completed
                        </button>
                    </form>
                @endif

                @if($canCancel)
                    <button type="button"
                            class="btn btn-danger"
                            id="cancelInterviewButton"
                            data-bs-toggle="modal"
                            data-bs-target="#cancelInterviewModal">
                        <i class="bi bi-x-circle me-1"></i>
                        Cancel Interview
                    </button>
                @endif

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Close
                </button>

            </div>

        </div>
    </div>
</div>

{{-- EDIT INTERVIEW MODAL --}}
<div class="modal fade" id="editInterviewModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <form method="POST" id="editInterviewForm"
                  action="{{ route('admin.interviews.index') }}">
                @csrf
                @method('PUT')

                <input type="hidden" name="application_id" id="editApplicationId">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Interview Schedule
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle me-1"></i>
                        Updating this schedule will send an email notification to the applicant.
                    </div>

                    <h6 class="fw-bold text-primary mb-3">Applicant Information</h6>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Applicant</label>
                            <input type="text" id="editApplicant"
                                   class="form-control" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tracking Number</label>
                            <input type="text" id="editTracking"
                                   class="form-control" readonly>
                        </div>
                    </div>

                    <hr>

                    <h6 class="fw-bold text-primary mb-3">Interview Details</h6>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Interview Type</label>
                            <select name="interview_type" id="editInterviewType"
                                    class="form-select" required>
                                <option value="Face-to-face">Face-to-face</option>
                                <option value="Online">Online</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Interview Date</label>
                            <input type="date" name="interview_date"
                                   id="editInterviewDate"
                                   class="form-control"
                                   min="{{ now()->toDateString() }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Start Time</label>
                            <input type="time" name="start_time"
                                   id="editStartTime"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">End Time</label>
                            <input type="time" name="end_time"
                                   id="editEndTime"
                                   class="form-control" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Assigned Interviewer</label>
                            <select name="interviewer_id" id="editInterviewer"
                                    class="form-select" required>
                                <option value="">Select an interviewer</option>
                                @foreach($interviewers as $interviewer)
                                    <option value="{{ $interviewer->id }}">
                                        {{ $interviewer->name }} — {{ $interviewer->email }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12" id="editVenueField">
                            <label class="form-label">Venue / Office Location</label>
                            <input type="text" name="venue" id="editVenue"
                                   class="form-control">
                        </div>

                        <div class="col-12" id="editMeetingLinkField">
                            <label class="form-label">Online Meeting Link</label>
                            <input type="url" name="meeting_link"
                                   id="editMeetingLink" class="form-control">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Additional Instructions</label>
                            <textarea name="instructions" id="editInstructions"
                                      class="form-control" rows="3"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Save Changes
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- Cancel Interview Modal --}}
<div class="modal fade" id="cancelInterviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" id="cancelInterviewForm">
                @csrf
                @method('PATCH')

                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-x-circle me-2"></i>
                        Cancel Interview
                    </h5>
                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="text-muted">
                        Please provide the reason for cancelling this interview.
                        The applicant will be notified through email.
                    </p>

                    <div class="mb-3">
                        <label for="cancellationReason" class="form-label">
                            Cancellation Reason <span class="text-danger">*</span>
                        </label>

                        <textarea
                            class="form-control"
                            id="cancellationReason"
                            name="cancellation_reason"
                            rows="4"
                            maxlength="1000"
                            required
                            placeholder="Enter the reason for cancellation..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Go Back
                    </button>

                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-1"></i>
                        Confirm Cancellation
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const interviews = @json($calendarEvents);

    const calendarDays = document.getElementById('calendarDays');
    const monthYear = document.getElementById('calendarMonthYear');
    const selectedHeading = document.getElementById('selectedDateHeading');
    const dailyList = document.getElementById('dailyInterviewList');
    const scheduleButton = document.getElementById('scheduleInterviewButton');

    const canSchedule = @json($canSchedule);
    const canEdit = @json($canEdit);

    const canCancel = @json($canCancel);
    const cancelButton = document.getElementById('cancelInterviewButton');
    const cancelForm = document.getElementById('cancelInterviewForm');

    const cancelUrlTemplate = @json(
        route('admin.interviews.cancel', ['interview' => '__ID__'])
    );

    const canComplete = @json($canComplete);
    const completeButton = document.getElementById('completeInterviewButton');
    const completeForm = document.getElementById('completeInterviewForm');

    const completeUrlTemplate = @json(
        route('admin.interviews.complete', ['interview' => '__ID__'])
    );

    const editButton = document.getElementById('editInterviewButton');
    const editForm = document.getElementById('editInterviewForm');

    const editModalElement = document.getElementById('editInterviewModal');
    const editModal = bootstrap.Modal.getOrCreateInstance(editModalElement);

    const detailsModalElement = document.getElementById('interviewDetailsModal');
    const detailsModal = bootstrap.Modal.getOrCreateInstance(detailsModalElement);

    const updateUrlTemplate = @json(route('admin.interviews.update', ['interview' => '__ID__']));

    let displayedDate = new Date();
    let selectedDate = null;
    let currentInterviewId = null;

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function statusClass(status) {
        return {
            'Scheduled': 'event-scheduled',
            'Completed': 'event-completed',
            'Cancelled': 'event-cancelled',
            'Rescheduled': 'event-rescheduled'
        }[status] || 'event-scheduled';
    }

    function getInterviewsForDate(dateString) {
        return interviews.filter(item => item.date === dateString);
    }

    function renderCalendar() {

        const year = displayedDate.getFullYear();
        const month = displayedDate.getMonth();

        monthYear.textContent = displayedDate.toLocaleDateString('en-US', {
            month: 'long',
            year: 'numeric'
        });

        calendarDays.innerHTML = '';

        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);

        const startingDay = (firstDay.getDay() + 6) % 7;
        const totalDays = lastDay.getDate();

        const totalCells = Math.ceil((startingDay + totalDays) / 7) * 7;

        for (let i = 0; i < totalCells; i++) {

            const dayNumber = i - startingDay + 1;

            const cellDate = new Date(year, month, dayNumber);
            const dateString = formatDate(cellDate);

            const isCurrentMonth = dayNumber >= 1 && dayNumber <= totalDays;
            const dayInterviews = getInterviewsForDate(dateString);

            const cell = document.createElement('div');
            cell.className = 'calendar-day';

            if (!isCurrentMonth) {
                cell.classList.add('other-month');
            }

            if (dateString === formatDate(today)) {
                cell.classList.add('today');
            }

            if (dateString === selectedDate) {
                cell.classList.add('selected');
            }

            const number = document.createElement('span');
            number.className = 'day-number';
            number.textContent = cellDate.getDate();

            cell.appendChild(number);

            dayInterviews.slice(0, 2).forEach(interview => {

                const event = document.createElement('button');
                event.type = 'button';
                event.className = `calendar-event ${statusClass(interview.status)}`;

                event.textContent = `${interview.time} ${interview.applicant || 'Applicant'}`;

                event.addEventListener('click', function (event) {
                    event.stopPropagation();
                    showInterviewDetails(interview);
                });

                cell.appendChild(event);

            });

            if (dayInterviews.length > 2) {
                const more = document.createElement('span');
                more.className = 'more-events';
                more.textContent = `+${dayInterviews.length - 2} more`;
                cell.appendChild(more);
            }

            cell.addEventListener('click', function () {
                selectDate(dateString, cellDate);
            });

            calendarDays.appendChild(cell);
        }
    }

    function selectDate(dateString, dateObject) {

        selectedDate = dateString;

        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };

        selectedHeading.textContent = dateObject.toLocaleDateString('en-US', options);

        const dayInterviews = getInterviewsForDate(dateString);

        dailyList.innerHTML = '';

        if (dayInterviews.length === 0) {

            const empty = document.createElement('p');
            empty.className = 'text-muted mb-0';
            empty.textContent = 'No interviews scheduled for this date.';

            dailyList.appendChild(empty);

        } else {

            dayInterviews.forEach(interview => {

                const item = document.createElement('div');
                item.className = 'daily-interview';

                const details = document.createElement('div');

                const applicant = document.createElement('strong');
                applicant.textContent = interview.applicant || 'Applicant';

                const tracking = document.createElement('small');
                tracking.textContent = interview.tracking_number;

                const time = document.createElement('div');
                time.className = 'small text-primary mt-1';
                time.textContent = `${interview.time} - ${interview.end_time}`;

                details.appendChild(applicant);
                details.appendChild(tracking);
                details.appendChild(time);

                const badge = document.createElement('span');
                badge.className = 'badge text-bg-light';
                badge.textContent = interview.status;

                item.appendChild(details);
                item.appendChild(badge);

                item.addEventListener('click', function () {
                    showInterviewDetails(interview);
                });

                dailyList.appendChild(item);

            });

        }

        if (canSchedule && scheduleButton) {
            scheduleButton.href = `{{ route('admin.interviews.create') }}?date=${dateString}`;
        }

        renderCalendar();
    }

    function showInterviewDetails(interview) {

        currentInterviewId = interview.id;

        document.getElementById('detailApplicant').textContent = interview.applicant || 'N/A';
        document.getElementById('detailTracking').textContent = interview.tracking_number || 'N/A';
        document.getElementById('detailPosition').textContent = interview.position || 'N/A';
        document.getElementById('detailInterviewer').textContent = interview.interviewer || 'Unassigned';
        document.getElementById('detailDate').textContent = interview.date;
        document.getElementById('detailTime').textContent = `${interview.time} - ${interview.end_time}`;
        document.getElementById('detailType').textContent = interview.type || 'N/A';
        document.getElementById('detailStatus').textContent = interview.status || 'N/A';

        // Show Edit button only for scheduled interviews.
        if (editButton) {
            editButton.style.display =
                canEdit && interview.status === 'Scheduled' ? '' : 'none';
        }

        if (completeButton) {
            completeButton.style.display =
                canComplete && interview.status === 'Scheduled' ? '' : 'none';
        }

        if (cancelButton) {
            cancelButton.style.display =
                canCancel && interview.status === 'Scheduled' ? '' : 'none';
        }

        document.getElementById('detailVenue').textContent = interview.venue || 'Not specified';

        const venueContainer = document.getElementById('venueContainer');
        venueContainer.style.display = interview.venue ? '' : 'none';

        const meetingLinkContainer = document.getElementById('meetingLinkContainer');
        const meetingLink = document.getElementById('detailMeetingLink');

        if (interview.meeting_link) {
            meetingLink.href = interview.meeting_link;
            meetingLinkContainer.style.display = '';
        } else {
            meetingLinkContainer.style.display = 'none';
        }

        document.getElementById('detailInstructions').textContent =
            interview.instructions || 'No additional instructions.';

        document.getElementById('instructionsContainer').style.display =
            interview.instructions ? '' : 'none';

        const modal = bootstrap.Modal.getOrCreateInstance(
            document.getElementById('interviewDetailsModal')
        );

        modal.show();
    }

    if (completeForm) {
        completeForm.addEventListener('submit', function (e) {
            const interview = interviews.find(
                item => item.id == currentInterviewId
            );

            if (!interview || interview.status !== 'Scheduled') {
                e.preventDefault();
                return;
            }

            if (!confirm('Are you sure you want to mark this interview as completed?')) {
                e.preventDefault();
                return;
            }

            completeForm.action = completeUrlTemplate.replace(
                '__ID__',
                interview.id
            );
        });
    }

    if (cancelForm) {
        cancelForm.addEventListener('submit', function (e) {
            const interview = interviews.find(
                item => item.id == currentInterviewId
            );

            if (!interview || interview.status !== 'Scheduled') {
                e.preventDefault();
                return;
            }

            const reason = document.getElementById('cancellationReason').value.trim();

            if (!reason) {
                e.preventDefault();
                alert('Please enter a cancellation reason.');
                return;
            }

            if (!confirm('Are you sure you want to cancel this interview?')) {
                e.preventDefault();
                return;
            }

            cancelForm.action = cancelUrlTemplate.replace(
                '__ID__',
                interview.id
            );
        });
    }

    // Open the Edit Interview modal with the selected interview details.
    if (editButton) {
        editButton.addEventListener('click', function () {

            const interview = interviews.find(item =>
                item.id == currentInterviewId
            );

            if (!interview || interview.status !== 'Scheduled') {
                return;
            }

            document.getElementById('editApplicationId').value = interview.application_id;
            document.getElementById('editApplicant').value = interview.applicant;
            document.getElementById('editTracking').value = interview.tracking_number;

            document.getElementById('editInterviewType').value = interview.type;
            document.getElementById('editInterviewDate').value = interview.date;
            document.getElementById('editStartTime').value = interview.start_time;
            document.getElementById('editEndTime').value = interview.end_time_raw;
            document.getElementById('editInterviewer').value = interview.interviewer_id || '';

            document.getElementById('editVenue').value = interview.venue || '';
            document.getElementById('editMeetingLink').value = interview.meeting_link || '';
            document.getElementById('editInstructions').value = interview.instructions || '';

            editForm.action = updateUrlTemplate.replace('__ID__', interview.id);

            updateEditLocationFields();

            detailsModal.hide();

            detailsModalElement.addEventListener('hidden.bs.modal', function () {
                editModal.show();
            }, { once: true });
        });
    }

    // Show only the location field appropriate for the interview type.
    function updateEditLocationFields() {
        const type = document.getElementById('editInterviewType').value;

        const venueField = document.getElementById('editVenueField');
        const meetingLinkField = document.getElementById('editMeetingLinkField');

        const venueInput = document.getElementById('editVenue');
        const meetingLinkInput = document.getElementById('editMeetingLink');

        venueField.style.display = type === 'Face-to-face' ? '' : 'none';
        meetingLinkField.style.display = type === 'Online' ? '' : 'none';

        venueInput.required = type === 'Face-to-face';
        meetingLinkInput.required = type === 'Online';
    }

    document.getElementById('editInterviewType').addEventListener(
        'change',
        updateEditLocationFields
    );

    document.getElementById('previousMonth').addEventListener('click', function () {
        displayedDate.setMonth(displayedDate.getMonth() - 1);
        renderCalendar();
    });

    document.getElementById('nextMonth').addEventListener('click', function () {
        displayedDate.setMonth(displayedDate.getMonth() + 1);
        renderCalendar();
    });

    document.getElementById('todayButton').addEventListener('click', function () {
        displayedDate = new Date();
        selectDate(formatDate(today), today);
    });

    renderCalendar();

    // Automatically select today's date when the calendar opens.
    selectDate(formatDate(today), today);

});
</script>

@endsection
