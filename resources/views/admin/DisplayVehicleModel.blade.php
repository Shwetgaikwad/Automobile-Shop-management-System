@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row g-3 align-items-end">
        <!-- Vehicle Type Input -->
        <div class="col-md-3">
            <form method="GET" action="{{ route('admin.DisplayVehicleModel') }}">
                <label for="vehicleType" class="form-label">Vehicle Type</label>
                <input type="text" class="form-control" name="vehicleType" value="{{ request()->input('vehicleType') }}" id="vehicleType">
        </div>

        <!-- Vehicle Make Input -->
        <div class="col-md-3">
            <label for="vehicleMake" class="form-label">Vehicle Make</label>
            <input type="text" class="form-control" name="vehicleMake" value="{{ request()->input('vehicleMake') }}" id="vehicleMake">
        </div>

        <!-- Mileage Input -->
        <div class="col-md-3">
            <label for="mileage" class="form-label">Mileage</label>
            <input type="text" class="form-control" name="mileage" value="{{ request()->input('mileage') }}" id="mileage">
        </div>

        <!-- Cylinder Input -->
        <div class="col-md-3">
            <label for="cylinder" class="form-label">Cylinder</label>
            <input type="text" class="form-control" name="cylinder" value="{{ request()->input('cylinder') }}" id="cylinder">
        </div>
    </div>

    <div class="row g-3 align-items-end">
        <!-- Fuel Type Input -->
        <div class="col-md-3">
            <label for="fuel_type" class="form-label">Fuel Type</label>
            <input type="text" class="form-control" name="fuel_type" value="{{ request()->input('fuel_type') }}" id="fuel_type">
        </div>

        <!-- Vehicle Model Input -->
        <div class="col-md-3">
            <label for="vehicleModel" class="form-label">Vehicle Model</label>
            <input type="text" class="form-control" name="vehicleModel" value="{{ request()->input('vehicleModel') }}" id="vehicleModel">
        </div>

        <!-- Model Year Input -->
        <div class="col-md-3">
            <label for="model_year" class="form-label">Model Year</label>
            <input type="text" class="form-control" name="model_year" value="{{ request()->input('model_year') }}" id="model_year">
        </div>

        <!-- Engine Input -->
        <div class="col-md-3">
            <label for="engine" class="form-label">Engine</label>
            <input type="text" class="form-control" name="engine" value="{{ request()->input('engine') }}" id="engine">
        </div>
    </div>

    <div class="row g-3 align-items-end">
        <!-- Status Dropdown -->
        <div class="col-md-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" name="status" id="status">
                <option value="All" {{ request()->input('status') == 'All' ? 'selected' : '' }}>All</option>
                <option value="active" {{ request()->input('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request()->input('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <!-- Filter Buttons -->
        <div class="col-md-3 text-end">
            <button type="submit" class="btn btn-danger">Show</button>
            <a href="{{ route('admin.DisplayVehicleModel') }}" class="btn btn-danger">Reset</a>
        </div>
    </div>
    </form>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table Header -->
    <h4 class="mb-4">Vehicle Model List</h4>

    <!-- Table -->
    <div class="bg-white p-4 rounded shadow-sm">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Vehicle Type</th>
                    <th>Vehicle Make</th>
                    <th>Vehicle Model</th>
                    <th>Mileage</th>
                    <th>Cylinder</th>
                    <th>Fuel Type</th>
                    <th>Model Year</th>
                    <th>Engine</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicleTypes as $vehicleType)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $vehicleType->vehicle_type }}</td>
                        <td>{{ $vehicleType->vehicle_make }}</td>
                        <td>{{ $vehicleType->vehicle_model }}</td>
                        <td>{{ $vehicleType->mileage }}</td>
                        <td>{{ $vehicleType->cylinder }}</td>
                        <td>{{ $vehicleType->fuel_type }}</td>
                        <td>{{ $vehicleType->model_year }}</td>
                        <td>{{ $vehicleType->engine }}</td>
                        <td>{{ ucfirst($vehicleType->status) }}</td>
                        {{-- <td>
                            <a href="{{ route('admin.EditVehicleModel', $vehicleType->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <a href="{{ route('admin.DeleteVehicleModel', $vehicleType->id) }}" class="btn btn-sm btn-danger">Delete</a>
                        </td> --}}
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center">No Vehicle Models found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
