
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title">Parking Dashboard</h2>
            <p class="text-muted">Overview of parking operations.</p>
        </div>
        @if (auth()->user()->role === 'Admin')
            <button
                type="button"
                class="btn btn-outline-primary btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#editCapacityModal">
                Edit Capacity
            </button>
        @endif
    </div>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="card dashboard-card card-capacity">
                <div class="card-body">
                    <h6>Total Capacity</h6>
                    <h3>{{ $totalSpaces }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card card-unavailable">
                <div class="card-body">
                    <h6>Unavailable Spaces</h6>
                    <h3>{{ $unavailableSpaces }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card card-occupied">
                <div class="card-body">
                    <h6>Occupied Spaces</h6>
                    <h3>{{ $occupiedSpaces }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card card-available">
                <div class="card-body">
                    <h6>Available Spaces</h6>
                    <h3 class="
                        @if ($availableSpaces <= 0)
                            text-danger
                        @elseif ($availableSpaces <= 10)
                            text-warning
                        @else
                            text-success
                        @endif
                    ">
                        {{ $availableSpaces }}
                        @if ($availableSpaces < 0)
                            (Abnormal)
                        @endif
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial and activity overview -->
    <div class="row g-3 mt-2">
        <div class="col-md-6">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6 class="text-muted">Today's Collected Revenue</h6>
                    <h3>RM {{ number_format($todayRevenue, 2) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6 class="text-muted">Vehicles Stayed Over 72H</h6>
                    <h3>{{ $vehiclesActivelyStayedOver72H }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-2">
        <div class="col-md-6">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6 class="text-muted">Vehicles Entered Today</h6>
                    <h3>{{ $vehiclesEnteredToday }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card dashboard-card">
                <div class="card-body">
                    <h6 class="text-muted">Vehicles Exited Today</h6>
                    <h3>{{ $vehiclesExitedToday }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest active sessions -->
    <div class="card dashboard-card mt-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Latest Active Sessions</h5>
                <span class="badge bg-success">Active</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Plate Number</th>
                            <th>Entry Time</th>
                            <th>Entry Handled By</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($activeSessions as $session)
                            <tr>
                                <td>{{ $session->plate_number }}</td>
                                <td>{{ $session->entry_time->format('d M Y, H:i') }}</td>
                                <td>{{ $session->entryHandler->name }}</td>
                                <td>
                                    <a
                                        href="{{ route('sessions.show', $session->id) }}"
                                        class="btn btn-sm btn-outline-secondary">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    No active parking sessions.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @if ($totalActiveSessinos > 5)
                    <div class="text-center">
                        <a href="{{ route('sessions.index', ['status' => 'active']) }}"
                            class="btn btn-sm btn-outline-primary">
                            View All
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Lastest completed sessions -->
    <div class="card dashboard-card mt-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Latest Completed Sessions</h5>
                <span class="badge bg-secondary">Completed</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Plate Number</th>
                            <th>Exit Time</th>
                            <th>Total Charges</th>
                            <th>Payment Method</th>
                            <th>Exit Handle By</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($completedSessions as $session)
                            <tr>
                                <td>{{ $session->plate_number }}</td>
                                <td>{{ $session->exit_time->format('d M Y, H:i') }}</td>
                                <td>RM {{ number_format($session->total_charges, 2) }}</td>
                                <td>{{ $session->payment_method }}</td>
                                <td>{{ $session->exitHandler->name }}</td>
                                <td>
                                    <a
                                        href="{{ route('sessions.show', $session->id) }}"
                                        class="btn btn-sm btn-outline-secondary">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No completed parking sessions.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @if ($totalCompletedSessions > 5)
                    <div class="text-center">
                        <a href="{{ route('sessions.index', ['status' => 'completed']) }}"
                            class="btn btn-sm btn-outline-primary">
                            View All
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Edit Capacity Modal -->
<div class="modal fade" id="editCapacityModal" tabindex="-1"
    aria-labelledby="editCapacityModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="editCapacityModalLabel">
                    Edit Parking Capacity
                </h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>

            <form method="POST" action="{{ route('capacity.update') }}">
                @csrf
                @method('PUT')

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

                    <!-- Total Spaces -->
                    <div class="mb-3">
                        <label for="totalSpaces" class="form-label">
                            Total Spaces
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            id="totalSpaces"
                            name="total_spaces"
                            min="0"
                            step="1"
                            value="{{ old('total_spaces', $totalSpaces) }}"
                            required
                        >
                    </div>

                    <!-- Unavailable Spaces -->
                    <div class="mb-3">
                        <label for="unavailableSpaces" class="form-label">
                            Unavailable Spaces
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            id="unavailableSpaces"
                            name="unavailable_spaces"
                            min="0"
                            step="1"
                            value="{{ old('unavailable_spaces', $unavailableSpaces) }}"
                            required
                        >

                        <small class="text-muted">
                            Cannot exceed total parking spaces.
                        </small>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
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

@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = new bootstrap.Modal(
                document.getElementById('editCapacityModal')
            );

            modal.show();
        });
    </script>
@endif
@endsection
