@extends('layouts.app')
@section('content')
    <style>
        .form-label.required:after {
            content: " *";
            color: red;
        }
        .breadcrumb-item + .breadcrumb-item::before {
            content: "/";
        }
    </style>

    <div class="container my-4">

        <form method="POST" + action="{{route('admin.AddService')}}" class="mt-4">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label required">Service Code</label>
                        <input type="text" class="form-control bg-light" name="service_code" value="SER-24269" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Rate</label>
                        <input type="number" name="rate" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Internal Note</label>
                        <input type="text" name="internal_note" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="active" value="active" checked>
                                <label class="form-check-label" for="active">Active</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="inactive" value="inactive">
                                <label class="form-check-label" for="inactive">Inactive</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label required">Service Name</label>
                        <input type="text" name="service_name" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hour</label>
                        <input type="text" name="hour" class="form-control"  value="00:00" placeholder="HH:MM">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">HSN Code</label>
                        <input type="text" name="hsn_code" class="form-control">
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-danger me-2">Save</button>
                <button type="button" class="btn btn-danger">Cancel</button>
            </div>
        </form>
    </div>


@endsection
