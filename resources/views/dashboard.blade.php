
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <h2 class="page-title">Parking Dashboard</h2>
        <p class="text-muted">Overview of parking operations.</p>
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
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($activeSessions as $session)
                            <tr>
                                <td>{{ $session->plate_number }}</td>
                                <td>{{ $session->entry_time->format('d M Y, H:i') }}</td>
                                <td>{{ $session->entryHandler->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    No active parking sessions.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    No completed parking sessions.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
