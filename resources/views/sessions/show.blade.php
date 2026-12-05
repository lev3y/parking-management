
@extends('layouts.app')

@section('title', 'Session Details')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title">Parking Session Details</h2>
            <p class="text-muted mb-0">Session ID : {{ $session->id }}</p>
        </div>

        <a href="{{ route('sessions.index') }}" class="btn btn-outline-secondary">
            Back to Sessions
        </a>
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
@endsection
