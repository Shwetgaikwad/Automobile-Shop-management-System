@extends('layouts.app')

@section('content')
    <div class="container-fluid p-3">
        <h4 class="mb-4">Subcategories</h4>

        <!-- Success message -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Filter Section -->
        <form method="GET" action="{{ route('admin.DisplaySubcategory') }}" class="row mb-4">
            <div class="col-md-4 mb-2">
                <label for="subCategory" class="form-label">Sub Category</label>
                <input type="text" class="form-control" id="subCategory" name="subCategory" value="{{ request('subCategory') }}">
            </div>
            <div class="col-md-4 mb-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="All" {{ request('status') == 'All' ? 'selected' : '' }}>All</option>
                    <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-4 mb-2 d-flex align-items-end">
                <button type="submit" class="btn btn-danger me-2">Show</button>
                <a href="{{ route('admin.DisplaySubcategory') }}" class="btn btn-danger">Reset</a>
            </div>
        </form>

        <div class="row mb-3">
            <div class="col text-end">
                <a href="{{ route('admin.AddSubcategory') }}" class="btn btn-danger"><i class="fas fa-plus"></i></a>
            </div>
        </div>

        <!-- Table to display subcategories -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Subcategory Name</th>
                    <th>Category Name</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($subcategories as $subcategory)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $subcategory->subcategory_name }}</td>
                        <td>{{ $subcategory->category_name }}</td> <!-- Displaying category name -->
                        <td>{{ ucfirst($subcategory->status) }}</td>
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
@endsection
