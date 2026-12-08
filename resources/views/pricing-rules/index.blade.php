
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
            <button type="button" class="btn btn-primary"
                id="addPricingRuleButton"
                data-bs-toggle="modal"
                data-bs-target="#pricingRuleModal">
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
                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary edit-pricing-rule"
                                                data-id="{{ $rule->id }}"
                                                data-category="{{ $rule->category }}"
                                                data-firsttwo="{{ $rule->first_two_hours_rate }}"
                                                data-subsequent="{{ $rule->subsequent_hour_rate }}"
                                                data-maxdaily="{{ $rule->max_daily_rate }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#pricingRuleModal">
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

    <!-- Add/Edit Pricing Rule Modal -->
    <div class="modal fade" id="pricingRuleModal" tabindex="-1"
        aria-labelledby="pricingRuleModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="pricingRuleModalLabel">
                        Add Pricing Rule
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="pricingRuleForm"
                    method="POST"
                    action="{{ route('pricing-rules.store') }}">

                    @csrf

                    <input type="hidden" name="_method"
                        id="pricingRuleMethod" disabled>

                    <input type="hidden" name="form_mode"
                        id="formMode" value="{{ old('form_mode', 'add') }}">

                    <input type="hidden" name="rule_id"
                        id="ruleId" value="{{ old('rule_id') }}">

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
                            <label for="category" class="form-label">
                                Category Name
                            </label>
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
                            <input
                                type="text"
                                class="form-control"
                                value="{{ $currentVersion->version_name }}"
                                disabled>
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

                        <!-- Edit-only field -->
                        <div class="mb-3" id="changeSummaryGroup" hidden>
                            <label for="changeSummary" class="form-label">
                                Change Summary
                            </label>
                            <textarea
                                class="form-control"
                                id="changeSummary"
                                name="change_summary"
                                rows="3"
                                maxlength="255">{{ old('change_summary') }}</textarea>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit" class="btn btn-primary"
                            id="pricingRuleSubmitButton">
                            Create Pricing Rule
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('pricingRuleForm');
        const modalTitle = document.getElementById('pricingRuleModalLabel');
        const submitButton = document.getElementById('pricingRuleSubmitButton');

        const methodInput = document.getElementById('pricingRuleMethod');
        const formMode = document.getElementById('formMode');
        const ruleId = document.getElementById('ruleId');

        const category = document.getElementById('category');
        const firstTwo = document.getElementById('firstTwoHoursRate');
        const subsequent = document.getElementById('subsequentHourRate');
        const maxDaily = document.getElementById('maxDailyRate');

        const versionName = document.getElementById('versionName');
        const changeSummary = document.getElementById('changeSummary');
        const changeSummaryGroup = document.getElementById('changeSummaryGroup');

        const storeUrl = @json(route('pricing-rules.store'));

        // Add mode
        document.getElementById('addPricingRuleButton')
            .addEventListener('click', function () {
                form.reset();

                form.action = storeUrl;
                methodInput.disabled = true;

                formMode.value = 'add';
                ruleId.value = '';

                changeSummaryGroup.hidden = true;
                changeSummary.required = false;

                modalTitle.textContent = 'Add Pricing Rule';
                submitButton.textContent = 'Create Pricing Rule';
            });

        // Edit mode
        document.querySelectorAll('.edit-pricing-rule')
            .forEach(function (button) {
                button.addEventListener('click', function () {
                    const id = this.dataset.id;

                    form.action = `/pricing-rules/${id}`;

                    methodInput.value = 'PUT';
                    methodInput.disabled = false;

                    formMode.value = 'edit';
                    ruleId.value = id;

                    category.value = this.dataset.category;
                    firstTwo.value = this.dataset.firsttwo;
                    subsequent.value = this.dataset.subsequent;
                    maxDaily.value = this.dataset.maxdaily;

                    versionName.value = '';
                    changeSummary.value = '';

                    changeSummaryGroup.hidden = false;
                    changeSummary.required = true;

                    modalTitle.textContent = 'Edit Pricing Rule';
                    submitButton.textContent = 'Save Changes';
                });
            });

        // Restore modal after validation failure
        @if ($errors->any())
            @if (old('form_mode') === 'edit' && old('rule_id'))
                const pricingRuleId = @json(old('rule_id'));

                form.action = `/pricing-rules/${pricingRuleId}`;

                methodInput.value = 'PUT';
                methodInput.disabled = false;

                formMode.value = 'edit';
                ruleId.value = pricingRuleId;

                changeSummaryGroup.hidden = false;
                changeSummary.required = true;

                modalTitle.textContent = 'Edit Pricing Rule';
                submitButton.textContent = 'Save Changes';
            @endif

            new bootstrap.Modal(
                document.getElementById('pricingRuleModal')
            ).show();
        @endif
    });
</script>
@endsection
