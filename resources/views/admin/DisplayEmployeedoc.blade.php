@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h4 class="mb-4">Employee Document List</h4>

        <!-- Search Form for Employee Name -->
        <form method="GET" action="{{ route('admin.DisplayEmployeedoc') }}" class="mb-4">
            <div class="row g-2">
                <div class="col-md-6">
                    <input type="text" class="form-control" name="employee_name" placeholder="Search by Employee Name" value="{{ request()->input('employee_name') }}">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-danger me-2" type="submit">Show</button>
                    <a href="{{ route('admin.DisplayEmployeedoc') }}" class="btn btn-danger">Reset</a>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('admin.AddEmployeedoc') }}" class="btn btn-danger">
                        <i class="fa-solid fa-plus"></i>
                    </a>
                </div>
            </div>

        </form>

        <!-- Table for displaying employee documents -->
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Employee Name</th>
                    <th>Passport Expiry Date</th>
                    <th>Emirates Card Expiry Date </th>
                    <th>Labour Card Expiry Date</th>
                    <th>Health Card Expiry Date </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employeeDocuments as $document)
                    <tr>
                        <td>{{ $document->employee_name }}</td>
                        <td>{{ $document->passport_expiry_date }}</td>
                        <td>{{ $document->emirates_card_expiry_date }}</td>
                        <td>{{ $document->labour_card_expiry_date }}</td>
                        <td>{{ $document->health_card_expiry_date }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
