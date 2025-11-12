@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Supplier List</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.DisplaySupplier') }}">
                    <div class="row g-3 align-items-end">
                        <!-- Supplier Name Input -->
                        <div class="col-md-4">
                            <label for="first_name" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" value="{{ request('first_name') }}">
                        </div>

                        <div class="col-md-4">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" value="{{ request('last_name') }}">
                        </div>

                        <!-- Status Dropdown -->
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="All" {{ request('status') == 'All' ? 'selected' : '' }}>All</option>
                                <option value="On" {{ request('status') == 'On' ? 'selected' : '' }}>On</option>
                                <option value="Off" {{ request('status') == 'Off' ? 'selected' : '' }}>Off</option>
                            </select>
                        </div>

                        <!-- Search Button -->
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-danger">Show</button>
                        </div>
                    </div>
                </form>

                <!-- Reset Button (Optional) -->
                <div class="mt-3">
                    <a href="{{ route('admin.DisplaySupplier') }}" class="btn btn-secondary">Reset</a>
                </div>

                <!-- Success message -->
                @if (session('success'))
                    <div class="alert alert-success mt-3">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Table to display suppliers -->
                <table class="table table-bordered mt-4">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Supplier Code</th>
                            <th>Supplier Name</th>
                            <th>Company Name</th>
                            <th>Vat No</th>
                            <th>Email ID</th>
                            <th>Phone No</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($suppliers as $supplier)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $supplier->supplier_code }}</td>
                                <td>{{ $supplier->first_name }} {{ $supplier->last_name }}</td>
                                <td>{{ $supplier->company_name }}</td>
                                <td>{{ $supplier->sale_vat_no }}</td>
                                <td>{{ $supplier->email }}</td>
                                <td>{{ $supplier->mobile1 }}</td>
                                <td>{{ $supplier->status == 'Active' ? 'On' : 'Off' }}</td>
                                <td>
                                    <!-- Add actions like Edit or Delete -->
                                    <a href="#" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="#" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
