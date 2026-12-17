
@extends('layouts.admin')

@section('title', 'Qualification Management')
@section('page-heading', 'QUALIFICATION MANAGEMENT')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Qualifications</h4>
            <p class="text-muted mb-0">
                Manage the qualifications required for job applications.
            </p>
        </div>

        <button class="btn btn-success mt-3 mt-md-0"
                data-bs-toggle="modal"
                data-bs-target="#addQualificationModal">
            <i class="bi bi-plus-lg me-1"></i>
            Add Qualification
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
            <ul class="mb-0">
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

                <div class="col-md-8">
                    <label class="form-label fw-semibold">
                        Search Qualification
                    </label>
                    <input type="text"
                           id="searchQualification"
                           class="form-control"
                           placeholder="Search by qualification name...">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Filter by Category
                    </label>
                    <select id="filterCategory" class="form-select">
                        <option value="">All Categories</option>
                        <option value="Education">Education</option>
                        <option value="Eligibility">Eligibility</option>
                        <option value="Experience">Experience</option>
                        <option value="Training">Training</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

            </div>
        </div>
    </div>

    {{-- Qualifications Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Qualification Records</h6>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0"
                       id="qualificationTable">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Qualification Name</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($qualifications as $qualification)
                            <tr>
                                <td class="ps-3">
                                    {{ $qualifications->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $qualification->name }}
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $qualification->category }}
                                    </span>
                                </td>

                                <td>
                                    {{ $qualification->description ?: '—' }}
                                </td>

                                <td>
                                    @if($qualification->status === 'Active')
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
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary edit-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editQualificationModal"
                                            data-url="{{ route('admin.qualifications.update', $qualification) }}"
                                            data-name="{{ $qualification->name }}"
                                            data-category="{{ $qualification->category }}"
                                            data-description="{{ $qualification->description }}"
                                            data-status="{{ $qualification->status }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <form action="{{ route('admin.qualifications.destroy', $qualification) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this qualification?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-mortarboard fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        No qualifications found.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        <div class="card-footer bg-white">
            {{ $qualifications->links() }}
        </div>
    </div>

</div>


{{-- ADD QUALIFICATION MODAL --}}
<div class="modal fade" id="addQualificationModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-plus-circle me-2 text-success"></i>
                    Add Qualification
                </h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.qualifications.store') }}"
                  method="POST">

                @csrf

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Qualification Name
                        </label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Enter qualification name"
                               maxlength="255"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Category
                        </label>
                        <select name="category" class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="Education">Education</option>
                            <option value="Eligibility">Eligibility</option>
                            <option value="Experience">Experience</option>
                            <option value="Training">Training</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Description
                        </label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Enter additional details"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Status
                        </label>
                        <select name="status" class="form-select" required>
                            <option value="Active" selected>Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-1"></i>
                        Save Qualification
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


{{-- EDIT QUALIFICATION MODAL --}}
<div class="modal fade" id="editQualificationModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-pencil-square me-2 text-primary"></i>
                    Edit Qualification
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <form id="editQualificationForm" method="POST">

                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Qualification Name
                        </label>
                        <input type="text"
                               name="name"
                               id="editName"
                               class="form-control"
                               maxlength="255"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Category
                        </label>
                        <select name="category"
                                id="editCategory"
                                class="form-select"
                                required>
                            <option value="Education">Education</option>
                            <option value="Eligibility">Eligibility</option>
                            <option value="Experience">Experience</option>
                            <option value="Training">Training</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Description
                        </label>
                        <textarea name="description"
                                  id="editDescription"
                                  class="form-control"
                                  rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Status
                        </label>
                        <select name="status"
                                id="editStatus"
                                class="form-select"
                                required>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Update Qualification
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Search qualifications
    const searchInput = document.getElementById('searchQualification');
    const categoryFilter = document.getElementById('filterCategory');

    function filterQualifications() {
        const searchValue = searchInput.value.toLowerCase();
        const categoryValue = categoryFilter.value.toLowerCase();

        document.querySelectorAll('#qualificationTable tbody tr').forEach(row => {
            const name = row.cells[1]?.textContent.toLowerCase() || '';
            const category = row.cells[2]?.textContent.toLowerCase() || '';

            const matchesSearch = name.includes(searchValue);
            const matchesCategory = !categoryValue || category.includes(categoryValue);

            row.style.display = matchesSearch && matchesCategory ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterQualifications);
    categoryFilter.addEventListener('change', filterQualifications);


    // Populate edit modal
    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function () {

            document.getElementById('editQualificationForm').action =
                this.dataset.url;

            document.getElementById('editName').value =
                this.dataset.name;

            document.getElementById('editCategory').value =
                this.dataset.category;

            document.getElementById('editDescription').value =
                this.dataset.description || '';

            document.getElementById('editStatus').value =
                this.dataset.status;
        });
    });

});
</script>

@endsection
