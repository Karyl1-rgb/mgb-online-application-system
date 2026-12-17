
@extends('layouts.public')

@section('title', 'Application Tracking Result')

@section('content')

@php
    $uploadedTypes = $application->documents
        ->pluck('document_type')
        ->map(fn ($type) => strtolower(trim($type)))
        ->unique();

    $missingRequirements = $application->jobPosting->requirements
        ->filter(function ($requirement) use ($uploadedTypes) {
            return !$uploadedTypes->contains(strtolower(trim($requirement->name)));
        });

    $uploadableRequirements = $missingRequirements->filter(function ($requirement) {
        return strtolower(trim($requirement->submission_type))
            === 'required - allow later submission';
    });

    $statusColors = [
        'Submitted' => 'bg-blue-50 text-blue-700 border-blue-200',
        'Under Review' => 'bg-amber-50 text-amber-700 border-amber-200',
        'Qualified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'Disqualified' => 'bg-red-50 text-red-700 border-red-200',
        'For Compliance' => 'bg-orange-50 text-orange-700 border-orange-200',
        'Accepted' => 'bg-green-50 text-green-700 border-green-200',
        'Rejected' => 'bg-red-50 text-red-700 border-red-200',
    ];

    $statusClass = $statusColors[$application->status]
        ?? 'bg-white/10 text-white border-white/20';
@endphp

<div class="min-h-screen bg-slate-50 px-4 py-8 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl">

        {{-- PAGE HEADING --}}
        <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>
                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-teal-700">
                    Applicant Portal
                </p>

                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    Application Tracking
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Monitor your application status and receive updates from the Recruitment Office.
                </p>
            </div>

            <a href="{{ route('public.applications.track') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-teal-700 hover:bg-teal-50 hover:text-teal-800">

                <i class="bi bi-arrow-left"></i>
                Back to Tracking
            </a>

        </div>

        {{-- APPLICATION STATUS --}}
        <div class="mb-7 overflow-hidden rounded-2xl p-6 text-white shadow-lg md:p-8"
             style="background: linear-gradient(90deg, #004D46 0%, #087C72 100%);">

            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">

                <div>
                    <div class="flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-teal-100">
                        <i class="bi bi-activity"></i>
                        Current Application Status
                    </div>

                    <div class="mt-4">
                        <span class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-bold {{ $statusClass }}">
                            <i class="bi bi-circle-fill text-[8px]"></i>
                            {{ $application->status }}
                        </span>
                    </div>

                    <p class="mt-4 text-sm text-teal-50">
                        Please check this page regularly for updates regarding your application.
                    </p>
                </div>

                <div class="rounded-xl border border-white/20 bg-white/10 p-5 md:min-w-80">

                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-100">
                        Your Tracking Number
                    </p>

                    <div class="mt-2 flex items-center justify-between gap-3">

                        <p class="break-all text-xl font-extrabold tracking-wide">
                            {{ $application->tracking_number }}
                        </p>

                        <button type="button"
                                onclick="copyTrackingNumber()"
                                title="Copy tracking number"
                                class="shrink-0 rounded-lg bg-white/15 p-2.5 transition hover:bg-white/25">

                            <i id="copyIcon" class="bi bi-copy"></i>
                        </button>

                    </div>

                    <p class="mt-2 text-xs text-teal-100">
                        Keep this number for future inquiries.
                    </p>

                    <input type="hidden"
                           id="trackingNumber"
                           value="{{ $application->tracking_number }}">

                </div>

            </div>
        </div>

        {{-- MAIN CONTENT --}}
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-5">

            {{-- LEFT COLUMN --}}
            <div class="space-y-6 lg:col-span-3">

                {{-- APPLICATION INFORMATION --}}
                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                    <div class="flex items-center gap-3 border-b border-slate-200 px-6 py-4">

                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-teal-50 text-teal-800">
                            <i class="bi bi-briefcase text-xl"></i>
                        </div>

                        <div>
                            <h2 class="font-bold text-slate-800">
                                Application Information
                            </h2>
                            <p class="text-xs text-slate-500">
                                Details of the position you applied for
                            </p>
                        </div>

                    </div>

                    <div class="grid gap-6 p-6 sm:grid-cols-2">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Position Applied For
                            </p>
                            <p class="mt-1 font-bold text-slate-800">
                                {{ $application->jobPosting->position->title ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Hiring Announcement
                            </p>
                            <p class="mt-1 font-bold text-slate-800">
                                {{ $application->jobPosting->title ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Date Submitted
                            </p>
                            <p class="mt-1 font-bold text-slate-800">
                                {{ $application->created_at->format('F d, Y') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Registered Email
                            </p>
                            <p class="mt-1 break-all font-bold text-slate-800">
                                {{ $application->email }}
                            </p>
                        </div>

                    </div>
                </section>

                {{-- INTERVIEW APPOINTMENTS --}}
                <section class="overflow-hidden rounded-xl border border-blue-200 bg-white shadow-sm">

                    <div class="flex items-center gap-3 border-b border-blue-100 bg-blue-50 px-6 py-4">

                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-700 text-white">
                            <i class="bi bi-calendar2-check text-xl"></i>
                        </div>

                        <div>
                            <h2 class="font-bold text-slate-800">
                                Interview Appointment
                            </h2>
                            <p class="text-xs text-slate-500">
                                Your scheduled interview details
                            </p>
                        </div>

                    </div>

                    <div class="p-6">

                        @if($application->interviews->isNotEmpty())

                            <div class="space-y-5">

                                @foreach($application->interviews as $interview)

                                    <div class="rounded-xl border border-slate-200 p-5">

                                        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">

                                            <h3 class="font-bold text-slate-800">
                                                Interview Schedule
                                            </h3>

                                            <span class="rounded-full px-3 py-1 text-xs font-bold
                                                {{ $interview->status === 'Scheduled'
                                                    ? 'bg-blue-100 text-blue-800'
                                                    : ($interview->status === 'Completed'
                                                        ? 'bg-emerald-100 text-emerald-800'
                                                        : ($interview->status === 'Cancelled'
                                                            ? 'bg-red-100 text-red-800'
                                                            : 'bg-amber-100 text-amber-800')) }}">
                                                {{ $interview->status }}
                                            </span>

                                        </div>

                                        <div class="space-y-4">

                                            <div class="flex items-start gap-3">
                                                <i class="bi bi-calendar-event mt-1 text-lg text-blue-700"></i>
                                                <div>
                                                    <p class="text-xs font-semibold uppercase text-slate-400">
                                                        Interview Date
                                                    </p>
                                                    <p class="font-bold text-slate-800">
                                                        {{ $interview->interview_date->format('F d, Y') }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="flex items-start gap-3">
                                                <i class="bi bi-clock mt-1 text-lg text-blue-700"></i>
                                                <div>
                                                    <p class="text-xs font-semibold uppercase text-slate-400">
                                                        Interview Time
                                                    </p>
                                                    <p class="font-bold text-slate-800">
                                                        {{ \Carbon\Carbon::parse($interview->start_time)->format('h:i A') }}
                                                        -
                                                        {{ \Carbon\Carbon::parse($interview->end_time)->format('h:i A') }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="flex items-start gap-3">
                                                <i class="bi bi-person-badge mt-1 text-lg text-blue-700"></i>
                                                <div>
                                                    <p class="text-xs font-semibold uppercase text-slate-400">
                                                        Assigned Interviewer
                                                    </p>
                                                    <p class="font-bold text-slate-800">
                                                        {{ $interview->interviewer->name ?? 'Not assigned' }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="flex items-start gap-3">
                                                <i class="bi bi-camera-video mt-1 text-lg text-blue-700"></i>
                                                <div>
                                                    <p class="text-xs font-semibold uppercase text-slate-400">
                                                        Interview Type
                                                    </p>
                                                    <p class="font-bold text-slate-800">
                                                        {{ $interview->interview_type }}
                                                    </p>
                                                </div>
                                            </div>

                                            @if($interview->interview_type === 'Face-to-face')

                                                <div class="flex items-start gap-3">
                                                    <i class="bi bi-geo-alt mt-1 text-lg text-blue-700"></i>
                                                    <div>
                                                        <p class="text-xs font-semibold uppercase text-slate-400">
                                                            Interview Venue
                                                        </p>
                                                        <p class="font-bold text-slate-800">
                                                            {{ $interview->venue }}
                                                        </p>
                                                    </div>
                                                </div>

                                            @elseif($interview->interview_type === 'Online')

                                                <div class="flex items-start gap-3">
                                                    <i class="bi bi-link-45deg mt-1 text-lg text-blue-700"></i>
                                                    <div class="min-w-0">
                                                        <p class="text-xs font-semibold uppercase text-slate-400">
                                                            Online Meeting Link
                                                        </p>
                                                        <a href="{{ $interview->meeting_link }}"
                                                           target="_blank"
                                                           rel="noopener noreferrer"
                                                           class="break-all font-semibold text-blue-700 underline hover:text-blue-900">
                                                            Join Online Interview
                                                        </a>
                                                    </div>
                                                </div>

                                            @endif

                                            @if($interview->instructions)

                                                <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">

                                                    <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-amber-800">
                                                        <i class="bi bi-info-circle-fill"></i>
                                                        Additional Instructions
                                                    </p>

                                                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-amber-900">
                                                        {{ $interview->instructions }}
                                                    </p>

                                                </div>

                                            @endif

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @else

                            <div class="py-8 text-center">

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-blue-50 text-blue-700">
                                    <i class="bi bi-calendar-x text-2xl"></i>
                                </div>

                                <p class="mt-3 font-bold text-slate-700">
                                    No Interview Scheduled Yet
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    If you are scheduled for an interview, the details will appear here. Please check this page regularly.
                                </p>

                            </div>

                        @endif

                    </div>
                </section>

                {{-- APPLICANT INFORMATION --}}
                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                    <div class="flex items-center gap-3 border-b border-slate-200 px-6 py-4">

                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-teal-50 text-teal-800">
                            <i class="bi bi-person-vcard text-xl"></i>
                        </div>

                        <div>
                            <h2 class="font-bold text-slate-800">
                                Applicant Information
                            </h2>
                            <p class="text-xs text-slate-500">
                                Your personal information
                            </p>
                        </div>

                    </div>

                    <div class="grid gap-6 p-6 sm:grid-cols-2">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Full Name
                            </p>
                            <p class="mt-1 font-bold text-slate-800">
                                {{ $application->first_name }}
                                {{ $application->middle_name }}
                                {{ $application->last_name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Contact Number
                            </p>
                            <p class="mt-1 font-bold text-slate-800">
                                {{ $application->contact_number }}
                            </p>
                        </div>

                    </div>
                </section>

                {{-- SUBMITTED DOCUMENTS --}}
                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                    <div class="flex items-center gap-3 border-b border-slate-200 px-6 py-4">

                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-teal-50 text-teal-800">
                            <i class="bi bi-folder-check text-xl"></i>
                        </div>

                        <div>
                            <h2 class="font-bold text-slate-800">
                                Submitted Documents
                            </h2>
                            <p class="text-xs text-slate-500">
                                Documents successfully uploaded with your application
                            </p>
                        </div>

                    </div>

                    <div class="p-6">

                        @if($application->documents->count())

                            <div class="space-y-3">

                                @foreach($application->documents as $document)

                                    <div class="flex items-center justify-between gap-3 rounded-lg border border-slate-200 p-4 transition hover:border-teal-200 hover:bg-teal-50/40">

                                        <div class="flex min-w-0 items-center gap-3">

                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-teal-50 text-teal-700">
                                                <i class="bi bi-file-earmark-text text-xl"></i>
                                            </div>

                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-800">
                                                    {{ $document->document_type }}
                                                </p>

                                                <p class="break-all text-xs text-slate-500">
                                                    {{ $document->original_filename }}
                                                </p>
                                            </div>

                                        </div>

                                        <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Uploaded
                                        </span>

                                    </div>

                                @endforeach

                            </div>

                        @else

                            <div class="rounded-lg bg-slate-50 p-7 text-center">
                                <i class="bi bi-folder2-open text-3xl text-slate-400"></i>

                                <p class="mt-3 font-semibold text-slate-700">
                                    No documents uploaded yet
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Your submitted documents will appear here.
                                </p>
                            </div>

                        @endif

                    </div>
                </section>

            </div>

            {{-- RIGHT COLUMN --}}
            <div class="space-y-6 lg:col-span-2">

                {{-- RECRUITMENT OFFICE MESSAGES --}}
                <section class="overflow-hidden rounded-xl border border-teal-200 bg-white shadow-sm">

                    <div class="border-b border-teal-100 bg-teal-50 px-5 py-4">

                        <div class="flex items-center gap-3">

                            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-teal-700 text-white">
                                <i class="bi bi-chat-left-text text-xl"></i>
                            </div>

                            <div>
                                <h2 class="font-bold text-slate-800">
                                    Recruitment Office Messages
                                </h2>
                                <p class="text-xs text-slate-500">
                                    Announcements and application updates
                                </p>
                            </div>

                        </div>

                    </div>

                    <div class="p-5">

                        @forelse($application->messages as $message)

                            <div class="mb-4 rounded-xl border border-slate-200 p-4 last:mb-0">

                                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">

                                    <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-bold text-teal-800">
                                        {{ $message->type }}
                                    </span>

                                    <span class="text-xs text-slate-400">
                                        {{ $message->created_at->format('M d, Y') }}
                                    </span>

                                </div>

                                <h3 class="font-bold text-slate-800">
                                    {{ $message->title }}
                                </h3>

                                <p class="mt-2 whitespace-pre-line break-words text-sm leading-relaxed text-slate-600">{{ $message->message }}</p>

                                @if($message->response_deadline)

                                    <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3">

                                        <div class="flex items-center gap-2 text-amber-700">
                                            <i class="bi bi-calendar-event"></i>
                                            <span class="text-xs font-bold uppercase tracking-wide">
                                                Response Deadline
                                            </span>
                                        </div>

                                        <p class="mt-1 font-bold text-amber-900">
                                            {{ $message->response_deadline->format('F d, Y') }}
                                        </p>

                                    </div>

                                @endif

                            </div>

                        @empty

                            <div class="py-8 text-center">

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-teal-50 text-teal-700">
                                    <i class="bi bi-chat-square-dots text-2xl"></i>
                                </div>

                                <p class="mt-3 font-bold text-slate-700">
                                    No messages yet
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Messages from the Recruitment Office will appear here.
                                </p>

                            </div>

                        @endforelse

                    </div>
                </section>

                {{-- PENDING DOCUMENTS --}}
                <section class="overflow-hidden rounded-xl border border-teal-200 bg-white shadow-sm">

                    <div class="border-b border-teal-100 bg-teal-50 px-5 py-4">

                        <div class="flex items-center gap-3">

                            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-teal-700 text-white">
                                <i class="bi bi-file-earmark-plus text-xl"></i>
                            </div>

                            <div>
                                <h2 class="font-bold text-slate-800">
                                    Pending Documents
                                </h2>
                                <p class="text-xs text-slate-500">
                                    Submit additional documents when permitted
                                </p>
                            </div>

                        </div>

                    </div>

                    <div class="p-5">

                        @if(session('success'))
                            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-700">
                                <i class="bi bi-check-circle-fill mr-2"></i>
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($missingRequirements->count())

                            <form action="{{ route('public.applications.documents.upload') }}"
                                  method="POST"
                                  enctype="multipart/form-data">

                                @csrf

                                <input type="hidden"
                                       name="tracking_number"
                                       value="{{ $application->tracking_number }}">

                                <input type="hidden"
                                       name="email"
                                       value="{{ $application->email }}">

                                @error('upload')
                                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="space-y-4">

                                    @foreach($missingRequirements as $requirement)

                                        @php
                                            $isUploadable = strtolower(trim($requirement->submission_type))
                                                === 'required - allow later submission';

                                            $documentName = strtolower($requirement->name);

                                            $allowMultiple =
                                                str_contains($documentName, 'certificate') ||
                                                str_contains($documentName, 'license') ||
                                                str_contains($documentName, 'training');
                                        @endphp

                                        <div class="rounded-lg border border-slate-200 p-4">

                                            <div class="mb-3">

                                                <p class="font-bold text-slate-800">
                                                    {{ $requirement->name }}
                                                </p>

                                                <span class="mt-2 inline-block rounded-full px-3 py-1 text-xs font-bold
                                                    {{ $requirement->submission_type === 'Required - Allow Later Submission'
                                                        ? 'bg-amber-100 text-amber-800'
                                                        : ($requirement->submission_type === 'Optional'
                                                            ? 'bg-slate-100 text-slate-600'
                                                            : 'bg-red-50 text-red-700') }}">

                                                    {{ $requirement->submission_type }}

                                                </span>

                                            </div>

                                            @if($isUploadable)

                                                <input type="file"
                                                       name="documents[{{ $requirement->id }}]{{ $allowMultiple ? '[]' : '' }}"
                                                       accept=".pdf,.jpg,.jpeg,.png"
                                                       {{ $allowMultiple ? 'multiple' : '' }}
                                                       class="block w-full rounded-lg border border-slate-300 bg-slate-50 p-2 text-sm text-slate-600 focus:border-teal-600 focus:outline-none">

                                                <p class="mt-2 text-xs text-slate-500">
                                                    PDF, JPG, JPEG, PNG. Maximum 5 MB per file.

                                                    @if($allowMultiple)
                                                        Multiple files are allowed.
                                                    @endif
                                                </p>

                                            @else

                                                <p class="text-sm leading-relaxed text-red-600">
                                                    This document must be submitted during the initial application. Please contact the Recruitment Office for assistance.
                                                </p>

                                            @endif

                                        </div>

                                    @endforeach

                                </div>

                                {{-- SUBMIT BUTTON --}}
                                @if($uploadableRequirements->isNotEmpty())

                                    <div class="mt-5 border-t border-slate-200 pt-5">

                                        <p class="mb-3 text-sm text-slate-500">
                                            After selecting your files, click the button below to submit your pending documents.
                                        </p>

                                        <button type="submit"
                                                class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#004D46] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#087C72]">

                                            <i class="bi bi-cloud-arrow-up text-lg"></i>
                                            Submit Pending Documents

                                        </button>

                                    </div>

                                @else

                                    <p class="mt-4 rounded-lg bg-slate-50 p-3 text-sm text-slate-500">
                                        No additional documents are available for later submission.
                                    </p>

                                @endif

                            </form>

                        @else

                            <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-5 text-center">

                                <i class="bi bi-check-circle-fill text-3xl text-emerald-600"></i>

                                <p class="mt-3 font-bold text-emerald-800">
                                    All listed documents have been submitted.
                                </p>

                                <p class="mt-1 text-xs text-emerald-700">
                                    There are no pending documents at this time.
                                </p>

                            </div>

                        @endif

                    </div>
                </section>

                {{-- IMPORTANT REMINDER --}}
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                    <div class="flex items-start gap-3">

                        <i class="bi bi-info-circle-fill mt-0.5 text-lg text-teal-700"></i>

                        <div>
                            <h3 class="font-bold text-slate-800">
                                Important Reminder
                            </h3>

                            <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                Keep your tracking number and registered email address. Check this page regularly for application updates and messages from the Recruitment Office.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

<script>
    function copyTrackingNumber() {
        const trackingNumber = document.getElementById('trackingNumber').value;
        const copyIcon = document.getElementById('copyIcon');

        navigator.clipboard.writeText(trackingNumber).then(() => {
            copyIcon.className = 'bi bi-check2';

            setTimeout(() => {
                copyIcon.className = 'bi bi-copy';
            }, 2000);
        }).catch(() => {
            alert('Unable to copy the tracking number. Please copy it manually.');
        });
    }
</script>

@endsection
