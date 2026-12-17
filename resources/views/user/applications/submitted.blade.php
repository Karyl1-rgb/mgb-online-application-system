
@extends('layouts.public')

@section('title', 'Application Submitted')

@section('content')
<div class="public-container py-16">

    <div class="public-card mx-auto max-w-2xl p-8 text-center">

        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-green-100">
            <span class="text-4xl text-green-600">✓</span>
        </div>

        <h1 class="mt-6 text-3xl font-bold text-slate-900">
            Application Submitted!
        </h1>

        <p class="mt-3 text-slate-600">
            Thank you for applying. Your application has been successfully recorded.
        </p>

        <div class="mt-8 rounded-xl border border-indigo-200 bg-indigo-50 p-6">
            <p class="text-sm font-semibold text-indigo-700">
                YOUR APPLICATION TRACKING NUMBER
            </p>

            <p class="mt-3 text-2xl font-bold tracking-wide text-indigo-900">
                {{ $application->tracking_number }}
            </p>

            <p class="mt-3 text-sm text-indigo-700">
                Please save this tracking number. You will need it together
                with your email address to check your application status.
            </p>
        </div>

        <p class="mt-6 text-sm text-slate-600">
            Applicant:
            <strong>
                {{ $application->first_name }}
                {{ $application->last_name }}
            </strong>
        </p>

        <p class="mt-2 text-sm text-slate-600">
            A confirmation email will be sent to
            <strong>{{ $application->email }}</strong>
            when email delivery is configured.
        </p>

        <div class="mt-8">
            <a href="{{ route('public.job-postings.index') }}"
               class="public-button">
                Back to Careers
            </a>
        </div>

    </div>
</div>
@endsection
