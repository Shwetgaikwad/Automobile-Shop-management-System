@extends('layouts.app')
@section('content')
    <style>
        .breadcrumb-item + .breadcrumb-item::before {
            content: "/";
        }

        .advance-receive-header {
            background-color: #3498db;
            color: white;
            padding: 10px 15px;
            margin-bottom: 20px;
        }

        .form-control {
            border-color: #e67e22;
        }
    </style>

    <div class="container-fluid mt-3">

        <!-- Main Content -->
        <div class="card">
            <div class="advance-receive-header">
                <h5 class="m-0">Advance Receive</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="vehicleReg" class="form-label">Vehicle Reg. Number:</label>
                            <input type="text" class="form-control" id="vehicleReg" style="max-width: 300px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
