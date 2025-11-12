@extends('layouts.app')
@section('content')
    <style>
        .required:after {
            content: "*";
            color: red;
            margin-left: 2px;
        }
    </style>
    <div class="container mt-4">
        <!-- Insurance Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-2">Add Insurance</h5>

            </div>
            <div class="card-body">

                <!-- Insurance Information Section -->
                <h6 class="text-primary mb-3">Insurance Information</h6>
                <form method="POST" action="{{ route('admin.AddInsurance') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">Insurance Code</label>
                            <input type="text" class="form-control" name="insurance_code" value="INSU-" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Insurance Name</label>
                            <input type="text" class="form-control" name="insurance_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Country Name</label>
                            <select class="form-select" name="country_name">
                                <option>India</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">State Name</label>
                            <select class="form-select" name="state_name">
                                <option>Maharashtra</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">City Name</label>
                            <select class="form-select" name="city_name">
                                <option>Pune</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Postal Code</label>
                            <input type="text" class="form-control" name="postal_code">
                        </div>
                    </div>

                    <h6 class="text-primary mb-3 mt-4">Contact Information</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">Contact Person</label>
                            <input type="text" class="form-control" name="contact_person" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Designation</label>
                            <input type="text" class="form-control" name="designation" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fax No</label>
                            <input type="text" class="form-control" name="fax_no">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Mobile</label>
                            <input type="tel" class="form-control" name="mobile" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Status</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" value="active" checked>
                                    <label class="form-check-label" for="activeStatus">Active</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" value="inactive">
                                    <label class="form-check-label" for="inactiveStatus">Inactive</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-danger">Save</button>
                        <button type="button" class="btn btn-secondary">Cancel</button>
                    </div>
                </form>

            </div>
        </div>

        <!-- Service Form -->
        {{-- <div class="card">
            <div class="card-header">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Inventory Master</a></li>
                        <li class="breadcrumb-item active">Service List</li>
                    </ol>
                </nav>
            </div>
            <div class="card-body">
                <h5 class="card-title mb-4">Add Service</h5>
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">Service Code</label>
                            <input type="text" class="form-control" value="SER-24270" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Service Name</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Rate</label>
                            <input type="number" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hour</label>
                            <input type="text" class="form-control" placeholder="HH:MM">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Internal Note</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">HSN Code</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Status</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="serviceStatus" id="serviceActiveStatus" checked>
                                    <label class="form-check-label" for="serviceActiveStatus">Active</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="serviceStatus" id="serviceInactiveStatus">
                                    <label class="form-check-label" for="serviceInactiveStatus">Inactive</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-danger">Save</button>
                        <button type="button" class="btn btn-secondary">Cancel</button>
                    </div>
                </form>
            </div>
        </div> --}}
    </div>
@endsection
