@extends('layouts.app')

@section('content')

<div class="container">
    <!-- Page Title -->
    <h2 class="mb-4">Edit Customer Details</h2>

    <!-- Edit Customer Form -->
    <form method="POST" action="{{ route('admin.EditMasterCustomer', $customer->id) }}">
        @csrf
        @method('PUT') <!-- This tells Laravel that the form is updating an existing resource -->

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <label for="customer_name" class="form-label">Customer Name</label>
                <input type="text" id="customer_name" name="customer_name" class="form-control" value="{{ old('customer_name', $customer->customer_name) }}" required>
            </div>
            <div class="col-12 col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}" required>
            </div>
            <div class="col-12 col-md-6">
                <label for="customer_mobile" class="form-label">Mobile No</label>
                <input type="text" id="customer_mobile" name="customer_mobile" class="form-control" value="{{ old('customer_mobile', $customer->customer_mobile) }}" required>
            </div>
            <div class="col-12 col-md-6">
                <label for="chassis_no" class="form-label">Chassis No</label>
                <input type="text" id="chassis_no" name="chassis_no" class="form-control" value="{{ old('chassis_no', $customer->chassis_no) }}">
            </div>
            <div class="col-12 col-md-6">
                <label for="vehicle_no" class="form-label">Vehicle No</label>
                <input type="text" id="vehicle_no" name="vehicle_no" class="form-control" value="{{ old('vehicle_no', $customer->vehicle_no) }}">
            </div>
            <div class="col-12 col-md-6">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="active" {{ $customer->status == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $customer->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="col-12">
                <button class="btn btn-success" type="submit">Save Changes</button>
                <a href="{{ route('admin.EditMasterCustomer') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>

@endsection
