@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Unit List</h4>
    <form method="GET" action="{{ route('admin.DisplayUnitofMeasurement') }}">
        <div class="row mb-3 align-items-end">
            <div class="col-md-3">
                <label for="unit_type" class="form-label">Unit</label>
                <input type="text" class="form-control" id="unit_type" name="unit_type" value="{{ request('unit_type') }}">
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
                <a href="{{ route('admin.DisplayUnitofMeasurement') }}" class="btn btn-danger">Reset</a>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('admin.UnitofMeasurement') }}" class="btn btn-danger">
                    <i class="fa-solid fa-plus"></i>
                </a>
            </div>
        </div>
    </form>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table for displaying unit data -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Unit Type</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($units as $unit)
                <tr>
                    <td>{{ $unit->id }}</td>
                    <td>{{ $unit->unit_type }}</td>
                    <td>{{ ucfirst($unit->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
