@extends('layouts.app')
@section('content')
<div class="container mt-4">

    <!-- Form Header -->
    <h4 class="mb-4">Add Vehicle Model</h4>

    <!-- Form -->
    <form class="row g-3" method="POST" action="{{ route('admin.AddVehicleModel') }}">
        @csrf
        <!-- Left Column -->
        <div class="col-md-6">
            <div class="mb-3">
                <label for="vehicleType" class="form-label">Vehicle Type: <span class="text-danger">*</span></label>
                <select class="form-select" name="vehicle_type" id="vehicleType" required>
                    @foreach ($vehicleTypes as $vehicleType)
                    <option value="{{ $vehicleType }}">{{ $vehicleType }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="mileage" class="form-label">Mileage:</label>
                <input type="text" class="form-control" name="mileage" id="mileage">
            </div>
            <div class="mb-3">
                <label for="vehicleMake" class="form-label">Vehicle Make: <span class="text-danger">*</span></label>
                <select class="form-select" name="vehicle_make" id="vehicleMake" required>
                    @foreach ($vehicleMakes as $vehicleMake)
                    <option value="{{ $vehicleMake }}">{{ $vehicleMake }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="cylinder" class="form-label">Cylinder:</label>
                <input type="text" class="form-control" name="cylinder" id="cylinder">
            </div>
            <div class="mb-3">
                <label for="fuelType" class="form-label">Fuel Type: <span class="text-danger">*</span></label>
                <select class="form-select" name="fuel_type" id="fuelType" required>
                    <option value="Petrol">Petrol</option>
                    <option value="Diesel">Diesel</option>
                    <option value="CNG">CNG</option>
                </select>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-md-6">
            <div class="mb-3">
                <label for="vehicleModel" class="form-label">Vehicle Model: <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="vehicle_model" id="vehicleModel" required>
            </div>
            <div class="mb-3">
                <label for="modelYear" class="form-label">Model Year: <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="model_year" id="modelYear" required>
            </div>
            <div class="mb-3">
                <label for="engine" class="form-label">Engine:</label>
                <input type="text" class="form-control" name="engine" id="engine">
            </div>
            <div class="mb-3">
                <label class="form-label">Status:</label>
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="status" id="active" value="active" checked>
                        <label class="form-check-label" for="active">Active</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="status" id="inactive" value="inactive">
                        <label class="form-check-label" for="inactive">Inactive</label>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-danger">Save</button>
                <button type="button" class="btn btn-danger ms-2">Cancel</button>
            </div>
        </div>
    </form>

</div>
@endsection
