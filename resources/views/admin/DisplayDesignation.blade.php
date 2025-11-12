@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Designation</h1>

        <!-- Search Filter Form -->
        <form method="GET" action="{{ route('admin.DisplayDesignation') }}">
            <div class="row mb-3 align-items-end">
                <div class="col-md-3">
                    <label for="departmentName" class="form-label">Department Name</label>
                    <input type="text" class="form-control" id="departmentName" name="departmentName" value="{{ request('departmentName') }}">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="All" {{ request('status') == 'All' ? 'selected' : '' }}>All</option>
                        <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-danger me-2" type="submit">Show</button>
                    <a href="{{ route('admin.DisplayDesignation') }}" class="btn btn-danger">Reset</a>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('admin.AddDesignation') }}" class="btn btn-danger">
                        <i class="fa-solid fa-plus"></i>
                    </a>
                </div>
            </div>
        </form>

        <!-- Page Size and Record Count -->

        <!-- Departments Table -->
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Company Name</th>
                    <th>Branch Name</th>
                    <th>Department Name</th>
                    <th>Designation Name</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($departments as $department)
                    <tr>
                        <td>{{ $department->id }}</td>
                        <td>{{ $department->companyName }}</td>
                        <td>{{ $department->branchName }}</td>
                        <td>{{ $department->departmentName }}</td>
                        <td>{{ $department->designation }}</td> <!-- Corrected this line -->
                        <td>{{ $department->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
