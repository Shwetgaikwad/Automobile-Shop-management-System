<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">

</head>

<body class="font-sans antialiased">
    <div class="sidebar">
        <div class="logo-container">
            <img src="{{ asset('asset/image/waykar-logo.png') }}" alt="Waykar Automobile" class="logo">
        </div>

        <div class="nav flex-column">
            <!-- Customer -->
            <div class="nav-item">
                <a class="nav-link has-arrow" data-toggle="collapse" href="#customerMenu" role="button">
                    Customer
                </a>
                <div class="collapse" id="customerMenu">
                    <a class="nav-link ml-3" href="{{route('admin.MasterCustomer')}}"><i class="fa fa-angle-double-right"></i>&nbsp;Customer</a>
                </div>
            </div>

            <!-- Estimation -->
            <div class="nav-item">
                <a class="nav-link has-arrow" data-toggle="collapse" href="#estimationMenu" role="button">
                    Estimation
                </a>
                <div class="collapse" id="estimationMenu">
                    <a class="nav-link ml-3" href="{{route('admin.AdvanceRecive')}}"><i class="fa fa-angle-double-right"></i>&nbsp;Advance
                        Receive</a>
                    <a class="nav-link ml-3" href="{{route('admin.AdvanceAdjustment')}}"><i class="fa fa-angle-double-right"></i>&nbsp;Advance
                        Adjustment</a>
                    <a class="nav-link ml-3" href="{{route('admin.Inspection')}}"><i class="fa fa-angle-double-right"></i>&nbsp;Jobcard
                        Open</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Issue
                        Material</a>
                    <a class="nav-link ml-3" href="#"><i
                            class="fa fa-angle-double-right"></i>&nbsp;Pre-Estimate</a>
                    <a class="nav-link ml-3" href="{{route('admin.jobcard')}}"><i
                            class="fa fa-angle-double-right"></i>&nbsp;Pre-Invoice</a>
                    <a class="nav-link ml-3" href="
                    "><i class="fa fa-angle-double-right"></i>&nbsp;Job
                        Acknowledgment</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Vehicle
                        Status</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Job Card
                        Status</a>
                </div>
            </div>

            <!-- Billing -->
            <div class="nav-item ">
                <a class="nav-link has-arrow" data-toggle="collapse" href="#billingMenu" role="button">
                    Billing
                </a>
                <div class="collapse" id="billingMenu">
                    <a class="nav-link ml-3" href="#"><i
                            class="fa fa-angle-double-right"></i>&nbsp;Tax-Invoice</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Receive
                        Payment </a>
                </div>
            </div>

            <!-- Parts -->
            <div class="nav-item">
                <a class="nav-link has-arrow" data-toggle="collapse" href="#partsMenu" role="button">
                    Parts
                </a>
                <div class="collapse" id="partsMenu">
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Opening
                        Stock</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Purchase
                        Order</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;GRN</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Supplier
                        Invoice</a>


                </div>
            </div>

            <!-- Account -->
            <div class="nav-item">
                <a class="nav-link has-arrow" data-toggle="collapse" href="#accountMenu" role="button">
                    Account
                </a>
                <div class="collapse" id="accountMenu">
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Group
                        Details</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Sub Group
                        Details</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Ledger
                        Details</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Sub
                        Ledger Details</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Cash
                        Receive</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Cash
                        Payment</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Bank
                        Receive</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Bank
                        Payment</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Contra
                        Entry</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Journal
                        Voucher</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Ledger
                        Report</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Supplier
                        Payment</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Sale
                        Invoice</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Credit
                        Note</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Debit
                        Note</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Day
                        Book</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Ledger
                        Details Report</a>
                </div>
            </div>

            <!-- Reports -->
            <div class="nav-item">
                <a class="nav-link has-arrow" data-toggle="collapse" href="#reportsMenu" role="button">
                    Reports
                </a>
                <div class="collapse" id="reportsMenu">
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Sales
                        Report</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Expense
                        Report</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Stock
                        Transaction</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Item
                        Stock Report</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Job
                        Card Report</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Vehicle
                        Out Per Day</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;PO
                        Report</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;GRN
                        Report</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Invoice
                        Report</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Current
                        Stock</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Job
                        Card Status Report</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Profit
                        Margin</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Customer
                        History</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Purchase
                        History</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Employee
                        Performance</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Jobcard
                        Purchases</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Jobcard
                        Purchases Item List</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Service
                        Department Report</a>
                    <a class="nav-link ml-3" href="#"><i
                            class="fa fa-angle-double-right"></i>&nbsp;Outstanding</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Flash
                        Report</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;GST 18%
                        Report</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;GST 28%
                        Report</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Insurance
                        Due</a>
                </div>
            </div>

            <!--General Master-->
            <div class="nav-item">
                <a class="nav-link has-arrow" data-toggle="collapse" href="#generalMasterMenu" role="button">
                    General Master
                </a>
                <div class="collapse" id="generalMasterMenu">
                    <a class="nav-link ml-3" href="{{route('admin.DisplayDepartment')}}"><i
                            class="fa fa-angle-double-right"></i>&nbsp;Department</a>
                    <a class="nav-link ml-3" href="{{route('admin.DisplayDesignation')}}"><i
                            class="fa fa-angle-double-right"></i>&nbsp;Designation</a>
                    <a class="nav-link ml-3" href="{{route('admin.DisplayEmployee')}}"><i
                            class="fa fa-angle-double-right"></i>&nbsp;Employee</a>
                    <a class="nav-link ml-3" href="{{route('admin.DisplayEmployeedoc')}}"><i class="fa fa-angle-double-right"></i>&nbsp;Employee
                        Document</a>
                    <a class="nav-link ml-3" href="{{route('admin.DisplayUnitofMeasurement')}}"><i class="fa fa-angle-double-right"></i>&nbsp;Unit Of
                        Measurement</a>
                    <a class="nav-link ml-3" href="{{route('admin.DisplayVehicle')}}"><i class="fa fa-angle-double-right"></i>&nbsp;Vehicle</a>
                    <a class="nav-link ml-3" href="{{route('admin.DisplayVehicleMake')}}"><i class="fa fa-angle-double-right"></i>&nbsp;Vehicle
                        Make</a>
                    <a class="nav-link ml-3" href="{{route('admin.DisplayVehicleModel')}}"><i class="fa fa-angle-double-right"></i>&nbsp;Vehicle
                        Model</a>
                        <a class="nav-link ml-3" href="{{route('admin.DisplaySupplier')}}"><i
                            class="fa fa-angle-double-right"></i>&nbsp;Supplier</a>
                    <a class="nav-link ml-3" href="{{route('admin.DisplayCredit')}}"><i class="fa fa-angle-double-right"></i>&nbsp;Credit
                        Period</a>
                    <a class="nav-link ml-3" href=""><i
                            class="fa fa-angle-double-right"></i>&nbsp;Insurance</a>
                    <a class="nav-link ml-3" href=""><i
                            class="fa fa-angle-double-right"></i>&nbsp;Services</a>
                    <a class="nav-link ml-3" href="{{ route('admin.DisplayCategory') }}"><i
                            class="fa fa-angle-double-right"></i>&nbsp;Category</a>
                    <a class="nav-link ml-3" href="{{ route('admin.DisplaySubcategory') }}"><i class="fa fa-angle-double-right"></i>&nbsp;SubCategory</a>
                    <a class="nav-link ml-3" href="{{route('admin.DisplayItem')}}"><i class="fa fa-angle-double-right"></i>&nbsp;Item</a>
                    <a class="nav-link ml-3" href=""><i class="fa fa-angle-double-right"></i>&nbsp;Package</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Customer
                        Type</a>
                    <a class="nav-link ml-3" href=""><i class="fa fa-angle-double-right"></i>&nbsp;Vehicle
                        JobCard Status</a>
                    <a class="nav-link ml-3" href=""><i class="fa fa-angle-double-right"></i>&nbsp;Prefix</a>
                    <a class="nav-link ml-3" href=""><i class="fa fa-angle-double-right"></i>&nbsp;Barcode
                        Print</a>
                    <a class="nav-link ml-3" href=""><i class="fa fa-angle-double-right"></i>&nbsp;Service
                        Department</a>

                </div>
            </div>

            <!-- Company Set Up-->
            <div class="nav-item">
                <a class="nav-link has-arrow" data-toggle="collapse" href="#companySetupMenu" role="button">
                    Company Set Up
                </a>
                <div class="collapse" id="companySetupMenu">
                    <a class="nav-link ml-3" href="#">Country</a>
                    <a class="nav-link ml-3" href="#">State</a>
                    <a class="nav-link ml-3" href="#">City</a>
                    <a class="nav-link ml-3" href="#">Company</a>
                    <a class="nav-link ml-3" href="#">Branch</a>
                    <a class="nav-link ml-3" href="#">Terms And Conditions</a>
                    <a class="nav-link ml-3" href="#">Email Template</a>
                    <a class="nav-link ml-3" href="#">Organization Hour Setup</a>
                </div>
            </div>

            <!-- Manage User-->
            <div class="nav-item">
                <a class="nav-link has-arrow" data-toggle="collapse" href="#manageUserMenu" role="button">
                    Manage User
                </a>
                <div class="collapse" id="manageUserMenu">
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Assign
                        Permission</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Change
                        Password</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Setting</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;SMS
                        Page Setting</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;SMS
                        Credential</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;SMS
                        Send</a>
                </div>
            </div>

            <!--Enquiry-->
            <div class="nav-item">
                <a class="nav-link has-arrow" data-toggle="collapse" href="#enquiryMenu" role="button">
                    Enquiry
                </a>
                <div class="collapse" id="enquiryMenu">
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Enquiry</a>
                    <a class="nav-link ml-3" href="#"><i class="fa fa-angle-double-right"></i>&nbsp;Source</a>
                    <a class="nav-link ml-3" href="#"><i
                            class="fa fa-angle-double-right"></i>&nbsp;SubSource</a>
                </div>
            </div>

        </div>
        </nav>
    </div>

    <div class="content">
        <div class="top-bar d-flex justify-content-between align-items-center">
            <h4 class="mb-0" style="font-family: cursive; text-decoration: none;">Car Clinic</h4>
            <div class="user-info">
                <a href="{{route('admin.MasterCustomer')}}" class="text-white">Customer</a>
                <a href="#" class="text-white">Estimate</a>
                <a href="#" class="text-white">Jobcard</a>
                <a href="#" class="text-white">Invoice</a>
                <span class="notification-badge">0</span>
                <div class="dropdown">
                    <button class="btn btn-link text-white dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        Umesh Waykar
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Profile</a></li>
                        <li><a class="dropdown-item" href="#">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="main-content">@yield('content')</div>
</body>

</html>



<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('.collapse').collapse('hide');

        $('.nav-link.has-arrow').click(function() {
            var target = $(this).attr('href');
            if ($(target).hasClass('show')) {
                return;
            }
            $('.collapse').collapse('hide');
            $(target).collapse('show');
        });
    });
</script>
