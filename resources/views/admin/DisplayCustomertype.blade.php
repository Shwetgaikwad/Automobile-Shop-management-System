@extends('layouts.app')
@section('content')
    <style>
        .table-responsive {
            overflow-x: auto;
        }

        .search-area {
            background-color: #f8f9fa;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
        }
    </style>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center mb-4">
                <h2>Customer Type</h2>
                
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <!-- Search filters -->
                <form method="GET" action="{{ route('admin.DisplayCustomerType') }}">
                    <div class="search-area">
                        <div class="row align-items-end">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label for="customerTypeSearch" class="form-label">Customer Type</label>
                                <input type="text" class="form-control" id="customerTypeSearch" name="customerType"
                                    value="{{ request('customerType') }}">
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label for="statusFilter" class="form-label">Status</label>
                                <select class="form-select" id="statusFilter" name="status">
                                    <option value="All" {{ request('status') == 'All' ? 'selected' : '' }}>All</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                        Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-4 d-flex">
                                <button type="submit" class="btn btn-danger me-2">Show</button>
                                <button type="button" class="btn btn-outline-secondary"
                                    onclick="window.location.href = '{{ route('admin.DisplayCustomerType') }}'">Reset</button>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- Add new button and pagination controls -->
                <div class="row mb-3">
                    <div class="col-md-6 d-flex align-items-center order-md-2 justify-content-md-end mb-3 mb-md-0">
                        <a href="{{ route('admin.Addcustomertype') }}" class="btn btn-danger">
                            <i class="bi bi-plus"></i> Add New
                        </a>
                    </div>
                    <div class="col-md-6 d-flex align-items-center order-md-1">
                        <div class="d-flex align-items-center me-3">
                            <label for="pageSize" class="form-label me-2 mb-0">Page Size:</label>
                            <input type="number" class="form-control form-control-sm" id="pageSize" name="pageSize"
                                value="{{ request('pageSize', 10) }}" style="width: 60px;">
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="me-2">No. of Record's : {{ $customerTypes->total() }}</span>
                        </div>
                    </div>
                </div>
                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 80px;">Sr. No.</th>
                                <th>Customer Type</th>
                                <th>Status</th>
                                <th style="width: 80px;">Edit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($customerTypes as $index => $customerType)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $customerType->customer_type }}</td>
                                    <td>{{ ucfirst($customerType->status) }}</td>
                                    {{-- <td>
<a href="{{ route('customer-types.edit', $customerType->id) }}" class="btn
btn-warning btn-sm">Edit</a>
</td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $customerTypes->links() }}
                </div>
            </div>
        </div>
    </div>
    @endsection
