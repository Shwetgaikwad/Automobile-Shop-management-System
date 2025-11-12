@extends('layouts.app')
@section('content')
<style>
    .breadcrumb-item + .breadcrumb-item::before {
        content: "/";
    }
    .edit-icon {
        color: #f1592a;
    }
    .add-btn {
        background-color: #d9214e;
        border-color: #d9214e;
    }
    .show-btn {
        background-color: #d9214e;
        border-color: #d9214e;
    }
    .reset-btn {
        background-color: #d9214e;
        border-color: #d9214e;
    }
</style>
</head>
<body>
<div class="container-fluid mt-3">
    <div class="row">
        <div class="col-6">
            <h4>Insurance List</h4>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.AddInsurance') }}">
                <div class="row g-3 align-items-center mb-3">
                    <div class="col-md-3">
                        <label for="insuranceName" class="form-label">Insurance Name</label>
                        <input type="text" class="form-control" id="insuranceName" name="insuranceName" value="{{ request()->insuranceName }}">
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="All" {{ request()->status == 'All' ? 'selected' : '' }}>All</option>
                            <option value="Active" {{ request()->status == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ request()->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn show-btn text-white me-2">Show</button>
                        <a href="{{ route('admin.DisplayInsurance') }}" class="btn reset-btn text-white">Reset</a>
                    </div>
                    <div class="col-md-3 text-end d-flex align-items-end justify-content-end">
                        <a href="{{ route('admin.AddInsurance') }}" class="btn btn-danger">
                            <i class="fa-solid fa-plus"></i>
                        </a>
                    </div>
                </div>
            </form>

            <div class="row mb-2">
                <div class="col-md-6">
                    <div class="d-flex justify-content-start align-items-center">
                        <label class="me-2">Page Size:</label>
                        <select class="form-select form-select-sm" style="width: 70px;">
                            <option selected>10</option>
                            <option>25</option>
                            <option>50</option>
                            <option>100</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <span>No. of Records: {{ count($insurances) }}</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Insurance Code</th>
                            <th>Insurance Name</th>
                            <th>Contact Person Name</th>
                            <th>Address</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($insurances as $index => $insurance)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $insurance->insurance_code }}</td>
                                <td>{{ $insurance->insurance_name }}</td>
                                <td>{{ $insurance->contact_person }}</td>
                                <td>{{ $insurance->address }}</td>
                                <td>{{ $insurance->email }}</td>
                                <td>{{ $insurance->status }}</td>
                                <td class="text-center">
                                    <a href="" class="edit-icon"><i class="bi bi-pencil"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
