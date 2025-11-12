@extends('layouts.app')
@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center mb-4">
                <h2>Customer Type</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="#"><i class="bi bi-speedometer2"></i>
                                Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="#">General Master</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Customer Type</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.Addcustomertype') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="customerType" class="form-label">Customer Type <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="customerType" id="customerType" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status :</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="active" value="active"
                                    checked>
                                <label class="form-check-label" for="active">Active</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="inactive"
                                    value="inactive">
                                <label class="form-check-label" for="inactive">Inactive</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-danger me-2">Save</button>
                        <button type="button" class="btn btn-outline-danger">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
