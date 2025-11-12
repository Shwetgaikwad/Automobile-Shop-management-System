@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12 d-flex justify-content-between align-items-center mb-4">
            <h2>Add Department</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="#">General Master</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Department List</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.AddServiceDepartment') }}">
                @csrf
                <div class="mb-3">
                    <label for="departmentName" class="form-label">Department Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="departmentName" id="departmentName" required value="{{ old('departmentName') }}">
                    @error('departmentName')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Status :</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="active" value="active" {{ old('status', 'active') == 'active' ? 'checked' : '' }}>
                            <label class="form-check-label" for="active">Active</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="inactive" value="inactive" {{ old('status') == 'inactive' ? 'checked' : '' }}>
                            <label class="form-check-label" for="inactive">Inactive</label>
                        </div>
                    </div>
                    @error('status')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-danger me-2">Save</button>
                    <button type="button" class="btn btn-outline-danger">Cancel</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
