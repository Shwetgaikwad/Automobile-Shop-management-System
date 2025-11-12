@extends('layouts.app')
@section('content')
<style>
    <style>
        .required:after {
            content: " *";
            color: red;
        }
        .section-header {
            border-bottom: 2px solid #ff6b6b;
            color: #333;
            padding-bottom: 5px;
            margin-bottom: 20px;
        }
    </style>

    <div class="container-fluid mt-3">

        <form class="needs-validation" action="{{ route('admin.AddSupplier') }}" method="POST" novalidate>
            @csrf
            <!-- Contact Information Section -->
            <h5 class="section-header">Contact Information</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">Supplier Code</label>
                            <input type="text" name="supplier_code" class="form-control" value="SUP-1004" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Company Name</label>
                            <input type="text" name="company_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <div  class="input-group">
                                <select name="first_name" class="form-select" style="max-width: 100px;">
                                    <option>Mr.</option>
                                    <option>Mrs.</option>
                                    <option>Ms.</option>
                                </select>
                                <input type="text" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label required">Display As</label>
                            <input type="text" name="display_as" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Address 1</label>
                            <input type="text" name="address1" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Country</label>
                            <select name="country" class="form-select" required>
                                <option>India</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">State</label>
                            <select name="state" class="form-select" required>
                                <option>Maharashtra</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Town/City</label>
                            <select name="town_city" class="form-select" required>
                                <option>Pune</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Postal Code</label>
                            <input name="postal_code" type="text" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sale Vat No</label>
                    <input type="text" name="sale_vat_no" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Credit Limit</label>
                    <input type="text" name="credit_limit" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Credit Period</label>
                    <select name="credit_period" class="form-select">
                        <option>Select</option>
                    </select>
                </div>
            </div>

            <!-- Communications Information Section -->
            <h5 class="section-header">Communications Information</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label required">Mobile 1</label>
                            <input type="tel" name="mobile1" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Fax No</label>
                            <input type="text" name="fax_no" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Mobile 2</label>
                            <input type="tel" name="mobile2" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Landline</label>
                            <input type="tel" name="landline" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Website</label>
                            <input type="url" name="website" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Options Section -->
            <h5 class="section-header">Payment Options</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Payment Mode</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="paymentMode" id="credit" checked>
                                <label class="form-check-label" for="credit">Credit</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="paymentMode" id="cash">
                                <label class="form-check-label" for="cash">Cash</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Account Number</label>
                            <input type="text" name="account_number" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Status</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="active" checked>
                                <label class="form-check-label" for="active">Active</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="inactive">
                                <label class="form-check-label" for="inactive">Inactive</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Bank Name</label>
                            <input type="text" name="bank_name" class="form-control">
                        </div>
                        {{-- <div class="col-md-12">
                            <label class="form-label">Add Bank Detail</label>
                            <button type="button" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div> --}}
                        <div class="col-md-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert alert-warning" role="alert">
                No Record Exists..........!!
            </div>

            <div class="d-flex gap-2 mb-3">
                <button type="submit" class="btn btn-danger">Save</button>
                <button type="button" class="btn btn-danger">Cancel</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        (function () {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
        })()
    </script>
@endsection
