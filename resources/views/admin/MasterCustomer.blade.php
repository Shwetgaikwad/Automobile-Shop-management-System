@extends('layouts.app')

@section('content')

<div class="container">
    <!-- Page Title -->
    <h2 class="mb-4">Customer List</h2>

    <!-- Search Filters Form -->
    <form method="GET" action="{{ route('admin.MasterCustomer') }}">
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-3">
                <input type="text" name="customer_name" class="form-control" value="{{ request('customer_name') }}" placeholder="Customer Name">
            </div>
            <div class="col-12 col-md-3">
                <input type="text" name="mobile" class="form-control" value="{{ request('mobile') }}" placeholder="Mobile No">
            </div>
            <div class="col-12 col-md-3">
                <input type="text" name="chassis_no" class="form-control" value="{{ request('chassis_no') }}" placeholder="Chassis No">
            </div>
            <div class="col-12 col-md-3">
                <input type="text" name="vehicle_no" class="form-control" value="{{ request('vehicle_no') }}" placeholder="Vehicle No">
            </div>
            <div class="col-12 col-md-3">
                <select class="form-select" name="status">
                    <option value="">All</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-12">
                <div class="d-flex justify-content-between">
                    <button class="btn btn-danger" type="submit">Show</button>
                    {{-- <a href="{{ route('admin.EditMasterCustomer') }}" class="btn btn-secondary">Reset</a> --}}
                    <a href="{{ route('admin.AddMasterCustomer') }}" class="btn btn-danger">+</a>
                </div>
            </div>
        </div>
    </form>

    <!-- Table Section -->
    <div class="table-responsive">
        <div class="d-flex justify-content-between mb-2">
            <div class="me-3">
                Page Size:
                <select class="form-select-sm d-inline-block w-auto">
                    <option>10</option>
                    <option>25</option>
                    <option>50</option>
                </select>
            </div>
            <div>
                No. of Records: {{ $customers->count() }}
            </div>
        </div>

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Customer Code</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Status</th>
                    <th>Edit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $index => $customer)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ 'Cust-' . str_pad($customer->id, 6, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $customer->customer_name }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->customer_mobile }}</td>
                    <td>
                        @if($customer->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                    <td>
                        {{-- <a href="{{ route('admin.EditMasterCustomer') }}" class="btn btn-dark"><i class="bi bi-phone"></i> --}}
                        </a>
                    </td>
                </tr>
                @endforeach --
            </tbody>
        </table>
    </div>
</div>

@endsection
