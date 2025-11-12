@extends('layouts.app')

@section('content')
    <style>
        .required:after {
            content: "*";
            color: #dc3545;
        }

        .form-label .text-danger {
            display: inline;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "/";
        }
    </style>

    <div class="container-fluid mt-3">
        <!-- Header with navigation -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Add Item</h2>
        </div>

        <!-- Gray divider -->
        <hr class="bg-light">

        <!-- Form -->
        <form action="{{ route('admin.AddItem') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row mt-4 g-4">
                <!-- Left column -->
                <div class="col-md-6">
                    <div class="mb-3 row">
                        <label for="itemCode" class="col-sm-4 col-form-label required">Item Code :</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control @error('item_code') is-invalid @enderror" id="itemCode" name="item_code" value="{{ old('item_code', 'ITM-79205') }}">
                            @error('item_code')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="categoryName" class="col-sm-4 col-form-label required">Category Name :</label>
                        <div class="col-sm-8">
                            <select class="form-select @error('category_name') is-invalid @enderror" id="categoryName" name="category_name" required>
                                @foreach(get_category_names() as $category_name)
                                    <option value="{{ $category_name }}" {{ old('category_name') == $category_name ? 'selected' : '' }}>{{ $category_name }}</option>
                                @endforeach
                            </select>
                            @error('category_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="subCategoryName"  class="col-sm-4 col-form-label required">Sub Category Name :</label>
                        <div class="col-sm-8">
                            <select class="form-select @error('subcategory_name') is-invalid @enderror" id="subCategoryName" name="subcategory_name">
                                @foreach(get_subcategory_names() as $subcategory_name)
                                    <option value="{{ $subcategory_name }}" {{ old('subcategory_name') == $subcategory_name ? 'selected' : '' }}>{{ $subcategory_name }}</option>
                                @endforeach
                            </select>
                            @error('subcategory_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="costRate" class="col-sm-4 col-form-label required">Cost Rate :</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control @error('cost_rate') is-invalid @enderror" name="cost_rate" id="costRate" value="{{ old('cost_rate') }}">
                            @error('cost_rate')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="sellRate" class="col-sm-4 col-form-label required">Sell Rate :</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control @error('sell_rate') is-invalid @enderror" name="sell_rate" id="sellRate" value="{{ old('sell_rate') }}">
                            @error('sell_rate')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Right column -->
                <div class="col-md-6">
                    <div class="mb-3 row">
                        <label for="itemName" class="col-sm-4 col-form-label required">Item Name :</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control @error('item_name') is-invalid @enderror" name="item_name" id="itemName" value="{{ old('item_name') }}">
                            @error('item_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="reorderLevel" class="col-sm-4 col-form-label">Reorder Level :</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control @error('reorder_level') is-invalid @enderror" name="reorder_level" id="reorderLevel" value="{{ old('reorder_level') }}">
                            @error('reorder_level')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="unitOfMeasurement" class="col-sm-4 col-form-label required">Unit Of Measurement :</label>
                        <div class="col-sm-8">
                            <select class="form-select @error('unit_of_measurement') is-invalid @enderror" name="unit_of_measurement" id="unitOfMeasurement">
                                @foreach(get_unit_of_measurement() as $unit_type)
                                    <option value="{{ $unit_type }}" {{ old('unit_of_measurement') == $unit_type ? 'selected' : '' }}>{{ $unit_type }}</option>
                                @endforeach
                            </select>
                            @error('unit_of_measurement')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">Status :</label>
                        <div class="col-sm-8 d-flex align-items-center">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input @error('status') is-invalid @enderror" type="radio" name="status" id="active" value="active" {{ old('status', 'active') == 'active' ? 'checked' : '' }}>
                                <label class="form-check-label" for="active">Active</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input @error('status') is-invalid @enderror" type="radio" name="status" id="inactive" value="inactive" {{ old('status') == 'inactive' ? 'checked' : '' }}>
                                <label class="form-check-label" for="inactive">Inactive</label>
                            </div>
                            @error('status')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-danger me-2">Save</button>
                {{-- <a href="{{ route('admin.items.index') }}" class="btn btn-danger">Cancel</a> --}}
            </div>
        </form>
    </div>
@endsection
