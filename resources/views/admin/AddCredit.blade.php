@extends('layouts.app')
@section('content')
<style>
    .form-label {
        font-size: 13px;
        margin-bottom: 2px;
        color: #444;
    }
    .form-control, .form-select {
        height: 30px;
        padding: 2px 8px;
        font-size: 13px;
    }
    .breadcrumb {
        font-size: 13px;
        margin-bottom: 15px;
    }
    .breadcrumb-item a {
        color: #FF6634;
        text-decoration: none;
    }
    .btn {
        padding: 4px 15px;
        font-size: 13px;
    }
    .btn-danger {
        background-color: #DC143C;
    }
    .required::after {
        content: " *";
        color: red;
    }
    h5.page-title {
        color: #444;
        font-size: 15px;
        margin-bottom: 20px;
    }
    .form-check-input {
        margin-top: 3px;
    }
    .form-check-label {
        font-size: 13px;
        color: #444;
    }
</style>
<div class="container-fluid py-2">
    <form class="bg-white p-3 border rounded" method="POST" action="{{ route('admin.AddCredit') }}">
        @csrf
        <h5 class="page-title">Credit Period Information</h5>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label required">Credit Period</label>
                <input type="text" class="form-control" name="credit" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">&nbsp;</label>
                <select name="period" class="form-select" required>
                    <option value="Day">Day</option>
                    <option value="Month">Month</option>
                    <option value="Year">Year</option>
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Status</label>
            <div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="status" value="active" checked>
                    <label class="form-check-label" for="active">Active</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="status" value="inactive">
                    <label class="form-check-label" for="inactive">Inactive</label>
                </div>
            </div>
        </div>

        <div>
            <button type="submit" class="btn btn-danger">Save</button>
            <button type="button" class="btn btn-secondary">Cancel</button>
        </div>
    </form>
</div>
@endsection
