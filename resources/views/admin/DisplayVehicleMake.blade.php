@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row g-3 align-items-end">
        <!-- Vehicle Type Input -->
        <div class="col-md-4">
            <form method="GET" action="{{ route('admin.DisplayVehicleMake') }}">
                <label for="vehicleType" class="form-label">Vehicle Type</label>
                <input type="text" class="form-control" name="vehicleType" value="{{ request()->input('vehicleType') }}" id="vehicleType">
        </div>

        <!-- Status Dropdown -->
        <div class="col-md-4">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" name="status" id="status">
                <option value="All" {{ request()->input('status') == 'All' ? 'selected' : '' }}>All</option>
                <option value="active" {{ request()->input('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request()->input('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <!-- Plus Button (Redirect to Add Vehicle) -->
        <div class="col-md-4 text-end">
            <!-- Redirect to Add Vehicle Form -->
            <a href="{{ route('admin.AddVehicleMake') }}" class="btn btn-danger">
                <i class="fa-solid fa-plus"></i>
            </a>
        </div>

        <!-- Filter Buttons -->
        <div class="col-md-4">
            <button type="submit" class="btn btn-danger">Show</button>
            <a href="{{ route('admin.DisplayVehicleMake') }}" class="btn btn-danger">Reset</a>
        </div>
        </form>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table Header -->
    <h4 class="mb-4">Vehicle Type List</h4>

    <!-- Table -->
    <div class="bg-white p-4 rounded shadow-sm">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Vehicle Type</th>
                    <th>Vehicle Make</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vehicleTypes as $vehicleType)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $vehicleType->vehicle_type }}</td>
                        <td>{{ $vehicleType->vehicle_make }}</td>

                        <td>{{ ucfirst($vehicleType->status) }}</td>
                        <td>
                            <!-- Actions (Edit, Delete) could go here -->
                            <a href="#" class="btn btn-sm btn-primary">Edit</a>
                            <a href="#" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
