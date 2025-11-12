@extends('layouts.app')
@section('content')
<div class="container-fluid py-4">
    <form id="vehicleForm" method="POST" action="{{ route('admin.AddMasterCustomer') }}">
        @csrf
        <!-- Customer Details Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Customer Details</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label required">Name</label>
                        <input type="text" class="form-control" name="name" id="customerName" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Mobile</label>
                         <input type="tel" class="form-control" name="customermobile" id="customerMobile" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" rows="3"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vehicle Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Vehicle</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label required">Vehicle No.</label>
                        <input type="text" name="vehicleno" class="form-control" id="vehicleNo" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Model</label>
                        <input type="text" name="vehiclemodel" class="form-control" id="vehicleModel" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Make</label>
                        <input type="text" name="vehiclemake" class="form-control" id="vehicleMake" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Vehicle Chassis No.</label>
                        <input type="text" name="vehiclechassis" class="form-control" id="vehicleChassis" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Service Due Date</label>
                        <input type="date" name="serviceduedate" class="form-control" id="serviceDueDate">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Engine No.</label>
                        <input type="text" name="engineno" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Reg. Date</label>
                        <input type="date" name="regdate" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label required">Add Vehicle Detail</label>
                        <button type="button" class="btn " id="addVehicleBtn">
                            <img src="{{ asset('asset/image/image.png') }}" alt="Add Vehicle" class="btn-img">
                        </button>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                </div>
            </div>
        </div>

        <!-- Vehicle Details Table -->
        <div class="card mb-4" id="vehicleTableCard" style="display: none;">
            <div class="card-header">
                <h5 class="mb-0">Vehicle Details</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered" id="vehicleTable">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Make</th>
                            <th>Model</th>
                            <th>Chassis No.</th>
                            <th>Vehicle No.</th>
                            <th>Service Due Date</th>
                            <th>Barcode</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Rows will be added dynamically here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-danger">Save</button>
            <button type="button" class="btn btn-secondary">Cancel</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>
<script>
  document.getElementById('addVehicleBtn').addEventListener('click', function() {
    // Get values from input fields
    const vehicleNo = document.getElementById('vehicleNo').value;
    const vehicleModel = document.getElementById('vehicleModel').value;
    const vehicleMake = document.getElementById('vehicleMake').value;
    const vehicleChassis = document.getElementById('vehicleChassis').value;
    const serviceDueDate = document.getElementById('serviceDueDate').value;

    // Check if all required fields are filled
    if (!vehicleNo || !vehicleModel || !vehicleMake || !vehicleChassis) {
        alert("Please fill all the required fields.");
        return;
    }

    // Create a new row in the table
    const tableBody = document.querySelector('#vehicleTable tbody');
    const newRow = tableBody.insertRow();

    // Insert vehicle data into the row
    newRow.innerHTML = `
        <td>${tableBody.rows.length}</td>
        <td>${vehicleMake}</td>
        <td>${vehicleModel}</td>
        <td>${vehicleChassis}</td>
        <td>${vehicleNo}</td>
        <td>${serviceDueDate}</td>
        <td><canvas id="barcode_${tableBody.rows.length}" class="barcode"></canvas></td>
        <td><button class="btn btn-danger" onclick="this.closest('tr').remove()">Remove</button></td>
    `;

    // Generate the barcode after the row is added to the table
    const barcodeId = `barcode_${tableBody.rows.length}`;
    JsBarcode(`#${barcodeId}`, vehicleNo, {
        format: "CODE128", // You can change this to a different barcode format if needed
        displayValue: false, // Set this to true if you want to show the vehicle number below the barcode
        width: 2,
        height: 40
    });

    // Show the vehicle details table if hidden
    document.getElementById('vehicleTableCard').style.display = 'block';

    // (Do not clear input fields now)
});

</script>
@endsection
