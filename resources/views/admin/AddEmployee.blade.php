@extends('layouts.app')
@section('content')



<style>
    .section-header {
        color: #fd7e14;
        border-bottom: 1px solid #dee2e6;
        padding-bottom: 0.5rem;
        margin-bottom: 1.5rem;
    }
    .profile-placeholder {
        max-width: 200px;
        border: 1px solid #dee2e6;
        padding: 1rem;
    }
    .required:after {
        content: " *";
        color: red;
    }
</style>

<div class="container mt-4">
    <form class="needs-validation" method="POST" action="{{ route('admin.AddEmployee') }}" novalidate>
        @csrf
        
        <!-- Personal Information Section -->
        <h5 class="section-header">Personal Information</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label required">Employee Code</label>
                    <div class="col-sm-8">
                        <input type="text" name="empcode" class="form-control" value="EMP-" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">Gender</label>
                    <div class="col-sm-8">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="male" checked>
                            <label class="form-check-label" for="male">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="female">
                            <label class="form-check-label" for="female">Female</label>
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">Date of Birth</label>
                    <div class="col-sm-8">
                        <input type="date"  name="dob" class="form-control">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label required">Employee Name</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="empname" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">Marital Status</label>
                    <div class="col-sm-8">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="maritalStatus" id="single" checked>
                            <label class="form-check-label" for="single">Single</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="maritalStatus" id="married">
                            <label class="form-check-label" for="married">Married</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employment Details Section -->
        <h5 class="section-header">Employment Details</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label required">Company</label>
                    <div class="col-sm-8">
                        <select class="form-select" name="companyname" required>
                            @foreach($companies as $company)
                                <option value="{{ $company }}">{{ $company }}</option>
                            @endforeach
                        </select>

                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label required">Department</label>
                    <div class="col-sm-8">
                        <select class="form-select" name="department" required>
                            @foreach($departments as $department)
                                <option value="{{ $department }}">{{ $department }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">Joining Date</label>
                    <div class="col-sm-8">
                        <input type="date" name="joining_date" class="form-control">
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label required">Reporting To</label>
                    <div class="col-sm-8">
                        <select class="form-select" name="reportingto" required>
                            <option selected>Admin</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label required">Branch</label>
                    <div class="col-sm-8">
                        <select class="form-select" name="branch" required>
                            @foreach($branches as $branch)
                                <option value="{{ $branch }}">{{ $branch }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label required">Designation</label>
                    <div class="col-sm-8">
                        <select class="form-select" name="designation" required>
                            @foreach($designations as $designation)
                                <option value="{{ $designation }}">{{ $designation }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">Work Email</label>
                    <div class="col-sm-8">
                        <input type="email" name="workemail" class="form-control">
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label required">Salary</label>
                    <div class="col-sm-8">
                        <input type="number" name="salary" class="form-control" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Details Section -->
        <h5 class="section-header">Contact Details</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label required">Mobile 1</label>
                    <div class="col-sm-8">
                        <input type="tel" name="mobile1" class="form-control" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">Email</label>
                    <div class="col-sm-8">
                        <input type="email" name="email" class="form-control">
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label required">State</label>
                    <div class="col-sm-8">
                        <select class="form-select" name="state" required>
                            <option selected>Maharashtra</option>
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">Address</label>
                    <div class="col-sm-8">
                        <textarea class="form-control" name="address" rows="3"></textarea>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">Mobile 2</label>
                    <div class="col-sm-8">
                        <input type="tel" name="mobile2" class="form-control">
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label required">Country</label>
                    <div class="col-sm-8">
                        <select class="form-select" name="country" required>
                            <option selected>India</option>
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label required">City</label>
                    <div class="col-sm-8">
                        <select class="form-select" name="city" required>
                            <option selected>Pune</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bank Details Section -->
        <h5 class="section-header">Bank Details</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">Bank Name</label>
                    <div class="col-sm-8">
                        <input type="text" name="bank_name" class="form-control">
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">Account No</label>
                    <div class="col-sm-8">
                        <input type="text" name="account_no" class="form-control">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label required">User Name</label>
                    <div class="col-sm-8">
                        <input type="text" name="username" class="form-control" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label required">Password</label>
                    <div class="col-sm-8">
                        <input type="password"  name="password" class="form-control" required>

                    </div>
                </div>
            </div>
        </div>

        <!-- Employee Image Section -->
        <h5 class="section-header">Employee Status</h5>
        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label">Status</label>
                    <div class="col-sm-8">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="active" checked>
                            <label class="form-check-label" for="active">Active</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="inactive">
                            <label class="form-check-label" for="inactive">Inactive</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Buttons -->
        <div class="text-end">
            <button type="submit" class="btn btn-danger">Save</button>
            <button type="button" class="btn btn-danger ms-2">Cancel</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@endsection
