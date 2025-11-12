@extends('layouts.app')
@section('content')
    <style>
        .form-select {
            background-color: white;
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-add {

            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
        }

        .btn-add:hover {
            background-color: #bb2d3b;
            border-color: #bb2d3b;
            color: white;
        }
    </style>

    <div class="container mt-4">
        <h5 class="section-header">Employee List</h5>
        <form method="GET" action="{{ route('admin.DisplayEmployee') }}">
            <div class="row mb-3 align-items-end">
                <div class="col-md-3">
                    <label for="empname" class="form-label">Employee Name</label>
                    <input type="text" class="form-control" id="empname" name="empname" value="{{ request('empname') }}">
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
                    <a href="{{ route('admin.DisplayEmployee') }}" class="btn btn-danger">Reset</a>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('admin.AddEmployee') }}" class="btn btn-danger">
                        <i class="fa-solid fa-plus"></i>
                    </a>
                </div>
            </div>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Employee Code</th>
                    <th>Employee Name</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Company</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Salary</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $employee)
                    <tr>
                        <td>{{ $employee->empcode }}</td>
                        <td>{{ $employee->empname }}</td>
                        <td>{{ $employee->gender }}</td>
                        <td>{{ $employee->dob }}</td>
                        <td>{{ $employee->companyname }}</td>
                        <td>{{ $employee->department }}</td>
                        <td>{{ $employee->designation }}</td>
                        <td>{{ $employee->salary }}</td>
                        <td>{{ $employee->status }}</td>
                        <td>
                            {{-- <a href="{{ route('admin.editEmployee', $employee->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <form action="{{ route('admin.deleteEmployee', $employee->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form> --}}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
