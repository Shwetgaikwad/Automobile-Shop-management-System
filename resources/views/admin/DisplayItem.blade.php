@extends('layouts.app')

@section('content')
    <style>
        .table-header {
            background-color: #f8f9fa;
        }
        .filter-section {
            background-color: #f8f9fa;
            padding: 15px 0;
            margin-bottom: 20px;
        }
    </style>

    <div class="container-fluid mt-4">
        <div class="row mb-2">
            <div class="col">
                <h2>Item List</h2>
            </div>
            <div class="col text-end">

            </div>
        </div>

        <hr>

        <!-- Filter Section -->
        <form method="GET" action="{{ route('admin.DisplayItem') }}">
            <div class="filter-section">
                <div class="row mb-3">
                    <div class="col-md-2">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-select" id="category" name="category">
                            <option value="All" {{ request('category') == 'All' ? 'selected' : '' }}>All</option>
                            <option value="Car parts" {{ request('category') == 'Car parts' ? 'selected' : '' }}>Car parts</option>
                            <option value="Electronics" {{ request('category') == 'Electronics' ? 'selected' : '' }}>Electronics</option>
                            <!-- Add other categories here -->
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="subCategory" class="form-label">Sub Category</label>
                        <select class="form-select" id="subCategory" name="subcategory">
                            <option value="All" {{ request('subcategory') == 'All' ? 'selected' : '' }}>All</option>
                            <option value="Parts" {{ request('subcategory') == 'Parts' ? 'selected' : '' }}>Parts</option>
                            <option value="Accessories" {{ request('subcategory') == 'Accessories' ? 'selected' : '' }}>Accessories</option>
                            <!-- Add other subcategories here -->
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="itemName" class="form-label">Item Name</label>
                        <input type="text" class="form-control" id="itemName" name="item_name" value="{{ request('item_name') }}">
                    </div>
                    <div class="col-md-2">
                        <label for="supplier" class="form-label">Supplier</label>
                        <select class="form-select" id="supplier" name="supplier">
                            <option value="All" {{ request('supplier') == 'All' ? 'selected' : '' }}>All</option>
                            <option value="Supplier A" {{ request('supplier') == 'Supplier A' ? 'selected' : '' }}>Supplier A</option>
                            <option value="Supplier B" {{ request('supplier') == 'Supplier B' ? 'selected' : '' }}>Supplier B</option>
                            <!-- Add other suppliers here -->
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="All" {{ request('status') == 'All' ? 'selected' : '' }}>All</option>
                            <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-danger me-2">Show</button>
                        <button type="button" class="btn btn-danger" onclick="window.location.href='{{ route('admin.DisplayItem') }}'">Reset</button>
                    </div> <div class="col-md-12 text-end">
                        <a href="{{ route('admin.AddItem') }}" class="btn btn-danger">
                            <i class="fa-solid fa-plus"></i>
                        </a>
                    </div>
                </div>
            </div>

        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-header">
                    <tr>
                        <th>Sr. No.</th>
                        <th>Item Code</th>
                        <th>Item Name</th>
                        <th>Category Name</th>
                        <th>Sub Category Name</th>
                        <th>Reorder Level</th>
                        <th>Sell Rate</th>
                        <th>Unit Type</th>
                        <th>Status</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->item_code }}</td>
                            <td>{{ $item->item_name }}</td>
                            <td>{{ $item->category_name }}</td>
                            <td>{{ $item->subcategory_name }}</td>
                            <td>{{ $item->reorder_level }}</td>
                            <td>{{ $item->sell_rate }}</td>
                            <td>{{ $item->unit_of_measurement }}</td>
                            <td>{{ ucfirst($item->status) }}</td>
                            <td>
                                {{-- <a href="{{ route('items.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a> --}}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
