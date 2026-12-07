
@extends('layouts.app')

@section('title', 'Pricing Rules')

@section('content')
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title">Pricing Rules</h2>
            <p class="text-muted">Manage parking rates and pricing categories.</p>
        </div>

        <div class="d-flex gap-2">
            <button
                type="button"
                class="btn btn-success"
                data-bs-toggle="modal"
                data-bs-target="#addPricingRuleModal">
                Add Pricing Rule
            </button>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <small class="text-muted">Current Pricing Version</small>
            <h5 class="mt-2">{{ $currentVersion->version_name }}</h5>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Active Pricing Rules</h5>
                <span class="text-muted small">
                    {{ $pricingRules->total() }} records
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Category</th>
                            <th>First Two Hours</th>
                            <th>Subsequent Hour</th>
                            <th>Maximum Daily</th>
                            @if (auth()->user()->role === 'Admin')
                                <th>Action</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pricingRules as $rule)
                            <tr>
                                <td class="fw-semibold">{{ $rule->category }}</td>
                                <td>RM {{ number_format($rule->first_two_hours_rate, 2) }}</td>
                                <td>RM {{ number_format($rule->subsequent_hour_rate, 2) }}</td>
                                <td>RM {{ number_format($rule->max_daily_rate, 2) }}</td>

                                @if (auth()->user()->role === 'Admin')
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-id="{{ $rule->id }}"
                                                data-category="{{ $rule->category }}"
                                                data-firstTwo="{{ $rule->first_two_hours_rate }}"
                                                data-subsequent="{{ $rule->subsequent_hour_rate }}"
                                                data-maxDaily="{{ $rule->max_daily_rate }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editPricingRuleModal"
                                            >
                                                Edit
                                            </button>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-danger"
                                            >
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role === 'Admin' ? 5 : 4 }}"
                                    class="text-center text-muted py-4">
                                    No active pricing rules found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $pricingRules->links() }}
            </div>
        </div>
    </div>


    <!-- Add Pricing Rule Modal -->
    <div class="modal fade" id="addPricingRuleModal" tabindex="-1"
        aria-labelledby="addPricingRuleModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="addPricingRuleModalLabel">
                        Add Pricing Rule
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form method="POST" action="{{ route('pricing-rules.store') }}">
                    @csrf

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
                        <div class="mb-3">
                            <label for="category" class="form-label">Category Name</label>
                            <input
                                type="text"
                                class="form-control"
                                id="category"
                                name="category"
                                maxlength="100"
                                value="{{ old('category') }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="firstTwoHoursRate" class="form-label">
                                First Two Hours (RM)
                            </label>
                            <input
                                type="number"
                                class="form-control"
                                id="firstTwoHoursRate"
                                name="first_two_hours_rate"
                                value="{{ old('first_two_hours_rate') }}"
                                min="0"
                                step="0.01"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="subsequentHourRate" class="form-label">
                                Subsequent Hour (RM)
                            </label>
                            <input
                                type="number"
                                class="form-control"
                                id="subsequentHourRate"
                                name="subsequent_hour_rate"
                                value="{{ old('subsequent_hour_rate') }}"
                                min="0"
                                step="0.01"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="maxDailyRate" class="form-label">
                                Maximum Daily Rate (RM)
                            </label>
                            <input
                                type="number"
                                class="form-control"
                                id="maxDailyRate"
                                name="max_daily_rate"
                                value="{{ old('max_daily_rate') }}"
                                min="0"
                                step="0.01"
                                required>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="form-label">Current Version</label>
                            <input type="text" class="form-control" disabled
                                value="{{ $currentVersion->version_name }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="versionName" class="form-label">
                                New Version Name
                            </label>
                            <input
                                type="text"
                                class="form-control"
                                id="versionName"
                                name="version_name"
                                value="{{ old('version_name') }}"
                                maxlength="100"
                                required>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Create Pricing Rule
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
                document.getElementById('addPricingRuleModal')
            );

            modal.show();
        });
    </script>
@endif
@endsection
