<div class="container-fluid py-3">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li class="breadcrumb-item">Inventory</li>
            <li class="breadcrumb-item active">Opening Stock List</li>
        </ol>
    </nav>

    <h4 class="mb-4">Opening Stock List</h4>

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Select Item Name</label>
                    <select class="form-select">
                        <option>Select</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Item Type</label>
                    <select class="form-select">
                        <option>Inventory</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sub Category</label>
                    <input type="text" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Location</label>
                    <select class="form-select">
                        <option>Select</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="button" class="btn btn-danger">Show</button>
                    <button type="reset" class="btn btn-outline-danger">Reset</button>
                    <button type="button" class="btn btn-danger float-end">+</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Table -->
    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col">
                    <span>No. of Record's : 4</span>
                </div>
                <div class="col text-end">
                    <label>Page Size: </label>
                    <input type="number" class="form-control d-inline-block" style="width: 70px;" value="10">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Sr. No.</th>
                            <th>HSN No</th>
                            <th>Item Name</th>
                            <th>Quantity</th>
                            <th>Location</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td></td>
                            <td>Oil Filter</td>
                            <td>200.00</td>
                            <td>L1</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td></td>
                            <td>connecting bush</td>
                            <td>4.00</td>
                            <td>L10</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td></td>
                            <td>liner shoe</td>
                            <td>10.00</td>
                            <td>L10</td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td></td>
                            <td>bearing disten</td>
                            <td>10.00</td>
                            <td>L18</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
