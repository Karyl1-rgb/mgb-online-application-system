
@extends('layouts.public')

@section('title', 'Personal Information | MGB Online Application Portal')

@section('content')

<style>
    :root {
        --mgb-dark: #003b36;
        --mgb-teal: #08766f;
        --mgb-light: #eaf2f1;
        --mgb-border: #d8e6e2;
        --mgb-text: #172d46;
    }

    .application-page {
        max-width: 1050px;
        margin: 0 auto;
        color: var(--mgb-text);
    }

    .application-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--mgb-teal);
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        margin-bottom: 25px;
    }

    .application-back:hover {
        color: var(--mgb-dark);
    }

    .application-heading {
        margin-bottom: 28px;
    }

    .application-eyebrow {
        color: var(--mgb-teal);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.4px;
        text-transform: uppercase;
    }

    .application-heading h1 {
        color: var(--mgb-dark);
        font-size: 30px;
        font-weight: 800;
        margin-top: 8px;
        margin-bottom: 8px;
    }

    .application-heading p {
        color: #64736e;
        font-size: 14px;
    }

    .application-heading strong {
        color: var(--mgb-dark);
    }

    .application-card {
        background: #fff;
        border: 1px solid var(--mgb-border);
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0, 59, 54, .05);
    }

    /* Progress */

    .progress-card {
        padding: 23px 26px;
        margin-bottom: 25px;
    }

    .progress-labels {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 15px;
        font-size: 13px;
    }

    .progress-labels strong {
        color: var(--mgb-dark);
    }

    .progress-labels span {
        color: #71817c;
    }

    .progress-track {
        width: 100%;
        height: 8px;
        background: #e5ece9;
        border-radius: 20px;
        overflow: hidden;
    }

    .progress-fill {
        width: 50%;
        height: 100%;
        background: var(--mgb-teal);
        border-radius: 20px;
    }

    .progress-steps {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-top: 18px;
    }

    .progress-step {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: #8a9692;
    }

    .progress-step.active {
        color: var(--mgb-dark);
        font-weight: 700;
    }

    .step-number {
        width: 32px;
        height: 32px;
        min-width: 32px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #e8eeec;
        color: #75827e;
        font-weight: 700;
    }

    .progress-step.active .step-number {
        background: var(--mgb-dark);
        color: white;
    }

    /* Form sections */

    .form-section {
        padding: 28px 30px;
        border-bottom: 1px solid #e7eeeb;
    }

    .section-heading {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin-bottom: 25px;
    }

    .section-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        display: grid;
        place-items: center;
        background: var(--mgb-light);
        color: var(--mgb-teal);
        border-radius: 9px;
        font-size: 19px;
    }

    .section-heading h2 {
        color: var(--mgb-dark);
        font-size: 19px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .section-heading p {
        color: #71817c;
        font-size: 13px;
        margin: 0;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .form-field {
        min-width: 0;
    }

    .form-field.span-2 {
        grid-column: span 2;
    }

    .form-field.span-3 {
        grid-column: span 3;
    }

    .form-label {
        display: block;
        color: #344b46;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .required-mark {
        color: #dc2626;
    }

    .application-input {
        display: block;
        width: 100%;
        min-height: 45px;
        padding: 10px 13px;
        border: 1px solid #cbdad5;
        border-radius: 7px;
        background: #fff;
        color: var(--mgb-text);
        font-size: 14px;
        outline: none;
        transition: .2s ease;
    }

    .application-input::placeholder {
        color: #9aa9a3;
    }

    .application-input:focus {
        border-color: var(--mgb-teal);
        box-shadow: 0 0 0 3px rgba(8, 118, 111, .10);
    }

    textarea.application-input {
        min-height: 100px;
        resize: vertical;
    }

    .field-error {
        color: #dc2626;
        font-size: 12px;
        margin-top: 5px;
    }

    /* Qualifications */

    .qualifications-section {
        padding: 28px 30px;
        background: #f7faf9;
    }

    .qualification-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        margin-bottom: 10px;
        background: #fff;
        border: 1px solid var(--mgb-border);
        border-radius: 8px;
    }

    .qualification-check {
        color: var(--mgb-teal);
        font-weight: 800;
        font-size: 17px;
    }

    .qualification-name {
        color: var(--mgb-dark);
        font-size: 14px;
        font-weight: 700;
    }

    .qualification-description {
        color: #71817c;
        font-size: 13px;
        margin-top: 4px;
    }

    .empty-qualification {
        color: #71817c;
        font-size: 13px;
        padding: 15px;
        background: #fff;
        border: 1px dashed var(--mgb-border);
        border-radius: 8px;
    }

    /* Footer actions */

    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 22px 30px;
    }

    .required-note {
        color: #71817c;
        font-size: 12px;
    }

    .application-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 45px;
        padding: 11px 20px;
        background: var(--mgb-dark);
        color: white;
        border: 1px solid var(--mgb-dark);
        border-radius: 7px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .application-submit:hover {
        background: var(--mgb-teal);
        border-color: var(--mgb-teal);
    }

    @media (max-width: 768px) {
        .application-page {
            padding-left: 15px;
            padding-right: 15px;
        }

        .form-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .form-field.span-3 {
            grid-column: span 2;
        }

        .form-section,
        .qualifications-section {
            padding: 23px 20px;
        }

        .application-heading h1 {
            font-size: 25px;
        }
    }

    @media (max-width: 520px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-field.span-2,
        .form-field.span-3 {
            grid-column: span 1;
        }

        .progress-card {
            padding: 18px;
        }

        .progress-step {
            font-size: 11px;
        }

        .form-actions {
            align-items: stretch;
            flex-direction: column;
            padding: 20px;
        }

        .application-submit {
            width: 100%;
        }

        .form-section,
        .qualifications-section {
            padding: 21px 17px;
        }
    }
</style>

<div class="application-page">

    <!-- Page Heading -->
    <div class="application-heading">

        <a href="{{ route('public.job-postings.show', $jobPosting->id) }}"
           class="application-back">
            <span>←</span>
            Back to Job Details
        </a>

        <div class="application-eyebrow">
            Online Recruitment Application
        </div>

        <h1>Job Application Form</h1>

        <p>
            Applying for <strong>{{ $jobPosting->title }}</strong>
            @if($jobPosting->position)
                — {{ $jobPosting->position->title }}
            @endif
        </p>

    </div>

    <!-- Progress Indicator -->
    <div class="application-card progress-card">

        <div class="progress-labels">
            <strong>Step 1 of 2</strong>
            <span>Personal Information</span>
        </div>

        <div class="progress-track">
            <div class="progress-fill"></div>
        </div>

        <div class="progress-steps">

            <div class="progress-step active">
                <span class="step-number">1</span>
                <span>Personal Information</span>
            </div>

            <div class="progress-step">
                <span class="step-number">2</span>
                <span>Document Submission</span>
            </div>

        </div>

    </div>

    <!-- Application Form -->
    <form method="POST"
          action="{{ route('public.applications.personal-info', $jobPosting->id) }}">

        @csrf

        <div class="application-card overflow-hidden">

            <!-- PERSONAL DETAILS -->
            <section class="form-section">

                <div class="section-heading">
                    <div class="section-icon">👤</div>

                    <div>
                        <h2>Personal Information</h2>
                        <p>
                            Please provide your correct and complete personal details.
                        </p>
                    </div>
                </div>

                <div class="form-grid">

                    <!-- First Name -->
                    <div class="form-field">
                        <label class="form-label">
                            First Name <span class="required-mark">*</span>
                        </label>

                        <input type="text"
                               name="first_name"
                               value="{{ old('first_name', $personalInfo['first_name'] ?? '') }}"
                               class="application-input"
                               placeholder="Enter first name"
                               required>

                        @error('first_name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Middle Name -->
                    <div class="form-field">
                        <label class="form-label">Middle Name</label>

                        <input type="text"
                               name="middle_name"
                               value="{{ old('middle_name', $personalInfo['middle_name'] ?? '') }}"
                               class="application-input"
                               placeholder="Enter middle name">

                        @error('middle_name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Last Name -->
                    <div class="form-field">
                        <label class="form-label">
                            Last Name <span class="required-mark">*</span>
                        </label>

                        <input type="text"
                               name="last_name"
                               value="{{ old('last_name', $personalInfo['last_name'] ?? '') }}"
                               class="application-input"
                               placeholder="Enter last name"
                               required>

                        @error('last_name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-field span-2">
                        <label class="form-label">
                            Email Address <span class="required-mark">*</span>
                        </label>

                        <input type="email"
                               name="email"
                               value="{{ old('email', $personalInfo['email'] ?? '') }}"
                               class="application-input"
                               placeholder="example@email.com"
                               required>

                        @error('email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contact Number -->
                    <div class="form-field">
                        <label class="form-label">
                            Contact Number <span class="required-mark">*</span>
                        </label>

                        <input type="tel"
                               name="contact_number"
                               value="{{ old('contact_number', $personalInfo['contact_number'] ?? '') }}"
                               class="application-input"
                               placeholder="09XXXXXXXXX"
                               required>

                        @error('contact_number')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Birthday -->
                    <div class="form-field">
                        <label class="form-label">
                            Birthday <span class="required-mark">*</span>
                        </label>

                        <input type="date"
                               name="birthday"
                               value="{{ old('birthday', $personalInfo['birthday'] ?? '') }}"
                               class="application-input"
                               required>

                        @error('birthday')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Sex -->
                    <div class="form-field">
                        <label class="form-label">
                            Sex <span class="required-mark">*</span>
                        </label>

                        <select name="sex" class="application-input" required>
                            <option value="">Select sex</option>

                            <option value="Male"
                                @selected(old('sex', $personalInfo['sex'] ?? '') === 'Male')>
                                Male
                            </option>

                            <option value="Female"
                                @selected(old('sex', $personalInfo['sex'] ?? '') === 'Female')>
                                Female
                            </option>
                        </select>

                        @error('sex')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Civil Status -->
                    <div class="form-field">
                        <label class="form-label">
                            Civil Status <span class="required-mark">*</span>
                        </label>

                        <select name="civil_status" class="application-input" required>
                            <option value="">Select status</option>

                            @foreach(['Single', 'Married', 'Widowed', 'Separated'] as $status)
                                <option value="{{ $status }}"
                                    @selected(old('civil_status', $personalInfo['civil_status'] ?? '') === $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>

                        @error('civil_status')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="form-field span-3">
                        <label class="form-label">
                            Complete Address <span class="required-mark">*</span>
                        </label>

                        <textarea name="address"
                                  rows="3"
                                  class="application-input"
                                  placeholder="House number, street, barangay, municipality, province"
                                  required>{{ old('address', $personalInfo['address'] ?? '') }}</textarea>

                        @error('address')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

            </section>

            <!-- EDUCATIONAL BACKGROUND -->
            <section class="form-section">

                <div class="section-heading">
                    <div class="section-icon">🎓</div>

                    <div>
                        <h2>Educational Background</h2>
                        <p>
                            Provide your educational attainment and eligibility details.
                        </p>
                    </div>
                </div>

                <div class="form-grid">

                    <!-- Degree -->
                    <div class="form-field">
                        <label class="form-label">Degree / Course</label>

                        <input type="text"
                               name="degree_course"
                               value="{{ old('degree_course', $personalInfo['degree_course'] ?? '') }}"
                               class="application-input"
                               placeholder="Enter degree or course">

                        @error('degree_course')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Year Graduated -->
                    <div class="form-field">
                        <label class="form-label">Year Graduated</label>

                        <input type="number"
                               name="year_graduated"
                               value="{{ old('year_graduated', $personalInfo['year_graduated'] ?? '') }}"
                               class="application-input"
                               placeholder="e.g. 2024"
                               min="1950"
                               max="{{ date('Y') }}">

                        @error('year_graduated')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Eligibility -->
                    <div class="form-field span-3">
                        <label class="form-label">Eligibility</label>

                        <input type="text"
                               name="eligibility"
                               value="{{ old('eligibility', $personalInfo['eligibility'] ?? '') }}"
                               class="application-input"
                               placeholder="Enter eligibility, if applicable">

                        @error('eligibility')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

            </section>

            <!-- JOB QUALIFICATIONS -->
            <section class="qualifications-section">

                <div class="section-heading">
                    <div class="section-icon">📋</div>

                    <div>
                        <h2>Job Qualifications</h2>
                        <p>
                            Review the qualifications required for this position.
                        </p>
                    </div>
                </div>

                @forelse($jobPosting->qualifications as $qualification)

                    <div class="qualification-item">

                        <span class="qualification-check">✓</span>

                        <div>
                            <div class="qualification-name">
                                {{ $qualification->name }}
                            </div>

                            @if($qualification->description)
                                <p class="qualification-description">
                                    {{ $qualification->description }}
                                </p>
                            @endif
                        </div>

                    </div>

                @empty

                    <div class="empty-qualification">
                        No specific qualifications listed for this position.
                    </div>

                @endforelse

            </section>

            <!-- FORM ACTIONS -->
            <div class="form-actions">

                <p class="required-note">
                    <span class="required-mark">*</span>
                    Required fields
                </p>

                <button type="submit" class="application-submit">
                    Continue to Document Submission
                    <span>→</span>
                </button>

            </div>

        </div>

    </form>

</div>

@endsection
