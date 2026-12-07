
@extends('layouts.app')

@section('title', 'Pricing Rules')

@section('content')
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
@endsection
