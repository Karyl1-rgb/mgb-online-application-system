
@extends('layouts.admin')

@section('title', 'Create Hiring Announcement')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <a href="{{ route('admin.job-postings.index') }}"
           class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Back to Job Postings
        </a>

        <h2 class="fw-bold mt-3 mb-1">Create Hiring Announcement</h2>
        <p class="text-muted">Provide the details of the new hiring opportunity.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.job-postings.store') }}" method="POST">
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">1. Hiring Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Job Title *</label>
                        <input type="text" name="title"
                               class="form-control"
                               value="{{ old('title') }}"
                               placeholder="Enter hiring title" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Position *</label>
                        <select name="position_id" class="form-select" required>
                            <option value="">Select Position</option>
                            @foreach($positions as $position)
                                <option value="{{ $position->id }}"
                                    {{ old('position_id') == $position->id ? 'selected' : '' }}>
                                    {{ $position->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Job Description</label>
                        <textarea name="description" class="form-control" rows="4"
                                  placeholder="Describe the job responsibilities and other information">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Place of Assignment *</label>
                        <input type="text" name="place_of_assignment"
                               class="form-control"
                               value="{{ old('place_of_assignment') }}"
                               placeholder="Enter assignment location" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Employment Type</label>
                        <select name="employment_type" class="form-select" required>
                            <option value="">Select Employment Type</option>

                            <option value="Plantilla"
                                {{ old('employment_type') == 'Plantilla' ? 'selected' : '' }}>
                                Plantilla
                            </option>

                            <option value="Contract of Service (COS)"
                                {{ old('employment_type') == 'Contract of Service (COS)' ? 'selected' : '' }}>
                                Contract of Service (COS)
                            </option>

                            <option value="Job Order"
                                {{ old('employment_type') == 'Job Order' ? 'selected' : '' }}>
                                Job Order (JO)
                            </option>

                            <option value="Temporary"
                                {{ old('employment_type') == 'Temporary' ? 'selected' : '' }}>
                                Temporary
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Number of Vacancies *</label>
                        <input type="number" name="number_of_vacancies"
                               class="form-control"
                               min="1"
                               value="{{ old('number_of_vacancies', 1) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Application Deadline *</label>
                        <input type="date" name="application_deadline"
                               class="form-control"
                               min="{{ now()->toDateString() }}"
                               value="{{ old('application_deadline') }}" required>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-6">
    <label class="form-label fw-semibold">Hiring Status *</label>

            @if (auth()->user()->hasPermissionTo('job-postings.publish'))
                <select name="status" class="form-select" required>
                    @foreach (['Draft', 'Published', 'Closed'] as $status)
                        <option value="{{ $status }}" {{ old('status', 'Draft') === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            @else
                <input type="hidden" name="status" value="Draft">
                <div class="form-control bg-light">Draft</div>
            @endif

    <small class="text-muted">
        Published announcements will become visible on the public careers page.
    </small>
</div>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold mb-1">2. Required Qualifications</h5>
                        <small class="text-muted">
                            Select the qualifications applicants must meet.
                        </small>
                    </div>

                    @if (auth()->user()->hasPermissionTo('qualifications.manage'))
                        <button type="button"
                                class="btn btn-success btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#quickAddQualificationModal">
                            <i class="bi bi-plus-lg me-1"></i>
                            Add Qualification
                        </button>
                    @endif
                </div>
            </div>

            <div class="card-body" id="qualificationList">
                <div id="qualificationPageAlert"></div>

                <div class="selection-chip-container">
                    @forelse($qualifications as $qualification)
                        <label class="selection-chip">
                            <input
                                type="checkbox"
                                name="qualifications[]"
                                value="{{ $qualification->id }}"
                                id="qualification{{ $qualification->id }}"
                                {{ in_array($qualification->id, old('qualifications', [])) ? 'checked' : '' }}
                            >

                            <span>
                                {{ $qualification->category }}:
                                {{ $qualification->name }}
                            </span>

                            <i class="bi bi-x"></i>
                        </label>
                    @empty
                        <p class="text-muted mb-0 empty-list-message">
                            No active qualifications found. Add qualifications first.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold mb-1">3. Required Documents</h5>
                        <small class="text-muted">
                            Select the documents applicants need to submit.
                        </small>
                    </div>

                    @if (auth()->user()->hasPermissionTo('requirements.manage'))
                        <button type="button"
                                class="btn btn-success btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#quickAddRequirementModal">
                            <i class="bi bi-plus-lg me-1"></i>
                            Add Requirement
                        </button>
                    @endif
                </div>
            </div>

            <div class="card-body" id="requirementList">
                <div id="requirementPageAlert"></div>

                <div class="selection-chip-container">
                    @forelse($requirements as $requirement)
                        <label class="selection-chip">
                            <input
                                type="checkbox"
                                name="requirements[]"
                                value="{{ $requirement->id }}"
                                id="requirement{{ $requirement->id }}"
                                {{ in_array($requirement->id, old('requirements', [])) ? 'checked' : '' }}
                            >

                            <span>{{ $requirement->name }}</span>

                            <i class="bi bi-x"></i>
                        </label>
                    @empty
                        <p class="text-muted mb-0 empty-list-message">
                            No active requirements found. Add requirements first.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('admin.job-postings.index') }}"
               class="btn btn-light border">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary px-4">
    <i class="bi bi-save me-1"></i> Save Hiring Announcement
</button>
        </div>

    </form>

    {{-- Quick Add Qualification Modal --}}
    <div class="modal fade" id="quickAddQualificationModal" tabindex="-1"
         aria-labelledby="quickAddQualificationLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="quickAddQualificationForm"
                      action="{{ route('admin.qualifications.store') }}" method="POST">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="quickAddQualificationLabel">
                            Add Qualification
                        </h5>
                        <button type="button" class="btn-close"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div id="qualificationModalAlert"></div>

                        <div class="mb-3">
                            <label class="form-label">Qualification Name</label>
                            <input type="text" name="name" class="form-control"
                                   placeholder="Enter qualification name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select" required>
                                <option value="">Select category</option>
                                <option value="Education">Education</option>
                                <option value="Eligibility">Eligibility</option>
                                <option value="Experience">Experience</option>
                                <option value="Training">Training</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"
                                      rows="3"></textarea>
                        </div>

                        <input type="hidden" name="status" value="Active">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            Save Qualification
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Quick Add Requirement Modal --}}
    <div class="modal fade" id="quickAddRequirementModal" tabindex="-1"
         aria-labelledby="quickAddRequirementLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="quickAddRequirementForm"
                      action="{{ route('admin.requirements.store') }}" method="POST">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="quickAddRequirementLabel">
                            Add Requirement
                        </h5>
                        <button type="button" class="btn-close"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div id="requirementModalAlert"></div>

                        <div class="mb-3">
                            <label class="form-label">Requirement Name</label>
                            <input type="text" name="name" class="form-control"
                                   placeholder="Enter requirement name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"
                                      rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Submission Type</label>
                            <select name="submission_type" class="form-select" required>
                                <option value="">Select submission type</option>
                                <option value="Required">Required</option>
                                <option value="Required - Allow Later Submission">
                                    Required - Allow Later Submission
                                </option>
                                <option value="Optional">Optional</option>
                            </select>
                        </div>

                        <input type="hidden" name="status" value="Active">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            Save Requirement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function showAlert(element, messages, type = 'danger') {
                if (!element) {
                    return;
                }

                const alertElement = document.createElement('div');
                alertElement.className = `alert alert-${type} alert-dismissible fade show`;

                if (Array.isArray(messages)) {
                    const list = document.createElement('ul');
                    list.className = 'mb-0';

                    messages.forEach(function (message) {
                        const item = document.createElement('li');
                        item.textContent = message;
                        list.appendChild(item);
                    });

                    alertElement.appendChild(list);
                } else {
                    alertElement.textContent = messages;
                }

                const closeButton = document.createElement('button');
                closeButton.type = 'button';
                closeButton.className = 'btn-close';
                closeButton.setAttribute('data-bs-dismiss', 'alert');
                closeButton.setAttribute('aria-label', 'Close');
                alertElement.appendChild(closeButton);

                element.replaceChildren(alertElement);
            }

            async function handleQuickAdd(config) {
                const form = document.getElementById(config.formId);
                const alertBox = document.getElementById(config.alertId);
                const list = document.getElementById(config.listId);

                form.addEventListener('submit', async function (event) {
                    event.preventDefault();

                    const submitButton = form.querySelector('button[type="submit"]');
                    const originalText = submitButton.innerHTML;

                    submitButton.disabled = true;
                    submitButton.innerHTML = 'Saving...';
                    alertBox.replaceChildren();

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: new FormData(form),
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            if (response.status === 422 && data.errors) {
                                const errors = Object.values(data.errors).flat();
                                showAlert(alertBox, errors);
                            } else {
                                showAlert(
                                    alertBox,
                                    data.message || 'Something went wrong. Please try again.'
                                );
                            }

                            return;
                        }

                        const item = data[config.responseKey];

                        if (item.status === 'Active') {
                            const existing = document.getElementById(
                                `${config.checkboxPrefix}${item.id}`
                            );

                            if (!existing) {
                                const emptyMessage = list.querySelector('.empty-list-message');
                                if (emptyMessage) {
                                    emptyMessage.remove();
                                }

                                const container = list.querySelector('.selection-chip-container');

                                const label = document.createElement('label');
                                label.className = 'selection-chip';

                                const checkbox = document.createElement('input');
                                checkbox.type = 'checkbox';
                                checkbox.name = config.fieldName;
                                checkbox.value = item.id;
                                checkbox.id = `${config.checkboxPrefix}${item.id}`;

                                const text = document.createElement('span');
                                text.textContent = config.displayText
                                    ? config.displayText(item)
                                    : item.name;

                                const removeIcon = document.createElement('i');
                                removeIcon.className = 'bi bi-x';
                                removeIcon.setAttribute('aria-hidden', 'true');

                                label.appendChild(checkbox);
                                label.appendChild(text);
                                label.appendChild(removeIcon);

                                container.appendChild(label);
                            }
                        }

                        const modalElement = document.getElementById(config.modalId);
                        bootstrap.Modal.getOrCreateInstance(modalElement).hide();

                        form.reset();
                        alertBox.replaceChildren();

                        if (item.status !== 'Active') {
                            showAlert(
                                document.getElementById(config.pageAlertId),
                                'Saved successfully, but this item is Inactive and was not added to the selection list.',
                                'info'
                            );
                        }
                    } catch (error) {
                        showAlert(
                            alertBox,
                            'Unable to save. Please check your connection and try again.'
                        );
                    } finally {
                        submitButton.disabled = false;
                        submitButton.innerHTML = originalText;
                    }
                });
            }

            handleQuickAdd({
                formId: 'quickAddQualificationForm',
                alertId: 'qualificationModalAlert',
                listId: 'qualificationList',
                modalId: 'quickAddQualificationModal',
                responseKey: 'qualification',
                checkboxPrefix: 'qualification',
                fieldName: 'qualifications[]',
                pageAlertId: 'qualificationPageAlert',
                displayText: item => `${item.category}: ${item.name}`,
            });

            handleQuickAdd({
                formId: 'quickAddRequirementForm',
                alertId: 'requirementModalAlert',
                listId: 'requirementList',
                modalId: 'quickAddRequirementModal',
                responseKey: 'requirement',
                checkboxPrefix: 'requirement',
                fieldName: 'requirements[]',
                pageAlertId: 'requirementPageAlert',
                displayText: item => item.name,
            });
        });
    </script>
</div>
@endsection
