
@extends('layouts.app')

@section('title', 'Staff Management')

@section('content')
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title">Staff Management</h2>
            <p class="text-muted">View and manage operator accounts.</p>
        </div>
        <button
            type="button"
            class="btn btn-primary"
            id="addStaffButton"
            data-bs-toggle="modal"
            data-bs-target="#staffModal">
            Add Staff
        </button>
    </div>

    <!-- Staff Records -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Staff List</h5>
                <span class="text-muted small">
                    {{ $staff->total() }} records
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Account Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($staff as $member)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $member->name }}
                                </td>

                                <td>
                                    {{ $member->email }}
                                </td>

                                <td>
                                    {{ $member->role }}
                                </td>

                                <td>
                                    @if ($member->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary edit-staff-button"
                                        data-id="{{ $member->id }}"
                                        data-name="{{ $member->name }}"
                                        data-email="{{ $member->email }}"
                                        data-active="{{ $member->is_active ? '1' : '0' }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#staffModal"
                                    >
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No staff records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $staff->links() }}
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal fade" id="staffModal" tabindex="-1" aria-labelledby="staffModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="staffModalLabel">Add Staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="staffForm" method="POST" action="">
                    @csrf

                    <div id="staffFormMethod"></div>

                    <div class="modal-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <!-- Name -->
                        <div class="mb-3">
                            <label for="staffName" class="form-label">Name</label>
                            <input
                                type="text"
                                class="form-control"
                                id="staffName"
                                name="name"
                                value="{{ old('name') }}"
                                maxlength="255"
                                required
                            >
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="staffEmail" class="form-label">Email</label>
                            <input
                                type="email"
                                class="form-control"
                                id="staffEmail"
                                name="email"
                                value="{{ old('email') }}"
                                maxlength="255"
                                required
                            >
                        </div>

                        <!-- Password (Add only) -->
                        <div class="mb-3" id="staffPasswordContainer">
                            <label for="staffPassword" class="form-label">Password</label>
                            <input
                                type="password"
                                class="form-control"
                                id="staffPassword"
                                name="password"
                                minlength="6"
                                required
                            >

                            <label for="staffPasswordConfirmation" class="form-label mt-3">
                                Confirm Password
                            </label>
                            <input
                                type="password"
                                class="form-control"
                                id="staffPasswordConfirmation"
                                name="password_confirmation"
                                minlength="6"
                                required
                            >
                        </div>

                        <!-- Account Status -->
                        <div class="mb-3" id="staffStatusContainer">
                            <label for="staffStatus" class="form-label">Account Status</label>
                            <select class="form-select" id="staffStatus" name="is_active" required>
                                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="staffSubmitButton">
                            Save
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

<script>
    const staffModal = document.getElementById('staffModal');
    const staffForm = document.getElementById('staffForm');
    const staffFormMethod = document.getElementById('staffFormMethod');

    const staffModalLabel = document.getElementById('staffModalLabel');
    const staffSubmitButton = document.getElementById('staffSubmitButton');

    const staffPasswordContainer = document.getElementById('staffPasswordContainer');
    const staffPassword = document.getElementById('staffPassword');
    const staffPasswordConfirmation = document.getElementById('staffPasswordConfirmation');

    const staffName = document.getElementById('staffName');
    const staffEmail = document.getElementById('staffEmail');
    const staffStatus = document.getElementById('staffStatus');

    let restoringModal = false;


    // Add Staff
    document.getElementById('addStaffButton').addEventListener('click', function () {
        if (!restoringModal) {
            staffForm.querySelector('.alert-danger')?.remove();
        }

        staffForm.action = "{{ route('staff.register') }}";
        staffFormMethod.innerHTML = '';

        staffForm.reset();
        staffName.value = '';
        staffEmail.value = '';
        staffStatus.value = '1';

        staffModalLabel.textContent = 'Add Staff';
        staffSubmitButton.textContent = 'Register';

        staffPasswordContainer.classList.remove('d-none');
        staffPassword.required = true;
        staffPasswordConfirmation.required = true;
    });

    // Edit Staff
    document.querySelectorAll('.edit-staff-button').forEach(button => {
        button.addEventListener('click', function () {
            if (!restoringModal) {
            staffForm.querySelector('.alert-danger')?.remove();
        }

            const staffId = this.dataset.id;

            staffForm.action = `/staff/${staffId}`;
            staffFormMethod.innerHTML = '@method("PUT")';

            staffModalLabel.textContent = 'Edit Staff';
            staffSubmitButton.textContent = 'Save Changes';

            staffName.value = this.dataset.name;
            staffEmail.value = this.dataset.email;
            staffStatus.value = this.dataset.active;

            staffPasswordContainer.classList.add('d-none');
            staffPassword.required = false;
            staffPasswordConfirmation.required = false;
        });
    });
</script>

@if ($errors->any() && session('modal_mode'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            restoringModal = true;

            const modalMode = @json(session('modal_mode'));

            if (modalMode === 'edit') {
                const staffId = @json(session('edit_staff_id'));

                const editButton = document.querySelector(
                    `.edit-staff-button[data-id="${staffId}"]`
                );

                if (editButton) {
                    editButton.click();

                    staffName.value = @json(old('name'));
                    staffEmail.value = @json(old('email'));
                    staffStatus.value = @json(old('is_active'));
                }
            }

            if (modalMode === 'add') {
                document.getElementById('addStaffButton').click();

                staffName.value = @json(old('name'));
                staffEmail.value = @json(old('email'));
                staffStatus.value = @json(old('is_active', '1'));
            }

            restoringModal = false;

            bootstrap.Modal.getOrCreateInstance(staffModal).show();
        });
    </script>
@endif
@endsection
