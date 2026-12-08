 @extends('layouts.app')

@section('title', 'Parking Sessions')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title">Parking Sessions</h2>
            <p class="text-muted">View and search all parking sessions.</p>
        </div>

        <div class="d-flex gap-2">
            <button
                type="button"
                class="btn btn-success"
                data-bs-toggle="modal"
                data-bs-target="#checkInModal">
                Check In
            </button>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('sessions.index') }}">
                <div class="row g-3">
                    <div class="col-lg-3">
                        <label for="plate_number" class="form-label">Plate Number</label>
                        <input
                            type="text"
                            name="plate_number"
                            id="plate_number"
                            class="form-control"
                            placeholder="Search plate number..."
                            value="{{ request('plate_number') }}"
                        >
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <label for="status" class="form-label">Session Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">All</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <select name="payment_method" id="payment_method" class="form-select">
                            <option value="">All</option>
                            <option value="Cash" @selected(request('payment_method') === 'Cash')>Cash</option>
                            <option value="Card" @selected(request('payment_method') === 'Card')>Card</option>
                            <option value="E-wallet" @selected(request('payment_method') === 'E-wallet')>E-wallet</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-4">
                        <label for="sort" class="form-label">Sort By</label>
                        <select name="sort" id="sort" class="form-select">
                            <option value="entry_desc" {{ request('sort', 'entry_desc') === 'entry_desc' ? 'selected' : '' }}>
                                Entry: Newest First
                            </option>
                            <option value="entry_asc" {{ request('sort') === 'entry_asc' ? 'selected' : '' }}>
                                Entry: Oldest First
                            </option>
                            <option value="exit_desc" {{ request('sort') === 'exit_desc' ? 'selected' : '' }}>
                                Exit: Newest First
                            </option>
                            <option value="exit_asc" {{ request('sort') === 'exit_asc' ? 'selected' : '' }}>
                                Exit: Oldest First
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                        <a href="{{ route('sessions.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Session Records -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">All Sessions</h5>
                <span class="text-muted small">
                    {{ $sessions->total() }} records
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Plate Number</th>
                            <th>Entry Time</th>
                            <th>Exit Time</th>
                            <th>Session Status</th>
                            <th>Payment Method</th>
                            <th>Total Charges</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($sessions as $session)
                            <tr>
                                <td class="fw-semibold">{{ $session->plate_number }}</td>
                                <td>{{ $session->entry_time->format('d M Y, H:i') }}</td>
                                <td>{{ $session->exit_time?->format('d M Y, H:i') ?? '-' }}</td>
                                <td>
                                    @if ($session->exit_time === null)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-primary">Completed</span>
                                    @endif
                                </td>
                                <td>{{ $session->payment_method ?? '-' }}</td>
                                <td>
                                    {{ $session->total_charges !== null
                                        ? 'RM ' . number_format((float) $session->total_charges, 2)
                                        : '-' }}
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a
                                            href="{{ route('sessions.show', $session->id) }}"
                                            class="btn btn-sm btn-outline-secondary">
                                            View
                                        </a>

                                        @if ($session->exit_time === null)
                                            <a
                                                href="{{ route('sessions.checkout', $session->id) }}"
                                                class="btn btn-sm btn-primary">
                                                Checkout
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No parking sessions found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $sessions->links() }}
            </div>
        </div>
    </div>

    <!-- Check in modal -->
    <div class="modal fade" id="checkInModal" tabindex="-1" aria-labelledby="checkInModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('sessions.checkin') }}">
                    @csrf
                    @method('POST')

                    <div class="modal-header">
                        <h5 class="modal-title" id="checkInModalLabel">
                            Check In Parking Session
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                        </button>
                    </div>

                    <div class="modal-body">
                        @error('parking_full')
                            <div class="alert alert-danger">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="mb-3">
                            <label for="checkin_plate_number" class="form-label">
                                Plate Number
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="checkin_plate_number"
                                name="checkin_plate_number"
                                value="{{ old('checkin_plate_number') }}"
                                maxlength="20"
                                required>
                            @error('checkin_plate_number')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Entry Time Preview</label>

                            <input
                                type="text"
                                class="form-control"
                                id="entry_time_preview"
                                disabled
                            >
                        </div>

                        @if (auth()->user()->role === 'Admin')
                            <div class="mb-3">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary"
                                    id="toggleCustomTime">
                                    {{ old('entry_time') ? 'Use Current Time Instead' : 'Set Custom Entry Time' }}
                                </button>
                            </div>

                            <div
                                class="mb-3 {{ old('entry_time') ? '' : 'd-none' }}"
                                id="customTimeContainer">

                                <label for="entry_time" class="form-label">
                                    Custom Entry Time
                                </label>

                                <input
                                    type="datetime-local"
                                    class="form-control"
                                    id="entry_time"
                                    name="entry_time"
                                    max="{{ now()->format('Y-m-d\TH:i') }}"
                                    step="1"
                                    value="{{ old('entry_time') }}"
                                >

                                @error('entry_time')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Pricing Version</label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $currentPricingVersion->version_name }}"
                                disabled
                            >

                            <small class="text-muted">
                                Automatically assigned when the vehicle checks in.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="note" class="form-label">
                                Note
                            </label>

                            <textarea
                                class="form-control"
                                id="note"
                                name="note"
                                rows="3">{{ old('note') }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit" class="btn btn-primary">
                            Check In
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = new bootstrap.Modal(
                document.getElementById('checkInModal')
            );

            modal.show();
        });
    </script>
@endif

<script>
    // Update the time preview
    const checkInModal = document.getElementById('checkInModal');
    const previewInput = document.getElementById('entry_time_preview');

    document.getElementById('sort').addEventListener('change', function () {
        this.form.submit();
    });

    function updatePreview() {
        previewInput.value = new Date().toLocaleString('en-MY', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        });
    }

    updatePreview();
    setInterval(updatePreview, 1000);
    checkInModal.addEventListener('show.bs.modal', updatePreview);

    // Admin custom time
    const toggleCustomTime = document.getElementById('toggleCustomTime');
    const customTimeContainer = document.getElementById('customTimeContainer');
    const customTimeInput = document.getElementById('entry_time');

    if (toggleCustomTime) {
        toggleCustomTime.addEventListener('click', function () {
            const isHidden = customTimeContainer.classList.contains('d-none');

            if (isHidden) {
                customTimeContainer.classList.remove('d-none');
                toggleCustomTime.textContent = 'Use Current Time Instead';
            } else {
                customTimeContainer.classList.add('d-none');
                toggleCustomTime.textContent = 'Set Custom Entry Time';

                // Clear the custom time so the backend uses now()
                customTimeInput.value = '';
            }
        });
    }
</script>

@endsection
