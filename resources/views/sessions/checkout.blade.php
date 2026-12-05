
@extends('layouts.app')

@section('title', 'Parking Checkout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title">Parking Checkout</h2>
            <p class="text-muted mb-0">
                Session ID: {{ $session->id }}
            </p>
        </div>

        <a
            href="{{ route('sessions.show', $session->id) }}"
            class="btn btn-outline-secondary">
            Cancel Checkout
        </a>
    </div>

    <form method="POST" action="#">
        @csrf

        <input
            type="hidden"
            name="checkout_time"
            value="{{ $checkoutTimeToken }}">
        <div class="row g-4">

            <!-- Vehicle and Checkout Information -->
            <div class="col-lg-7">
                <div class="card dashboard-card">
                    <div class="card-header bg-white fw-semibold">
                        Vehicle & Checkout Information
                    </div>

                    <div class="card-body">

                        <div class="mb-4">
                            <label class="text-muted small">Plate Number</label>
                            <h3 class="page-title mb-0">
                                {{ $session->plate_number }}
                            </h3>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="text-muted small">Entry Time</label>
                                <p class="mb-0">
                                    {{ $session->entry_time->format('d M Y, H:i') }}
                                </p>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small">Checkout Time</label>
                                <p class="mb-0">
                                    {{ $checkoutTime->format('d M Y, H:i') }}
                                </p>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small">Parking Duration</label>
                                <p class="mb-0">{{ $durationHours }} hours {{ $durationMinutes }} minutes</p>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small">Pricing Version</label>
                                <p class="mb-0">
                                    {{ $session->pricingVersion->version_name }}
                                </p>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label for="category" class="form-label fw-semibold">
                                Customer Category
                            </label>

                            <select class="form-select" id="category" name="category" required>
                                <option value="" selected disabled hidden>
                                    Select Customer Category
                                </option>

                                @foreach ($pricingRules as $rule)
                                    <option value="{{ $rule->category }}">
                                        {{ $rule->category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="payment_method" class="form-label fw-semibold">
                                Payment Method
                            </label>

                            <select
                                class="form-select"
                                id="payment_method"
                                name="payment_method"
                                required>
                                <option value="" selected disabled hidden>
                                    Select Payment Method
                                </option>
                                <option value="Cash">Cash</option>
                                <option value="Card">Card</option>
                                <option value="E-wallet">E-wallet</option>
                            </select>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Parking Charges and Actions -->
            <div class="col-lg-5">
                <div class="card dashboard-card">
                    <div class="card-header bg-white fw-semibold">
                        Parking Charges
                    </div>

                    <div class="card-body d-flex flex-column">

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Customer Category</span>
                            <span class="fw-semibold">Public</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">First Two Hours</span>
                            <span>RM 5.00</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Additional Hours (4)</span>
                            <span>RM 8.00</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Maximum Daily Rate</span>
                            <span>RM 20.00</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-semibold">Total Charges</span>
                            <h3 class="page-title mb-0">RM 13.00</h3>
                        </div>

                        <div class="d-grid gap-2 mt-auto">
                            <button type="submit" class="btn btn-primary">
                                Confirm Payment & Complete Checkout
                            </button>
                        </div>

                        <p class="text-muted small mt-3 mb-0">
                            Payment must be received before completing checkout.
                        </p>

                    </div>
                </div>
            </div>

        </div>
    </form>
@endsection
