@extends('layouts.app')
@section('content')
    <div class="container mt-4">
        <!-- Breadcrumb -->

        <!-- Form Header -->
        <h4 class="mb-4">Add Vehicle Type</h4>

        <!-- Form -->
        <div class="bg-white p-4 rounded shadow-sm">
            <form method="POST" action="{{ route('admin.AddVehicleMake') }}">
                @csrf
                <div class="col-sm-4">
                    <label for="vehicleMake" class="form-label">Vehicle Type: <span class="text-danger">*</span></label>
                    <select class="form-select" id="vehicleType" name="vehicleType" required>
                        @foreach ($vehicleTypes as $vehicleType)
                            <option value="{{ $vehicleType }}">{{ $vehicleType }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-4">
                    <label for="vehicleMake" class="form-label">Vehicle Make: <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="vehicleMake" name="vehicleMake" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status:</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="active" value="active"
                                checked>
                            <label class="form-check-label" for="active">Active</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="inactive" value="inactive">
                            <label class="form-check-label" for="inactive">Inactive</label>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-danger me-2">Save</button>
                    <button type="button" class="btn btn-danger">Cancel</button>
                </div>
            </form>
        </div>
    </div>
@endsection
