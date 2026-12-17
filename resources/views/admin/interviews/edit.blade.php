
@extends('layouts.admin')

@section('title', 'Edit Interview')
@section('page-heading', 'EDIT INTERVIEW')

@section('content')

<style>
    .interview-form-card {
        background: #fff;
        border: 1px solid #e5e9ef;
        border-radius: 10px;
        padding: 25px;
    }

    .form-section-title {
        color: #173b63;
        font-size: 15px;
        font-weight: 700;
        border-bottom: 1px solid #e5e9ef;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    .form-label {
        color: #40536a;
        font-weight: 600;
        font-size: 13px;
    }

    .form-control, .form-select {
        min-height: 42px;
        border-color: #dce3eb;
    }

    textarea.form-control {
        min-height: 100px;
    }

    .applicant-information {
        background: #f4f7fb;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
    }

    .applicant-information strong {
        color: #26394e;
    }
</style>

<div class="mb-3">
    <a href="{{ route('admin.interviews.index') }}"
       class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back to Calendar
    </a>
</div>

<div class="interview-form-card">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Edit Interview Schedule</h5>
        <p class="text-muted small mb-0">
            Update the interview details below. The applicant will receive an email notification after saving.
        </p>
    </div>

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

    <form method="POST"
          action="{{ route('admin.interviews.update', $interview->id) }}">
        @csrf
        @method('PUT')

        {{-- APPLICANT INFORMATION --}}
        <h6 class="form-section-title">
            <i class="bi bi-person-fill me-2"></i>Applicant Information
        </h6>

        <input type="hidden"
               name="application_id"
               value="{{ $interview->application_id }}">

        <div class="applicant-information">
            <div class="row g-3">

                <div class="col-md-4">
                    <small class="text-muted">Applicant Name</small>
                    <div>
                        <strong>
                            {{ $interview->application->first_name }}
                            {{ $interview->application->last_name }}
                        </strong>
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Tracking Number</small>
                    <div>
                        <strong>{{ $interview->application->tracking_number }}</strong>
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Position Applied For</small>
                    <div>
                        <strong>
                            {{ $interview->application->jobPosting->position->title ?? 'N/A' }}
                        </strong>
                    </div>
                </div>

                <div class="col-md-12">
                    <small class="text-muted">Email Address</small>
                    <div>
                        <strong>{{ $interview->application->email }}</strong>
                    </div>
                </div>

            </div>
        </div>

        <hr class="my-4">

        {{-- INTERVIEW DETAILS --}}
        <h6 class="form-section-title">
            <i class="bi bi-calendar-event me-2"></i>Interview Details
        </h6>

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">
                    Interview Type <span class="text-danger">*</span>
                </label>

                <select name="interview_type"
                        id="interview_type"
                        class="form-select"
                        required>

                    <option value="">Select interview type</option>

                    <option value="Face-to-face"
                        @selected(old('interview_type', $interview->interview_type) === 'Face-to-face')>
                        Face-to-face
                    </option>

                    <option value="Online"
                        @selected(old('interview_type', $interview->interview_type) === 'Online')>
                        Online
                    </option>

                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    Interview Date <span class="text-danger">*</span>
                </label>

                <input type="date"
                       name="interview_date"
                       class="form-control"
                       value="{{ old('interview_date', $interview->interview_date->format('Y-m-d')) }}"
                       min="{{ now()->toDateString() }}"
                       required>
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    Start Time <span class="text-danger">*</span>
                </label>

                <input type="time"
                       name="start_time"
                       class="form-control"
                       value="{{ old('start_time', substr($interview->start_time, 0, 5)) }}"
                       required>
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    End Time <span class="text-danger">*</span>
                </label>

                <input type="time"
                       name="end_time"
                       class="form-control"
                       value="{{ old('end_time', substr($interview->end_time, 0, 5)) }}"
                       required>
            </div>

            <div class="col-md-12">
                <label class="form-label">
                    Assigned Interviewer <span class="text-danger">*</span>
                </label>

                <select name="interviewer_id"
                        class="form-select"
                        required>

                    <option value="">Select an interviewer</option>

                    @foreach($interviewers as $interviewer)
                        <option value="{{ $interviewer->id }}"
                            @selected(old('interviewer_id', $interview->interviewer_id) == $interviewer->id)>
                            {{ $interviewer->name }} — {{ $interviewer->email }}
                        </option>
                    @endforeach

                </select>
            </div>

        </div>

        <hr class="my-4">

        {{-- LOCATION --}}
        <h6 class="form-section-title">
            <i class="bi bi-geo-alt-fill me-2"></i>Interview Location
        </h6>

        <div class="row g-3">

            <div class="col-md-12" id="venueField" style="display:none;">
                <label class="form-label">
                    Venue / Office Location <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="venue"
                       class="form-control"
                       value="{{ old('venue', $interview->venue) }}"
                       placeholder="Enter interview venue">
            </div>

            <div class="col-md-12" id="meetingLinkField" style="display:none;">
                <label class="form-label">
                    Online Meeting Link <span class="text-danger">*</span>
                </label>

                <input type="url"
                       name="meeting_link"
                       class="form-control"
                       value="{{ old('meeting_link', $interview->meeting_link) }}"
                       placeholder="https://example.com/meeting">
            </div>

        </div>

        <hr class="my-4">

        {{-- INSTRUCTIONS --}}
        <h6 class="form-section-title">
            <i class="bi bi-info-circle-fill me-2"></i>Additional Instructions
        </h6>

        <div class="mb-4">
            <label class="form-label">Instructions for Applicant</label>

            <textarea name="instructions"
                      class="form-control"
                      placeholder="Enter interview reminders, documents to bring, or other instructions...">{{ old('instructions', $interview->instructions) }}</textarea>
        </div>

        {{-- ACTIONS --}}
        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('admin.interviews.index') }}"
               class="btn btn-outline-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Update Interview Schedule
            </button>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const interviewType = document.getElementById('interview_type');
    const venueField = document.getElementById('venueField');
    const meetingLinkField = document.getElementById('meetingLinkField');

    function updateInterviewType() {

        const type = interviewType.value;

        venueField.style.display =
            type === 'Face-to-face' ? 'block' : 'none';

        meetingLinkField.style.display =
            type === 'Online' ? 'block' : 'none';

        venueField.querySelector('input').required =
            type === 'Face-to-face';

        meetingLinkField.querySelector('input').required =
            type === 'Online';
    }

    interviewType.addEventListener('change', updateInterviewType);

    updateInterviewType();

});
</script>

@endsection
