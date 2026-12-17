
@extends('layouts.public')

@section('title', 'Track Application')

@section('content')

<style>
    .tracking-page {
        width: 100%;
        padding: 20px 0 35px;
    }

    .tracking-container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .tracking-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #08766f;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .tracking-breadcrumb:hover {
        color: #003b36;
    }

    .tracking-card {
        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        background: #ffffff;
        border: 1px solid #dce8e4;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 59, 54, 0.07);
        min-height: 440px;
    }

    /* LEFT PANEL */
    .tracking-intro {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #003b36, #08766f);
        color: white;
        padding: 45px 38px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .tracking-intro::after {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border: 35px solid rgba(255,255,255,0.06);
        border-radius: 50%;
        right: -100px;
        bottom: -110px;
    }

    .tracking-intro-content {
        position: relative;
        z-index: 1;
    }

    .tracking-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.14);
        border: 1px solid rgba(255,255,255,0.25);
        border-radius: 13px;
        font-size: 30px;
        margin-bottom: 25px;
    }

    .tracking-label {
        color: #b9e5dc;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .tracking-intro h1 {
        font-size: 30px;
        line-height: 1.3;
        font-weight: 800;
        margin-bottom: 15px;
        color: white;
    }

    .tracking-intro > p {
        color: #e0f0ed;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 28px;
        max-width: 390px;
    }

    .tracking-reminders {
        display: grid;
        gap: 16px;
        margin-top: 5px;
    }

    .tracking-reminder {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .tracking-reminder-icon {
        width: 33px;
        height: 33px;
        min-width: 33px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.13);
        border-radius: 8px;
        font-size: 15px;
    }

    .tracking-reminder strong {
        display: block;
        font-size: 13px;
        color: white;
        margin-bottom: 3px;
    }

    .tracking-reminder span {
        display: block;
        color: #c9e5df;
        font-size: 11px;
        line-height: 1.5;
    }

    /* RIGHT PANEL */
    .tracking-form-panel {
        padding: 42px 45px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .tracking-form-heading {
        margin-bottom: 27px;
    }

    .tracking-form-heading .small-label {
        color: #08766f;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .tracking-form-heading h2 {
        color: #123b36;
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .tracking-form-heading p {
        color: #64736e;
        font-size: 13px;
        line-height: 1.7;
        margin: 0;
    }

    .tracking-error {
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #be123c;
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .tracking-field {
        margin-bottom: 20px;
    }

    .tracking-field label {
        display: block;
        color: #263d38;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .tracking-field input {
        width: 100%;
        height: 48px;
        border: 1px solid #cbdad5;
        border-radius: 7px;
        padding: 0 14px;
        color: #263d38;
        background: #ffffff;
        font-size: 14px;
        outline: none;
        transition: 0.2s ease;
    }

    .tracking-field input::placeholder {
        color: #9aa9a3;
    }

    .tracking-field input:focus {
        border-color: #08766f;
        box-shadow: 0 0 0 3px rgba(8,118,111,0.10);
    }

    .tracking-field input.is-invalid {
        border-color: #dc2626;
    }

    .tracking-field .field-error {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .tracking-submit {
        width: 100%;
        height: 49px;
        border: none;
        border-radius: 7px;
        background: #003b36;
        color: white;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s ease;
        margin-top: 3px;
    }

    .tracking-submit:hover {
        background: #08766f;
        box-shadow: 0 5px 13px rgba(0,59,54,0.15);
    }

    .tracking-submit span {
        margin-left: 7px;
    }

    .tracking-security {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #75847e;
        font-size: 11px;
        margin-top: 18px;
        line-height: 1.5;
    }

    .tracking-security strong {
        color: #08766f;
    }

    .tracking-bottom-link {
        display: block;
        text-align: center;
        margin-top: 22px;
        color: #08766f;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .tracking-bottom-link:hover {
        color: #003b36;
        text-decoration: underline;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .tracking-page {
            padding: 10px 0 25px;
        }

        .tracking-card {
            grid-template-columns: 1fr;
        }

        .tracking-intro {
            padding: 30px 25px;
        }

        .tracking-intro h1 {
            font-size: 25px;
        }

        .tracking-icon {
            width: 55px;
            height: 55px;
            font-size: 25px;
            margin-bottom: 18px;
        }

        .tracking-intro > p {
            margin-bottom: 20px;
        }

        .tracking-reminders {
            gap: 12px;
        }

        .tracking-form-panel {
            padding: 30px 25px;
        }
    }

    @media (max-width: 480px) {
        .tracking-intro,
        .tracking-form-panel {
            padding: 25px 20px;
        }

        .tracking-intro h1 {
            font-size: 23px;
        }

        .tracking-form-heading h2 {
            font-size: 21px;
        }
    }
</style>

<div class="tracking-page">

    <div class="tracking-container">

        {{-- Back to Careers --}}
        <a href="{{ route('public.job-postings.index') }}"
           class="tracking-breadcrumb">
            <span>←</span>
            Back to Careers
        </a>

        <div class="tracking-card">

            {{-- LEFT: INTRODUCTION --}}
            <div class="tracking-intro">

                <div class="tracking-intro-content">

                    <div class="tracking-icon">
                        📋
                    </div>

                    <div class="tracking-label">
                        Applicant Portal
                    </div>

                    <h1>
                        Track Your Application
                    </h1>

                    <p>
                        Stay informed about your recruitment progress.
                        Enter your application details to securely
                        retrieve your application status and updates.
                    </p>

                    <div class="tracking-reminders">

                        <div class="tracking-reminder">
                            <div class="tracking-reminder-icon">
                                🔖
                            </div>

                            <div>
                                <strong>Tracking Number</strong>
                                <span>
                                    Use the tracking number provided
                                    after submitting your application.
                                </span>
                            </div>
                        </div>

                        <div class="tracking-reminder">
                            <div class="tracking-reminder-icon">
                                ✉️
                            </div>

                            <div>
                                <strong>Registered Email Address</strong>
                                <span>
                                    Enter the same email address
                                    you used when applying.
                                </span>
                            </div>
                        </div>

                        <div class="tracking-reminder">
                            <div class="tracking-reminder-icon">
                                🔒
                            </div>

                            <div>
                                <strong>Secure Access</strong>
                                <span>
                                    Both details are required to
                                    access your application information.
                                </span>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            {{-- RIGHT: TRACKING FORM --}}
            <div class="tracking-form-panel">

                <div class="tracking-form-heading">

                    <div class="small-label">
                        Application Tracking
                    </div>

                    <h2>
                        Check Your Application Status
                    </h2>

                    <p>
                        Please provide the following information
                        to continue.
                    </p>

                </div>

                {{-- General Tracking Error --}}
                @if ($errors->has('tracking'))
                    <div class="tracking-error">
                        <strong>Unable to find application.</strong>
                        <div class="mt-1">
                            {{ $errors->first('tracking') }}
                        </div>
                    </div>
                @endif

                <form action="{{ route('public.applications.track.submit') }}"
                      method="POST">

                    @csrf

                    {{-- Tracking Number --}}
                    <div class="tracking-field">

                        <label for="tracking_number">
                            Application Tracking Number
                        </label>

                        <input
                            type="text"
                            name="tracking_number"
                            id="tracking_number"
                            value="{{ old('tracking_number') }}"
                            class="@error('tracking_number') is-invalid @enderror"
                            placeholder="Example: APP-XXXXXXXXXX"
                            maxlength="30"
                            autocomplete="off"
                            required
                        >

                        @error('tracking_number')
                            <p class="field-error">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Registered Email --}}
                    <div class="tracking-field">

                        <label for="email">
                            Registered Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            class="@error('email') is-invalid @enderror"
                            placeholder="Enter your registered email"
                            autocomplete="email"
                            required
                        >

                        @error('email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="tracking-submit">
                        Track Application
                        <span>→</span>
                    </button>

                </form>

                <div class="tracking-security">
                    <span>🔐</span>
                    <span>
                        Your application information is accessed
                        using your tracking number and registered email.
                    </span>
                </div>

                <a href="{{ route('public.job-postings.index') }}"
                   class="tracking-bottom-link">
                    ← Back to Careers
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
