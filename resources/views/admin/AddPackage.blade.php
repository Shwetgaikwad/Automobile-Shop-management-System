@extends('layouts.app')
@section('content')
    <style>
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: orange;
            border-bottom: 2px solid orange;
            display: inline-block;
            padding-bottom: 5px;
        }
        .tab-header {
            background: gray;
            padding: 10px;
            display: flex;
        }
        .tab-header button {
            background: #666;
            border: none;
            color: white;
            padding: 10px 20px;
            margin-right: 5px;
            cursor: pointer;
        }
        .tab-header button.active {
            background: white;
            color: black;
        }
        .form-control, .form-select {
            max-width: 300px;
        }
        .btn-danger {
            background: red;
            border: none;
        }
    </style>

<div class="container mt-4">
    <h2>Add Package</h2>

    <div class="row">
        <div class="col-md-6">
            <div class="section-title">Package Information</div>
            <div class="mb-3">
                <label class="form-label">Package Name: <span class="text-danger">*</span></label>
                <input type="text" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Description:</label>
                <input type="text" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Status:</label>
                <div>
                    <input type="radio" id="active" name="status" checked> <label for="active">Active</label>
                    <input type="radio" id="inactive" name="status"> <label for="inactive">Inactive</label>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="section-title">Package Details</div>
            <p class="border p-2">No Data Exists!!!!</p>
        </div>
    </div>

    <div class="tab-header mt-3">
        <button class="active" id="btnService">Services</button>
        <button id="btnItem">Item</button>
    </div>

    <!-- Service Form -->
    <div class="border p-3 mt-3" id="serviceForm">
        <div class="mb-3">
            <label class="form-label">Service Name: <span class="text-danger">*</span></label>
            <select class="form-select">
                <option>Select</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Rate: <span class="text-danger">*</span></label>
            <input type="text" class="form-control">
        </div>
        <button class="btn btn-danger">Add</button>
    </div>

    <!-- Item Form -->
    <div class="border p-3 mt-3 d-none" id="itemForm">
        <div class="mb-3">
            <label class="form-label">Category Name:</label>
            <select class="form-select">
                <option>Select</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Sub Category Name:</label>
            <select class="form-select">
                <option>Select</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Item:</label>
            <input type="text" class="form-control" placeholder="Search By Item">
        </div>
        <div class="mb-3">
            <label class="form-label">Quantity:</label>
            <input type="number" class="form-control">
        </div>
        <button class="btn btn-danger">Add</button>
    </div>

    <div class="mt-3">
        <button class="btn btn-danger">Save</button>
        <button class="btn btn-danger">Cancel</button>
    </div>
</div>

<script>
    $(document).ready(function(){
        $("#btnService").click(function(){
            $("#serviceForm").removeClass("d-none");
            $("#itemForm").addClass("d-none");
            $("#btnService").addClass("active");
            $("#btnItem").removeClass("active");
        });

        $("#btnItem").click(function(){
            $("#itemForm").removeClass("d-none");
            $("#serviceForm").addClass("d-none");
            $("#btnItem").addClass("active");
            $("#btnService").removeClass("active");
        });
    });
</script>
@endsection
        