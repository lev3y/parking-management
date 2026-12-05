 @extends('layouts.app')

@section('title', 'Parking Sessions')

@section('content')
    <div class="mb-4">
        <h2 class="page-title">Parking Sessions</h2>
        <p class="text-muted">View and search all parking sessions.</p>
    </div>

    <!-- Search and Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('sessions.index') }}">
                <div class="row g-3">
                    <div class="col-lg-6">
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
                                    <div class="dropdown">
                                        <button
                                            class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            Actions
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('sessions.show', $session->id) }}">
                                                    View
                                                </a>
                                            </li>

                                            @if ($session->exit_time === null && auth()->user()->role === 'Admin')
                                                <li>
                                                    <a class="dropdown-item" href="#">
                                                        Edit
                                                    </a>
                                                </li>
                                            @endif
                                        </ul>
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
@endsection
