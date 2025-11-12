@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Add Designation</h4>
    <form method="POST" action="{{ route('admin.AddDesignation') }}">
        @csrf
        <!-- Company Name -->
        <div class="mb-3 row">
            <label for="companyName" class="col-sm-2 col-form-label">Company Name: <span class="text-danger">*</span></label>
            <div class="col-sm-4">
                <select class="form-select" id="companyName" name="companyName" required>
                    @foreach($companies as $company)
                        <option value="{{ $company }}">{{ $company }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Branch Name -->
        <div class="mb-3 row">
            <label for="branchName" class="col-sm-2 col-form-label">Branch Name: <span class="text-danger">*</span></label>
            <div class="col-sm-4">
                <select class="form-select" id="branchName" name="branchName" required>
                    @foreach($branches as $branch)
                        <option value="{{ $branch }}">{{ $branch }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Department Name -->
        <div class="mb-3 row">
            <label for="departmentName" class="col-sm-2 col-form-label">Department Name: <span class="text-danger">*</span></label>
            <div class="col-sm-4">
                <select class="form-select" id="departmentName" name="departmentName" required>
                    @foreach($departments as $department)
                        <option value="{{ $department }}">{{ $department }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Designation Name -->
        <div class="mb-3 row">
            <label for="designation" class="col-sm-2 col-form-label">Designation Name: <span class="text-danger">*</span></label>
            <div class="col-sm-4">
                <input type="text" class="form-control" id="designation" name="designation" required>
            </div>
        </div>

        <!-- Status -->
        <div class="mb-3 row">
            <label class="col-sm-2 col-form-label">Status:</label>
            <div class="col-sm-4">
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

        <!-- Buttons -->
        <div class="mb-3 row">
            <div class="col-sm-2"></div>
            <div class="col-sm-4">
                <button type="submit" class="btn btn-danger me-2">Save</button>
                <button type="button" class="btn btn-danger">Cancel</button>
            </div>
        </div>
    </form>
</div>
@endsection
