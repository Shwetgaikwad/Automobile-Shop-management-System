@extends('layouts.app')
@section('content')

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Add Opening Stock</h4>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.openstock') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Select Branch<span class="text-danger">*</span></label>
                            <select name="branch" class="form-select">
                                <option>WAYKAR AUTOMOBILE</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category Name<span class="text-danger">*</span></label>
                            <select name="category_name" class="form-select">
                                <option>Select</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Item<span class="text-danger">*</span></label>
                            <input type="text" name="item" class="form-control" placeholder="Search By Item">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Quantity<span class="text-danger">*</span></label>
                            <input type="number" name="quantity" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Current Stock</label>
                            <input type="number" name="current_stock" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Date<span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control" value="{{ old('date') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sub Category Name<span class="text-danger">*</span></label>
                            <select name="sub_category_name" class="form-select">
                                <option>Select</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Item Type<span class="text-danger">*</span></label>
                            <select name="item_type" class="form-select">
                                <option>Inventory</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Location<span class="text-danger">*</span></label>
                            <input type="text" name="location" class="form-control">
                        </div>
                    </div>
                </div>
                <div>
                    <button type="submit" class="btn btn-danger me-2">Save</button>
                    <button type="button" class="btn btn-secondary">Cancel</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
