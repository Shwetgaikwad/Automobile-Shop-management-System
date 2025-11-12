@extends('layouts.app')
@section('content')
<div class="container-fluid p-3">
    <!-- Header -->
    <h4 class="mb-4">Add Category</h4>

    <!-- Form -->
    <div class="bg-light p-4 rounded">
        <form action="{{ route('admin.AddCategory') }}" method="POST">
            @csrf
            <!-- Category Name -->
            <div class="col-sm-4">
                <label for="categoryName" class="col-sm-4 col-form-label">
                    Category Name: <span class="text-danger">*</span>
                </label>
                <div class="col-sm-10">
                    <input type="text" class="form-control @error('category_name') is-invalid @enderror" id="categoryName" name="category_name" value="{{ old('category_name') }}" required>
                    @error('category_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div class="col-sm-4">
                <label for="description" class="col-sm-2 col-form-label">
                    Description:
                </label>
                <div class="col-sm-10">
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Status -->
            <div class="col-sm-4">
                <label class="col-sm-2 col-form-label">Status:</label>
                <div class="col-sm-10">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="status" id="active" value="active" {{ old('status', 'active') == 'active' ? 'checked' : '' }}>
                        <label class="form-check-label" for="active">
                            Active
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="status" id="inactive" value="inactive" {{ old('status') == 'inactive' ? 'checked' : '' }}>
                        <label class="form-check-label" for="inactive">
                            Inactive
                        </label>
                    </div>
                </div>
            </div>

            <!-- Submit and Cancel Buttons -->
            <div class="mt-4">
                <button type="submit" class="btn btn-danger me-2">Save</button>
                <button type="button" class="btn btn-danger">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection
