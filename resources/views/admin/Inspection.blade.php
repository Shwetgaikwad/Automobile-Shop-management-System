@extends('layouts.app')
@section('content')
    <style>
        .header {
            background-color: #3498db;
            color: white;
            padding: 10px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .add-button {
            background-color: #dc3545;
            border: none;
            padding: 2px 12px;
            font-size: 20px;
        }

        .show-btn {
            background-color: #28a745;
            border: none;
        }

        .reset-btn {
            background-color: #ffa500;
            border: none;
        }

        .page-size {
            width: 70px;
            height: 35px;
        }

        .no-data {
            color: #dc3545;
            padding: 15px;
        }
    </style>
</head>
<body>
    <div class="container-fluid mt-3">


        <!-- Main Content -->
        <div class="card">
            <div class="header">
                <h5 class="m-0">Jobcard List</h5>
                <a href="{{route('admin.AddInspection')}}" class="btn btn-danger add-button">+</a>
            </div>

            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <input type="text" class="form-control" placeholder="Jobcard No">
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control" placeholder="Customer">
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control" placeholder="Vehicle">
                    </div>
                    <div class="col-md-3">
                        <button class="btn show-btn text-white me-2">Show</button>
                        <button class="btn reset-btn text-white">Reset</button>
                    </div>
                </div>

                <div class="row align-items-center">
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <span class="me-2">Page Size:</span>
                            <input type="text" class="form-control page-size" value="10">
                        </div>
                    </div>
                    <div class="col-md-9 text-end">
                        <span>No. of Records: 0 ↓</span>
                    </div>
                </div>

                <div class="no-data mt-3">
                    No Data Exists!!!!
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
