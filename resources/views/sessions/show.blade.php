
@extends('layouts.app')

@section('title', 'Session Details')

@section('content')
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title">Parking Session Details</h2>
            <p class="text-muted mb-0">Session ID: {{ $session->id }}</p>
        </div>

        <div class="d-flex gap-2">
            @if ($session->exit_time === null)
                <button
                    type="button"
                    class="btn btn-outline-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#editSessionModal">
                    Edit
                </button>

                <a
                    href="{{ route('sessions.checkout', $session->id) }}"
                    class="btn btn-primary">
                    Checkout
                </a>
            @endif
            <a
                href="{{ route('sessions.index') }}"
                class="btn btn-outline-secondary">
                Back to Sessions
            </a>
        </div>
    </div>

    <div class="card dashboard-card mb-4">
        <div class="card-header bg-white fw-semibold">
            Vehicle Information
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="text-muted small">Plate Number</label>
                    <h5>{{ $session->plate_number }}</h5>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Session Status</label>
                    <h5>{{ $session->exit_time ? 'Completed' : 'Active'  }}</h5>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Entry Time</label>
                    <p>{{ $session->entry_time->format('d M Y, H:i') }}</p>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Exit Time</label>
                    <p>{{ $session->exit_time?->format('d M Y, H:i') ?? '-' }}</p>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Duration</label>
                    <p>{{ $duration->format('%a days %h hours %i minutes') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card dashboard-card mb-4">
        <div class="card-header bg-white fw-semibold">
            Pricing Information
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="text-muted small">Pricing Version</label>
                    <p>{{ $session->pricingVersion->version_name ?? '-' }}</p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Customer Category</label>
                    <p>
                        {{ $session->pricingVersionRule->category ?? '-' }}
                    </p>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">First Two Hours</label>
                    <p>
                        {{ $session->pricingVersionRule?->first_two_hours_rate !== null
                            ? 'RM ' . number_format((float)$session->pricingVersionRule->first_two_hours_rate, 2)
                            : '-'
                        }}
                    </p>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Subsequent Hour</label>
                    <p>
                        {{ $session->pricingVersionRule?->subsequent_hour_rate !== null
                            ? 'RM ' . number_format((float)$session->pricingVersionRule->subsequent_hour_rate, 2)
                            : '-'
                        }}
                    </p>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Maximum Daily Rate</label>
                    <p>
                        {{ $session->pricingVersionRule?->max_daily_rate !== null
                            ? 'RM ' . number_format((float)$session->pricingVersionRule->max_daily_rate, 2)
                            : '-'
                        }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="card dashboard-card mb-4">
        <div class="card-header bg-white fw-semibold">
            Payment Information
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="text-muted small">Payment Status</label>
                    <p>{{ $session->payment_status }}</p>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Payment Method</label>
                    <p>{{ $session->payment_method ?? '-' }}</p>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Total Charges</label>
                    <h5>
                        {{ $session->total_charges !== null
                            ? 'RM ' . number_format((float) $session->total_charges, 2)
                            : '-' }}
                    </h5>
                </div>
            </div>
        </div>
    </div>

    <div class="card dashboard-card mb-4">
        <div class="card-header bg-white fw-semibold">
            Operator Information
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="text-muted small">Entry Handled By</label>
                    <p>{{ $session->entryHandler->name }}</p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Exit Handled By</label>
                    <p>{{ $session->exitHandler?->name ?? '-' }}</p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Last Updated By</label>
                    <p>{{ $session->updater?->name ?? '-' }}</p>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Last Updated At</label>
                    <p>{{ $session->updated_at?->format('d M Y, H:i') ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card dashboard-card mb-4">
        <div class="card-header bg-white fw-semibold">
            Additional Notes
        </div>

        <div class="card-body">
            <p>{{ $session->note ?? '-' }}</p>
        </div>
    </div>


    <!-- Edit Modal -->
    @if ($session->exit_time === null)
    <div class="modal fade" id="editSessionModal" tabindex="-1" aria-labelledby="editSessionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="#">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title" id="editSessionModalLabel">
                            Edit Parking Session
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="plate_number" class="form-label">
                                Plate Number
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="plate_number"
                                name="plate_number"
                                value="{{ old('plate_number', $session->plate_number) }}"
                                maxlength="20"
                                required>
                            @error('plate_number')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        @if (auth()->user()->role === 'Admin')
                            <div class="mb-3">
                                <label for="entry_time" class="form-label">
                                    Entry Time
                                </label>

                                <input
                                    type="datetime-local"
                                    class="form-control"
                                    id="entry_time"
                                    name="entry_time"
                                    value="{{ $session->entry_time->format('Y-m-d\TH:i') }}"
                                    required>
                                @error('entry_time')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="note" class="form-label">
                                Note
                            </label>

                            <textarea
                                class="form-control"
                                id="note"
                                name="note"
                                rows="3">{{ old('note', $session->note) }}</textarea>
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
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = new bootstrap.Modal(
                document.getElementById('editSessionModal')
            );

            modal.show();
        });
    </script>
@endif
@endsection
