
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold">Parking Dashboard</h2>
        <p class="text-muted">Overview of parking operations.</p>
    </div>

    <div class="row g-3">
    <div class="col-md-4">
        <div class="card dashboard-card card-capacity">
            <div class="card-body">
                <h6>Total Capacity</h6>
                <h3>80</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card dashboard-card card-occupied">
            <div class="card-body">
                <h6>Occupied Spaces</h6>
                <h3>0</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card dashboard-card card-available">
            <div class="card-body">
                <h6>Available Spaces</h6>
                <h3>80</h3>
            </div>
        </div>
    </div>
</div>
@endsection
