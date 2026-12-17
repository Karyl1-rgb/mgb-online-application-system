
@extends('layouts.public')

@section('title', 'Document Submission')

@section('content')
<div class="public-container py-10">

    <div class="mb-8">
        <a href="{{ route('public.applications.create', $jobPosting->id) }}"
           class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
            ← Back to Personal Information
        </a>

        <h1 class="mt-4 text-3xl font-bold text-slate-900">
            Submit Your Documents
        </h1>

        <p class="mt-2 text-slate-600">
            Upload the documents required for your application.
        </p>
    </div>

    <div class="public-card mb-6 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-indigo-600">STEP 2 OF 2</p>
                <h2 class="mt-1 text-xl font-bold text-slate-900">
                    Document Submission
                </h2>
            </div>
            <span class="rounded-full bg-indigo-100 px-4 py-2 text-sm font-semibold text-indigo-700">
                Final Step
            </span>
        </div>

        <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-200">
            <div class="h-full w-full rounded-full bg-indigo-600"></div>
        </div>
    </div>

    <div class="public-card mb-6 p-6">
        <h2 class="text-lg font-bold text-slate-900">Application Details</h2>

        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <p class="text-sm text-slate-500">Applicant</p>
                <p class="font-semibold text-slate-800">
                    {{ $personalInfo['first_name'] }}
                    {{ $personalInfo['middle_name'] ?? '' }}
                    {{ $personalInfo['last_name'] }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Position</p>
                <p class="font-semibold text-slate-800">
                    {{ $jobPosting->title }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Email Address</p>
                <p class="font-semibold text-slate-800">
                    {{ $personalInfo['email'] }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Place of Assignment</p>
                <p class="font-semibold text-slate-800">
                    {{ $jobPosting->place_of_assignment }}
                </p>
            </div>
        </div>
    </div>

    <form method="POST"
          action="{{ route('public.applications.submit', $jobPosting->id) }}"
          enctype="multipart/form-data">

        @csrf

        <div class="public-card p-6">
            <h2 class="text-xl font-bold text-slate-900">
                Required Documents
            </h2>

            <p class="mt-2 text-sm text-slate-600">
                Please upload the documents listed below. Documents marked
                Required must be submitted before you can complete your application.
            </p>

            <div class="mt-6 space-y-5">

                @forelse($jobPosting->requirements as $requirement)

                    @php
                        $documentName = strtolower($requirement->name);

                        $allowMultiple =
                            str_contains($documentName, 'certificate') ||
                            str_contains($documentName, 'license') ||
                            str_contains($documentName, 'training');
                    @endphp

                    <div class="rounded-xl border border-slate-200 p-5">

                        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                            <label class="font-semibold text-slate-800">
                                {{ $requirement->name }}
                            </label>

                            @if($requirement->is_required)
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Required
                                </span>
                            @else
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                    Optional
                                </span>
                            @endif
                        </div>

                        @if($requirement->description)
                            <p class="mb-3 text-sm text-slate-500">
                                {{ $requirement->description }}
                            </p>
                        @endif

                        <input
                            type="file"
                            name="documents[{{ $requirement->id }}]{{ $allowMultiple ? '[]' : '' }}"
                            accept=".pdf,.jpg,.jpeg,.png"
                            @if($allowMultiple) multiple @endif
                            @if($requirement->is_required) required @endif
                            class="public-input">

                        <p class="mt-2 text-xs text-slate-500">
                            Accepted formats: PDF, JPG, JPEG, PNG.
                            Maximum file size: 5 MB per file.
                            @if($allowMultiple)
                                You may upload multiple files.
                            @else
                                Upload one file.
                            @endif
                        </p>

                        @error('documents.' . $requirement->id)
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        @error('documents.' . $requirement->id . '.*')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                    </div>

                @empty
                    <div class="rounded-xl bg-amber-50 p-5 text-sm text-amber-800">
                        No document requirements have been assigned to this hiring announcement.
                        You may proceed with your application.
                    </div>
                @endforelse

            </div>

            <div class="mt-6 rounded-lg bg-slate-50 p-4 text-sm text-slate-600">
                <strong>Reminder:</strong> Please check your uploaded documents
                before submitting. Once submitted, your application will be
                recorded in the system.
            </div>

            <div class="mt-8 flex flex-col-reverse justify-between gap-3 sm:flex-row">
                <a href="{{ route('public.applications.create', $jobPosting->id) }}"
                   class="rounded-lg border border-slate-300 px-5 py-3 text-center font-semibold text-slate-700 hover:bg-slate-50">
                    Back
                </a>

                <button type="submit"
                        class="public-button">
                    Submit Application
                </button>
            </div>
        </div>
    </form>

</div>
@endsection
