
@extends('layouts.admin')

@section('title', 'Requirement Management')
@section('page-heading', 'REQUIREMENT MANAGEMENT')

@section('content')

<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1">Manage Requirements</h4>
            <p class="text-muted mb-0">
                Add and manage the documents required from applicants.
            </p>
        </div>

        <button type="button" class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#addRequirementModal">
            <i class="bi bi-plus-lg me-1"></i>
            Add Requirement
        </button>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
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

    {{-- Search and Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-7">
                    <label class="form-label fw-semibold">
                        Search Requirement
                    </label>
                    <input type="text" id="searchRequirement"
                           class="form-control"
                           placeholder="Search by requirement name...">
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold">
                        Filter Status
                    </label>
                    <select id="filterStatus" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- Requirements Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">List of Requirements</h6>
                <span class="badge bg-primary">
                    {{ $requirements->total() }} Records
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Requirement Name</th>
                            <th>Description</th>
                            <th>Submission</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="requirementTable">

                        @forelse($requirements as $requirement)

                            <tr
                                data-search="{{ strtolower($requirement->name) }}"
                                data-status="{{ strtolower($requirement->status) }}"
                            >
                                <td class="ps-3">
                                    {{ $requirements->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $requirement->name }}
                                    </span>
                                </td>

                                <td>
                                    {{ $requirement->description ?: 'No description' }}
                                </td>

                                <td>
                                    @php
    $submissionBadges = [
        'Required' => 'bg-warning text-dark',
        'Required - Allow Later Submission' => 'bg-info text-dark',
        'Optional' => 'bg-secondary',
    ];
@endphp

<span class="badge {{ $submissionBadges[$requirement->submission_type] ?? 'bg-secondary' }}">
    {{ $requirement->submission_type }}
</span>
                                </td>

                                <td>
                                    @if($requirement->status === 'Active')
                                        <span class="badge bg-success">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- Edit Button --}}
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary edit-btn"
                                            data-id="{{ $requirement->id }}"
                                            data-name="{{ $requirement->name }}"
                                            data-description="{{ $requirement->description }}"
                                            data-submission-type="{{ $requirement->submission_type }}"
                                            data-status="{{ $requirement->status }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editRequirementModal">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        {{-- Delete Button --}}
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger delete-btn"
                                            data-id="{{ $requirement->id }}"
                                            data-name="{{ $requirement->name }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteRequirementModal">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-clipboard-x fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        No requirements have been added yet.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                        <tr id="noSearchResults" style="display:none;">
                            <td colspan="6" class="text-center py-4 text-muted">
                                No matching requirements found.
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white">
            {{ $requirements->links() }}
        </div>
    </div>

</div>


{{-- ADD REQUIREMENT MODAL --}}
<div class="modal fade" id="addRequirementModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('admin.requirements.store') }}"
                  method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-plus-circle me-2"></i>
                        Add New Requirement
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Requirement Name
                        </label>
                        <input type="text" name="name"
                               class="form-control"
                               placeholder="e.g. Personal Data Sheet"
                               value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Description
                        </label>
                        <textarea name="description"
                                  class="form-control" rows="3"
                                  placeholder="Enter requirement description...">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Submission Type
                        </label>
                        <select name="submission_type" class="form-select" required>
    <option value="Required">Required</option>
    <option value="Required - Allow Later Submission">
        Required - Allow Later Submission
    </option>
    <option value="Optional">Optional</option>
</select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Status
                        </label>
                        <select name="status" class="form-select" required>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>
                        Save Requirement
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


{{-- EDIT REQUIREMENT MODAL --}}
<div class="modal fade" id="editRequirementModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="editRequirementForm" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Requirement
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Requirement Name
                        </label>
                        <input type="text" name="name"
                               id="editName" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Description
                        </label>
                        <textarea name="description"
                                  id="editDescription"
                                  class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Submission Type
                        </label>
                       <select name="submission_type"
        id="editSubmissionType"
        class="form-select" required>
    <option value="Required">Required</option>
    <option value="Required - Allow Later Submission">
        Required - Allow Later Submission
    </option>
    <option value="Optional">Optional</option>
</select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Status
                        </label>
                        <select name="status"
                                id="editStatus"
                                class="form-select" required>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Update Requirement
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


{{-- DELETE REQUIREMENT MODAL --}}
<div class="modal fade" id="deleteRequirementModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="deleteRequirementForm" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-danger">
                        Confirm Deletion
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    Are you sure you want to delete
                    <strong id="deleteRequirementName"></strong>?
                    <p class="text-muted small mt-2 mb-0">
                        This action cannot be undone.
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        Delete Requirement
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Edit Requirement
    const editForm = document.getElementById('editRequirementForm');

    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function () {

            const id = this.dataset.id;

            editForm.action =
                "{{ url('/admin/requirements') }}/" + id;

            document.getElementById('editName').value =
                this.dataset.name;

            document.getElementById('editDescription').value =
                this.dataset.description || '';

            document.getElementById('editSubmissionType').value =
    this.dataset.submissionType;

            document.getElementById('editStatus').value =
                this.dataset.status;
        });
    });

    // Delete Requirement
    const deleteForm = document.getElementById('deleteRequirementForm');

    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function () {

            const id = this.dataset.id;

            deleteForm.action =
                "{{ url('/admin/requirements') }}/" + id;

            document.getElementById('deleteRequirementName').textContent =
                this.dataset.name;
        });
    });

    // Search and Status Filter
    const searchInput = document.getElementById('searchRequirement');
    const statusFilter = document.getElementById('filterStatus');
    const rows = document.querySelectorAll(
        '#requirementTable tr[data-search]'
    );

    function filterRequirements() {

        const searchValue = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;

        let visibleCount = 0;

        rows.forEach(row => {

            const name = row.dataset.search;
            const status = row.dataset.status;

            const matchesSearch = name.includes(searchValue);
            const matchesStatus =
                statusValue === '' || status === statusValue;

            const show = matchesSearch && matchesStatus;

            row.style.display = show ? '' : 'none';

            if (show) {
                visibleCount++;
            }
        });

        document.getElementById('noSearchResults').style.display =
            visibleCount === 0 && rows.length > 0 ? '' : 'none';
    }

    searchInput.addEventListener('input', filterRequirements);
    statusFilter.addEventListener('change', filterRequirements);

});
</script>

@endsection
