@extends('layouts.app')
@section('content')
    <style>
        .section-header {
            background-color: #3498db;
            color: white;
            padding: 8px 15px;
            margin-bottom: 15px;
        }

        .required::after {
            content: " *";
            color: red;
        }

        .plus-btn {
            color: #3498db;
            font-size: 20px;
            text-decoration: none;
        }

        .form-label {
            color: #666;
            margin-bottom: 5px;
        }

        .table-header {
            background-color: #f8f9fa;
        }

        .gauge-container {
            display: inline-block;
            width: 100px;
            height: 20px;
            background: #eee;
            border: 1px solid #ccc;
        }

        .gauge-segment {
            width: 33.33%;
            height: 100%;
            float: left;
        }

        .gauge-segment.active {
            background-color: blue;
        }

        .btn-save {
            background-color: #dc3545;
            color: white;
        }

        .btn-cancel {
            background-color: #6c757d;
            color: white;
        }
    </style>

    <div class="container-fluid mt-3">
        <!-- Jobcard Details -->
        <div class="section-header">Jobcard Details</div>
        <div class="row mb-4 g-3">
            <div class="col-md-3">
                <label class="form-label required">JobCard No.</label>
                <input type="text" class="form-control" value="INSP/2017/1" readonly>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jobcard Date</label>
                <input type="text" class="form-control" value="2/2/2025">
            </div>
            <div class="col-md-3">
                <label class="form-label">Time</label>
                <input type="text" class="form-control" value="22:57">
            </div>
            <div class="col-md-3">
                <label class="form-label required">JobCard History</label>
                <input type="text" class="form-control">
            </div>
        </div>

        <div class="row">
            <!-- Customer Information -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="section-header">Customer Information</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label required">Customer Name</label>
                            <div class="input-group">
                                <input type="text" class="form-control">
                                <span class="input-group-text">+</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Mobile No</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email ID</label>
                            <input type="email" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vehicle Information -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="section-header">Vehicle Information</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label required">Vehicle Number</label>
                            <div class="input-group">
                                <input type="text" class="form-control">
                                <span class="input-group-text">+</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Make</label>
                            <select class="form-select">
                                <option>Select</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Model</label>
                            <select class="form-select">
                                <option>Select</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Killometer</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attachments & Inventory -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6>Attachments</h6>
                    <a href="#" class="plus-btn">+ <span class="badge bg-warning">0</span></a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6>Inventory</h6>
                    <a href="#" class="plus-btn">+ <span class="badge bg-warning">0</span></a>
                </div>
            </div>
        </div>

        <!-- Complaints & Problem History -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="section-header">Complaints</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Complaints</label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Please enter complaint">
                                <span class="input-group-text">+</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="section-header">Problem History</div>
                    <div class="card-body">
                        <table class="table">
                            <thead class="table-header">
                                <tr>
                                    <th>Sr No</th>
                                    <th>Problem</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Extras -->
        <div class="card mb-4">
            <div class="section-header">Extras</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 mb-3">
                        <label class="form-label">Remark</label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label required">Inspected By</label>
                        <select class="form-select">
                            <option>Select</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Fuel Guage</label>
                        <div class="gauge-container">
                            <div class="gauge-segment active"></div>
                            <div class="gauge-segment active"></div>
                            <div class="gauge-segment"></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Pay Mode</label>
                        <select class="form-select">
                            <option>Cash</option>
                        </select>
                    </div>
                </div>
                <div class="text-end mt-3">
                    <button class="btn btn-save">Save</button>
                    <button class="btn btn-cancel">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
