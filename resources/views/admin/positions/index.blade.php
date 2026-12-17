
@extends('layouts.admin')

@section('title', 'Manage Positions')
@section('page-heading', 'POSITION MANAGEMENT')

@section('content')

<div class="container-fluid px-0">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <p class="text-success fw-semibold text-uppercase small mb-1">
                Administration
            </p>
            <h2 class="fw-bold mb-1">Manage Positions</h2>
            <p class="text-muted mb-0">
                Create and maintain available job positions.
            </p>
        </div>

        <button type="button" class="btn btn-success px-4 py-2"
                data-bs-toggle="modal" data-bs-target="#addPositionModal">
            <i class="bi bi-plus-circle me-2"></i>
            Add New Position
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-bottom py-3">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-person-vcard text-success me-2"></i>
                Position List
            </h5>
            <small class="text-muted">
                List of available job positions in the portal.
            </small>
        </div>

        <div class="card-body p-0">

            <div id="loading" class="text-center py-5">
                <div class="spinner-border text-success mb-3"></div>
                <p class="text-muted mb-0">Loading positions...</p>
            </div>

            <div id="error-message" class="alert alert-danger m-4 d-none">
                Unable to load positions. Please try again.
            </div>

            <div id="empty-message" class="text-center py-5 d-none">
                <i class="bi bi-folder2-open display-4 text-muted"></i>
                <h6 class="fw-bold mt-3">No Positions Found</h6>
                <p class="text-muted mb-0">
                    Add a position to get started.
                </p>
            </div>

            <div id="positions-container" class="table-responsive d-none">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">Position</th>
                            <th class="py-3">Description</th>
                            <th class="py-3">Status</th>
                            <th class="text-end pe-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="positions-table"></tbody>
                </table>
            </div>

        </div>

        <div class="card-footer bg-white text-muted small py-3">
            <i class="bi bi-info-circle me-1"></i>
            Manage the job positions available for applicants.
        </div>
    </div>

</div>

{{-- ADD POSITION MODAL --}}
<div class="modal fade" id="addPositionModal" tabindex="-1"
     aria-labelledby="addPositionModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header bg-success text-white">
                <div>
                    <h5 class="modal-title fw-bold" id="addPositionModalLabel">
                        <i class="bi bi-plus-circle me-2"></i>
                        Add New Position
                    </h5>
                    <small>Create a new job position.</small>
                </div>

                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <form id="addPositionForm">
                @csrf

                <div class="modal-body p-4">

                    <div id="modal-error" class="alert alert-danger d-none"></div>

                    <div class="mb-3">
                        <label for="positionTitle" class="form-label fw-semibold">
                            Position Title <span class="text-danger">*</span>
                        </label>

                        <input type="text" class="form-control"
                               id="positionTitle" name="title"
                               placeholder="Enter position title" required>
                        <div class="text-danger small mt-1" id="title-error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="positionDescription" class="form-label fw-semibold">
                            Description
                        </label>

                        <textarea class="form-control"
                                  id="positionDescription"
                                  name="description" rows="3"
                                  placeholder="Enter position description"></textarea>
                        <div class="text-danger small mt-1" id="description-error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="positionStatus" class="form-label fw-semibold">
                            Status <span class="text-danger">*</span>
                        </label>

                        <select class="form-select" id="positionStatus"
                                name="status" required>
                            <option value="Active" selected>Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                        <div class="text-danger small mt-1" id="status-error"></div>
                    </div>

                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-success" id="savePositionButton">
                        <i class="bi bi-check-circle me-1"></i>
                        Save Position
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- EDIT POSITION MODAL --}}
<div class="modal fade" id="editPositionModal" tabindex="-1"
     aria-labelledby="editPositionModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header bg-primary text-white">
                <div>
                    <h5 class="modal-title fw-bold" id="editPositionModalLabel">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Position
                    </h5>
                    <small>Update the position information.</small>
                </div>

                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <form id="editPositionForm">
                <div class="modal-body p-4">

                    <div id="edit-modal-error" class="alert alert-danger d-none"></div>

                    <div class="mb-3">
                        <label for="editPositionTitle" class="form-label fw-semibold">
                            Position Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control"
                               id="editPositionTitle" required>
                        <div class="text-danger small mt-1" id="edit-title-error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="editPositionDescription" class="form-label fw-semibold">
                            Description
                        </label>
                        <textarea class="form-control"
                                  id="editPositionDescription"
                                  rows="3"></textarea>
                        <div class="text-danger small mt-1" id="edit-description-error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="editPositionStatus" class="form-label fw-semibold">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="editPositionStatus" required>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                        <div class="text-danger small mt-1" id="edit-status-error"></div>
                    </div>

                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary" id="updatePositionButton">
                        <i class="bi bi-save me-1"></i>
                        Update Position
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const addForm = document.getElementById('addPositionForm');
    const editForm = document.getElementById('editPositionForm');

    const addModalElement = document.getElementById('addPositionModal');
    const editModalElement = document.getElementById('editPositionModal');

    const addModal = bootstrap.Modal.getOrCreateInstance(addModalElement);
    const editModal = bootstrap.Modal.getOrCreateInstance(editModalElement);

    const csrfToken = addForm.querySelector('[name="_token"]').value;

    let editingPositionId = null;

    loadPositions();

    // ADD POSITION
    addForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        clearAddErrors();

        const saveButton = document.getElementById('savePositionButton');

        saveButton.disabled = true;
        saveButton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';

        try {
            const response = await fetch("{{ route('admin.positions.store') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: new FormData(addForm)
            });

            const result = await response.json();

            if (!response.ok) {
                showValidationErrors(result, '');
                if (response.status !== 422) {
                    throw new Error(result.message || 'Unable to save position.');
                }
                return;
            }

            addForm.reset();
            addModal.hide();

            await loadPositions();
            alert(result.message || 'Position added successfully!');

        } catch (error) {
            showModalError('modal-error', error.message);

        } finally {
            saveButton.disabled = false;
            saveButton.innerHTML =
                '<i class="bi bi-check-circle me-1"></i> Save Position';
        }
    });

    // OPEN EDIT MODAL
    window.openEditPosition = function (position) {
        editingPositionId = position.id;

        document.getElementById('editPositionTitle').value = position.title || '';
        document.getElementById('editPositionDescription').value = position.description || '';
        document.getElementById('editPositionStatus').value = position.status || 'Active';

        clearEditErrors();
        editModal.show();
    };

    // UPDATE POSITION
    editForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        clearEditErrors();

        if (!editingPositionId) {
            return;
        }

        const updateButton = document.getElementById('updatePositionButton');

        updateButton.disabled = true;
        updateButton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';

        try {
            const response = await fetch(
                `/admin/positions/${editingPositionId}`,
                {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        title: document.getElementById('editPositionTitle').value,
                        description: document.getElementById('editPositionDescription').value,
                        status: document.getElementById('editPositionStatus').value
                    })
                }
            );

            const result = await response.json();

            if (!response.ok) {
                showValidationErrors(result, 'edit-');

                if (response.status !== 422) {
                    throw new Error(result.message || 'Unable to update position.');
                }
                return;
            }

            editModal.hide();
            await loadPositions();

            alert(result.message || 'Position updated successfully!');

        } catch (error) {
            showModalError('edit-modal-error', error.message);

        } finally {
            updateButton.disabled = false;
            updateButton.innerHTML =
                '<i class="bi bi-save me-1"></i> Update Position';
        }
    });

    // DELETE POSITION
    window.deletePosition = async function (id, title) {

        const confirmed = confirm(
            `Are you sure you want to delete the position "${title}"?`
        );

        if (!confirmed) {
            return;
        }

        try {
            const response = await fetch(`/admin/positions/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Unable to delete position.');
            }

            await loadPositions();
            alert(result.message || 'Position deleted successfully!');

        } catch (error) {
            alert(error.message);
        }
    };

    // RESET MODALS
    addModalElement.addEventListener('hidden.bs.modal', function () {
        addForm.reset();
        clearAddErrors();
    });

    editModalElement.addEventListener('hidden.bs.modal', function () {
        editingPositionId = null;
        clearEditErrors();
    });

    function clearAddErrors() {
        document.getElementById('modal-error').classList.add('d-none');

        ['title', 'description', 'status'].forEach(field => {
            document.getElementById(field + '-error').textContent = '';
        });
    }

    function clearEditErrors() {
        document.getElementById('edit-modal-error').classList.add('d-none');

        ['title', 'description', 'status'].forEach(field => {
            document.getElementById('edit-' + field + '-error').textContent = '';
        });
    }

    function showModalError(elementId, message) {
        const element = document.getElementById(elementId);
        element.textContent = message;
        element.classList.remove('d-none');
    }

    function showValidationErrors(result, prefix) {
        if (result.errors) {
            Object.keys(result.errors).forEach(field => {
                const errorElement = document.getElementById(prefix + field + '-error');

                if (errorElement) {
                    errorElement.textContent = result.errors[field][0];
                }
            });
        } else {
            showModalError(
                prefix === 'edit-' ? 'edit-modal-error' : 'modal-error',
                result.message || 'Please check your input.'
            );
        }
    }
});

async function loadPositions() {
    const loading = document.getElementById('loading');
    const error = document.getElementById('error-message');
    const empty = document.getElementById('empty-message');
    const container = document.getElementById('positions-container');
    const table = document.getElementById('positions-table');

    loading.classList.remove('d-none');
    error.classList.add('d-none');
    empty.classList.add('d-none');
    container.classList.add('d-none');

    try {
        const response = await fetch('/api/positions', {
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
            throw new Error('Failed to retrieve positions.');
        }

        const result = await response.json();
        const positions = result.data;

        table.innerHTML = '';

        if (!positions || positions.length === 0) {
            empty.classList.remove('d-none');
            return;
        }

        positions.forEach(position => {
            const row = document.createElement('tr');

            const title = document.createElement('td');
            title.className = 'ps-4 fw-semibold';
            title.textContent = position.title;

            const description = document.createElement('td');
            description.className = 'text-muted';
            description.textContent = position.description || '—';

            const statusCell = document.createElement('td');
            const status = document.createElement('span');

            status.className = position.status === 'Active'
                ? 'badge rounded-pill bg-success-subtle text-success px-3 py-2'
                : 'badge rounded-pill bg-secondary-subtle text-secondary px-3 py-2';

            status.textContent = position.status;
            statusCell.appendChild(status);

            const actions = document.createElement('td');
            actions.className = 'text-end pe-4';

            const editButton = document.createElement('button');
            editButton.type = 'button';
            editButton.className = 'btn btn-sm btn-outline-primary me-2';
            editButton.innerHTML = '<i class="bi bi-pencil-square me-1"></i> Edit';
            editButton.addEventListener('click', function () {
                openEditPosition(position);
            });

            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.className = 'btn btn-sm btn-outline-danger';
            deleteButton.innerHTML = '<i class="bi bi-trash me-1"></i> Delete';
            deleteButton.addEventListener('click', function () {
                deletePosition(position.id, position.title);
            });

            actions.append(editButton, deleteButton);
            row.append(title, description, statusCell, actions);
            table.appendChild(row);
        });

        container.classList.remove('d-none');

    } catch (exception) {
        console.error(exception);
        error.classList.remove('d-none');

    } finally {
        loading.classList.add('d-none');
    }
}
</script>

@endsection
