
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

    <form method="POST"
        action="{{ route('sessions.checkout.complete', $session->id) }}">
        @csrf

        <input
            type="hidden"
            name="checkout_time"
            value="{{ $checkoutTimeToken }}">
        <input
            type="hidden"
            id="total_minutes"
            value="{{ $totalMinutes }}">

        <script>
            const pricingData = @json($pricingData);
        </script>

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
                        Parking Charges Rule
                    </div>

                    <div class="card-body d-flex flex-column">

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Customer Category</span>
                            <span class="fw-semibold" id="selected_category">-</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted" id="first_two_hours_label">First Two Hours</span>
                            <span id="first_two_hours">-</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted" id="additional_hours_label">Additional Hours</span>
                            <span id="additional_hours">-</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted" id="max_daily_rate_label">Maximum Daily Rate</span>
                            <span id="max_daily_rate">-</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-semibold">Total Charges</span>
                            <h3 class="page-title mb-0" id="total_charges">RM 0.00</h3>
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

<script>
    const categorySelect = document.getElementById('category');

    const totalMinutes = Number(
        document.getElementById('total_minutes').value
    );

    function updateCharges() {
        const category = categorySelect.value;
        const rule = pricingData[category];

        if (!rule) {
            return;
        }

        const firstTwoHoursRate = rule.first_two_hours_rate;
        const subsequentHourRate = rule.subsequent_hour_rate;
        const maxDailyRate = rule.max_daily_rate;

        // Identify completed 24-hour periods and remaining minutes.
        const completedPeriods = Math.floor(totalMinutes / 1440);
        const remainingMinutes = totalMinutes % 1440;

        // Calculate charges for the first 24-hour period.
        const firstPeriodMinutes = Math.min(totalMinutes, 1440);
        const firstPeriodHours = Math.ceil(
            Math.max(0, firstPeriodMinutes - 120) / 60
        );

        const firstPeriodCharges = Math.min(
            firstTwoHoursRate + (firstPeriodHours * subsequentHourRate),
            maxDailyRate
        );

        let totalCharges = firstPeriodCharges;
        let additionalHours = firstPeriodHours;

        // Calculate subsequent complete 24-hour periods.
        if (completedPeriods > 0) {
            const onwardDayCharges = Math.min(
                24 * subsequentHourRate,
                maxDailyRate
            );

            totalCharges += onwardDayCharges * (completedPeriods - 1);
            additionalHours += 24 * (completedPeriods - 1);
        }

        // Calculate any remaining hours after completed periods.
        if (completedPeriods > 0 && remainingMinutes > 0) {
            const remainingHours = Math.ceil(remainingMinutes / 60);

            const remainingCharges = Math.min(
                remainingHours * subsequentHourRate,
                maxDailyRate
            );

            totalCharges += remainingCharges;
            additionalHours += remainingHours;
        }

        // Update the pricing display.
        document.getElementById('selected_category').textContent = category;

        document.getElementById('first_two_hours_label').textContent =
            'First Two Hours';

        document.getElementById('first_two_hours').textContent =
            'RM ' + firstTwoHoursRate.toFixed(2);

        document.getElementById('additional_hours_label').textContent =
            'Additional Hours (RM ' + subsequentHourRate.toFixed(2) + '/hr)';

        document.getElementById('additional_hours').textContent =
            '(' + additionalHours + ' Hours) ' + ' RM ' +
            (additionalHours * subsequentHourRate).toFixed(2);

        document.getElementById('max_daily_rate_label').textContent =
            'Maximum Daily Rate';

        document.getElementById('max_daily_rate').textContent =
            'RM ' + maxDailyRate.toFixed(2);

        document.getElementById('total_charges').textContent =
            'RM ' + totalCharges.toFixed(2);
    }

    categorySelect.addEventListener('change', updateCharges);
    // Restore the pricing breakdown if a category is already selected.
    if (categorySelect.value) {
        updateCharges();
    }
</script>

@endsection
