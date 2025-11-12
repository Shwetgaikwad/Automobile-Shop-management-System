@extends('layouts.app')

@section('content')
<style>
    .section-header {
        color: #FF6634;
        font-size: 14px;
        border-bottom: 1px solid #FF6634;
        padding-bottom: 2px;
        margin-bottom: 15px;
        font-weight: normal;
    }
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
    .custom-file-input {
        font-size: 13px;
        color: #666;
    }
    .no-file-text {
        font-size: 13px;
        color: #666;
        margin-left: 5px;
    }
</style>
<div class="container-fluid py-2">

    <!-- Form for storing employee documents -->
    <form action="{{ route('admin.AddEmployeedoc') }}" method="POST" enctype="multipart/form-data" class="bg-white p-3 border rounded">
        @csrf

        <!-- Employee Selection -->
        <div class="mb-4">
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label required" for="employee_name">Employee</label>
                    <select class="form-select" name="employee_name" id="employee_name">
                        <option value="select">Select</option>
                        @foreach ($empnames as $empname)
                            <option value="{{ $empname }}">{{ $empname }}</option>
                        @endforeach
                    </select>
                    @error('employee_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Passport Information -->
        <div class="mb-4">
            <h6 class="section-header">Passport Information</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="passport_no">Passport No</label>
                        <input type="text" class="form-control" name="passport_no" id="passport_no" value="{{ old('passport_no') }}">
                        @error('passport_no')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="place_of_issue">Place Of Issue</label>
                        <input type="text" class="form-control" name="place_of_issue" id="place_of_issue" value="{{ old('place_of_issue') }}">
                        @error('place_of_issue')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="passport_expiry_date">Date Of Expiry</label>
                        <input type="date" class="form-control" name="passport_expiry_date" id="passport_expiry_date" value="{{ old('passport_expiry_date') }}">
                        @error('passport_expiry_date')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="nationality">Nationality</label>
                        <input type="text" class="form-control" name="nationality" id="nationality" value="{{ old('nationality') }}">
                        @error('nationality')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="passport_issue_date">Date Of Issue</label>
                        <input type="date" class="form-control" name="passport_issue_date" id="passport_issue_date" value="{{ old('passport_issue_date') }}">
                        @error('passport_issue_date')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="passport_file">Upload Passport File</label>
                        <input type="file" class="form-control custom-file-input" name="passport_file" id="passport_file">
                        @error('passport_file')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Emirates Card Details -->
        <div class="mb-4">
            <h6 class="section-header">Emirates Card Details</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="emirates_card_id">ID Number</label>
                        <input type="text" class="form-control" name="emirates_card_id" id="emirates_card_id" value="{{ old('emirates_card_id') }}">
                        @error('emirates_card_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="emirates_card_no">Card No</label>
                        <input type="text" class="form-control" name="emirates_card_no" id="emirates_card_no" value="{{ old('emirates_card_no') }}">
                        @error('emirates_card_no')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="emirates_card_expiry_date">ID Expiry Date</label>
                        <input type="date" class="form-control" name="emirates_card_expiry_date" id="emirates_card_expiry_date" value="{{ old('emirates_card_expiry_date') }}">
                        @error('emirates_card_expiry_date')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="emirates_card_file">Upload Emirates Card File</label>
                        <input type="file" class="form-control custom-file-input" name="emirates_card_file" id="emirates_card_file">
                        @error('emirates_card_file')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Labour Card Details -->
        <div class="mb-4">
            <h6 class="section-header">Labour Card Details</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="labour_card_expiry_date">ID Expiry Date</label>
                        <input type="date" class="form-control" name="labour_card_expiry_date" id="labour_card_expiry_date" value="{{ old('labour_card_expiry_date') }}">
                        @error('labour_card_expiry_date')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="labour_card_no">Card No</label>
                        <input type="text" class="form-control" name="labour_card_no" id="labour_card_no" value="{{ old('labour_card_no') }}">
                        @error('labour_card_no')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="labour_card_file">Upload Labour Card File</label>
                        <input type="file" class="form-control custom-file-input" name="labour_card_file" id="labour_card_file">
                        @error('labour_card_file')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Health Card Details -->
        <div class="mb-4">
            <h6 class="section-header">Health Card Details</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="health_card_expiry_date">ID Expiry Date</label>
                        <input type="date" class="form-control" name="health_card_expiry_date" id="health_card_expiry_date" value="{{ old('health_card_expiry_date') }}">
                        @error('health_card_expiry_date')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="health_card_no">Card No</label>
                        <input type="text" class="form-control" name="health_card_no" id="health_card_no" value="{{ old('health_card_no') }}">
                        @error('health_card_no')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="health_card_file">Upload Health Card File</label>
                        <input type="file" class="form-control custom-file-input" name="health_card_file" id="health_card_file">
                        @error('health_card_file')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Buttons -->
        <div class="text-end mt-3">
            <button type="submit" class="btn btn-danger">Save</button>
            <button type="button" class="btn btn-secondary">Cancel</button>
        </div>
    </form>
</div>
@endsection
