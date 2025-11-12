@extends('layouts.app')
@section('content')
<div class="container-fluid p-3">
    <h4 class="mb-4">Add Subcategory</h4>

    <div class="bg-light p-4 rounded">
        <form action="{{ route('admin.store.subcategory') }}" method="POST">
            @csrf
            <div class="col-sm-10">
                <label for="categoryName" class="col-sm-6 col-form-label">Category Name: <span class="text-danger">*</span></label>
                <div class="col-sm-4">
                    <select class="form-select" id="categoryName" name="category_name" required>
                        @foreach(get_category_names() as $category_name)
                            <option value="{{ $category_name }}">{{ $category_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>


            <div class="col-sm-4">
                <label for="subcategoryName" class="col-sm-6 col-form-label">
                    Subcategory Name:<span class="text-danger">*</span>
                </label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="subcategoryName" name="subcategory_name" required>
                </div>
            </div>

            <div class="col-sm-4">
                <label class="col-sm-2 col-form-label">Status:</label>
                <div class="col-sm-10">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="status" id="active" value="active" checked>
                        <label class="form-check-label" for="active">
                            Active
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="status" id="inactive" value="inactive">
                        <label class="form-check-label" for="inactive">
                            Inactive
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-danger me-2">Save</button>
                <button type="button" class="btn btn-danger">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection
