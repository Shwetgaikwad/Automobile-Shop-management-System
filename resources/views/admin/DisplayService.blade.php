@extends('layouts.app')
@section('content')
<div class="container-fluid mt-3">
    <!-- Header with navigation -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Service List</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- Search and filter -->
            <form method="GET" action="{{ route('admin.DisplayService') }}">
                <div class="row mb-3 g-3">
                    <div class="col-md-4">
                        <label for="serviceName" class="form-label">Service Name</label>
                        <input type="text" class="form-control" id="serviceName" name="service_name" value="{{ request('service_name') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="All" {{ request('status') == 'All' ? 'selected' : '' }}>All</option>
                            <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-danger me-2">Show</button>
                        <a href="{{ route('admin.DisplayService') }}" class="btn btn-outline-danger">Reset</a>
                    </div>
                    <div class="col-md-12 text-end">
                        <a href="{{ route('admin.AddService') }}" class="btn btn-danger">
                            <i class="fa-solid fa-plus"></i>
                        </a>
                    </div>
                </div>
            </form>

            <!-- Table with results -->
            <div class="table-responsive">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <span class="text-muted">Page Size: </span>
                        <span>10</span>
                    </div>
                    <div>
                        <span class="text-muted">No. of Record's: </span>
                        <span>{{ $services->total() }}</span>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Services</th>
                            <th>HSN Code</th>
                            <th>Rate</th>
                            <th>Hour</th>
                            <th>Status</th>
                            <th>Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($services as $index => $service)
                        <tr>
                            <td>{{ $services->firstItem() + $index }}</td>
                            <td>{{ $service->service_name }}</td>
                            <td>{{ $service->hsn_code }}</td>
                            <td>{{ $service->rate }}</td>
                            <td>{{ $service->hour }}</td>
                            <td>{{ ucfirst($service->status) }}</td>
                            <td>
                                <!-- Edit Button -->
                                {{-- <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a> --}}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination links -->
                <div class="d-flex justify-content-center">
                    {{ $services->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Add button (floating) -->
    <div class="position-fixed bottom-0 end-0 m-4">
        {{-- <a href="{{ route('admin.services.create') }}" class="btn btn-danger rounded-circle" style="width: 45px; height: 45px;">
            <i class="bi bi-plus-lg"></i>
        </a> --}}
    </div>
</div>

@endsection
