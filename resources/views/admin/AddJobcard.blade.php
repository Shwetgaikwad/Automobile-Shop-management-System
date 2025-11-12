@extends('layouts.app')
@section('content')
<style>
    .required:after {
        content: " *";
        color: red;
    }
    .form-label {
        margin-bottom: 0.2rem;
        font-size: 0.9rem;
    }
    .nav-tabs .nav-link {
        color: #666;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        margin-right: 2px;
    }
    .nav-tabs .nav-link.active {
        background-color: white;
        border-bottom-color: white;
    }
</style>
</head>
<body class="bg-light">
<div class="container-fluid py-3">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Jobcard</h5>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="#">Workshop Management</a></li>
                <li class="breadcrumb-item active">Jobcard</li>
            </ol>
        </nav>
    </div>

    <!-- Main Form -->
    <div class="card">
        <div class="card-body">
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <h6 class="card-title">Jobcard</h6>
                    <div class="mb-3">
                        <label class="form-label required">Customer Name</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Vehicle Number</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Make</label>
                        <select class="form-select">
                            <option>Select</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Mobile No</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kilometer</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Insurance Available</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="insurance" id="yes">
                                <label class="form-check-label" for="yes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="insurance" id="no">
                                <label class="form-check-label" for="no">No</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <h6 class="card-title">Contact Information</h6>
                    <div class="mb-3">
                        <label class="form-label">Jobcard No</label>
                        <input type="text" class="form-control" value="JC11438" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Next Kilometer</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Model</label>
                        <select class="form-select">
                            <option>Select</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jobcard Date</label>
                        <input type="text" class="form-control" value="02/22/2025" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Delivery Pro Date</label>
                        <input type="text" class="form-control" value="02/22/2025">
                    </div>
                    <div class="mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="wheelCaps">
                                    <label class="form-check-label" for="wheelCaps">Wheel Caps</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="floorMats">
                                    <label class="form-check-label" for="floorMats">Floor Mats</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="valveCaps">
                                    <label class="form-check-label" for="valveCaps">Valve Caps</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="toolKit">
                                    <label class="form-check-label" for="toolKit">Tool Kit</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="cigLighter">
                                    <label class="form-check-label" for="cigLighter">Cig Lighter</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="spareWheel">
                                    <label class="form-check-label" for="spareWheel">Spare Wheel</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attachments -->
            <div class="mb-3">
                <label class="form-label">Attachments</label>
                <div class="input-group">
                    <input type="file" class="form-control">
                    <button class="btn btn-danger">Attach</button>
                </div>
            </div>

            <!-- Tabs Section -->
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#services">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#package">Package</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#item">Item</a>
                </li>
            </ul>

            <div class="tab-content pt-3">
                <!-- Services Tab -->
                <div class="tab-pane fade show active" id="services">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Services Name</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Hour</label>
                            <input type="text" class="form-control" placeholder="HH:MM">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label required">Rate</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-danger">Add</button>
                        <button class="btn btn-secondary">Cancel</button>
                    </div>
                </div>

                <!-- Package Tab -->
                <div class="tab-pane fade" id="package">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label required">Package Name</label>
                            <select class="form-select">
                                <option>Select</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Description</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Hour</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label required">Rate</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-danger">Add</button>
                        <button class="btn btn-secondary">Cancel</button>
                    </div>
                </div>

                <!-- Item Tab -->
                <div class="tab-pane fade" id="item">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label required">Item</label>
                            <input type="text" class="form-control" placeholder="Search By Item">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label required">Sell Rate</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label required">Quantity</label>
                            <input type="text" class="form-control" value="1">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label required">Unit Of measurement</label>
                            <select class="form-select">
                                <option>Select</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label required">Total</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-danger">Add</button>
                        <button class="btn btn-secondary">Cancel</button>
                    </div>
                </div>
            </div>

            <!-- Terms and Notes -->
            <div class="mb-3">
                <label class="form-label">Terms and Conditions</label>
                <textarea class="form-control" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Internal Notes</label>
                <textarea class="form-control" rows="3"></textarea>
            </div>

            <!-- Form Buttons -->
            <div class="d-flex gap-2">
                <button class="btn btn-danger">Save</button>
                <button class="btn btn-danger">Invoice</button>
                <button class="btn btn-danger">Cancel</button>
            </div>
        </div>
    </div>
</div>

  @endsection
