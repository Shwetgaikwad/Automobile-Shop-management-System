<?php

use App\Http\Controllers\{
    ProfileController,
    AdminController,
    CategoryController,
    CreditperiodController,
    CustomerTypeController,
    CustomerVehicleDetailController,
    OpeningStockController,
    DepartmentController,
    DesignationController,
    EmployeeController,
    EmployeedocController,
    InsuranceController,
    ItemController,
    ServiceController,
    SubcategoryController,
    SupplierController,
    UnitOfMeasurementController,
    VehicleMakeController,
    VehicleModelController,
    VehicletypeController
};
use App\Http\Controllers\ServiceDepartmentController;
use App\Models\Designation;
use App\Models\Service;
use Illuminate\Support\Facades\Route;

// Basic routes
Route::view('/', 'welcome');
Route::view('/dashboard', 'dashboard')->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});

// Admin routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::controller(DepartmentController::class)->group(function () {
        Route::post('/adddepartment', 'store')->name('AddDepartment');
        Route::get('/displaydepartments', 'index')->name('DisplayDepartment');
        Route::get('/adddesignation', 'create')->name('AddDesignation');
    });

    Route::controller(DesignationController::class)->group(function () {
        Route::get('/displaydesignation', 'index')->name('DisplayDesignation');
        Route::post('/adddesignation', 'store')->name('AddDesignation');
        Route::get('/addempdoc', 'create')->name('AddEmployeedoc');
    });

    Route::controller(EmployeeController::class)->group(function () {
        Route::get('/displayemployee', 'index')->name('DisplayEmployee');
        Route::post('/addemployee', 'store')->name('AddEmployee');
        Route::get('/addemployee', 'create')->name('AddEmployee');
    });

    Route::controller(EmployeedocController::class)->group(function () {
        Route::get('/displayempdoc', 'index')->name('DisplayEmployeedoc');
        Route::post('/employeedocuments', 'store')->name('AddEmployeedoc');
    });
    Route::controller(VehicletypeController::class)->group(function () {
        Route::get('/displayvehicle', 'index')->name('DisplayVehicle');
        Route::post('/addvehicle', 'store')->name('AddVehicle');
    });

    Route::controller(VehicleMakeController::class)->group(function () {
        Route::get('/displayvehiclemake', 'index')->name('DisplayVehicleMake');
        Route::post('/addvehiclemake', 'store')->name('AddVehicleMake');
        Route::get('/addvehiclemodel', 'create')->name('AddVehicleModel');
    });

    Route::controller(VehicleModelController::class)->group(function () {
        Route::get('/displayvehiclemodel', 'index')->name('DisplayVehicleModel');
        Route::post('/addvehiclemodel', 'store')->name('AddVehicleModel');
    });

    Route::controller(UnitOfMeasurementController::class)->group(function () {
        Route::get('/displayunitofmeasurement', 'index')->name('DisplayUnitofMeasurement');
        Route::post('/unitofmeasurement', 'store')->name('UnitofMeasurement');
    });

    Route::controller(CategoryController::class)->group(function () {
        Route::get('/displaycategory', 'index')->name('DisplayCategory');
        Route::post('/addcategory', 'store')->name('AddCategory');


    });

    Route::controller(SubcategoryController::class)->group(function () {
        Route::get('/displaysubcategory', 'index')->name('DisplaySubcategory');
        Route::post('/addsubcategory', 'store')->name('store.subcategory');
    });

    Route::controller(CreditperiodController::class)->group(function () {
        Route::post('/addcredit', 'store')->name('AddCredit');
        Route::get('/displayCredit', 'index')->name('DisplayCredit');
    });

    Route::controller(SupplierController::class)->group(function () {
        Route::post('/addsupplier', 'store')->name('AddSupplier');
        Route::get('/displaysupplier', 'index')->name('DisplaySupplier');
    });

    Route::controller(InsuranceController::class)->group(function () {
        Route::post('/addinsurance', ['store'])->name('AddInsurance');
        Route::get('/displayinsurance', 'index')->name('DisplayInsurance');
    });


    Route::controller(CustomerTypeController::class)->group(function () {
        Route::post('/addcustomertype', 'store')->name('Addcustomertype');
        Route::get('/displaycustomertype', 'index')->name('DisplayCustomerType');
    });

    Route::controller(ServiceDepartmentController::class)->group(function () {
        Route::post('/addservicedepartment', 'store')->name('AddServiceDepartment');
        Route::get('/displayservicedepartment', 'index')->name('DisplayServiceDepartment');
    });

    Route::controller(ServiceController::class)->group(function () {
        Route::post('/addservice', 'store')->name('AddService');
        Route::get('/displayservice', 'index')->name('DisplayService');

    });

    Route::controller(ItemController::class)->group(function () {
        Route::post('/additem', 'store')->name('AddItem');
        Route::get('/displayitem', 'index')->name('DisplayItem');

    });


    Route::controller(AdminController::class)->group(function () {


        Route::get('/AddMasterCustomer', 'AddMasterCustomer')->name('AddMasterCustomer');
        Route::get('/adddepartment', 'adddepartment')->name('AddDepartment');
        Route::get('/adddesignation', 'adddesignation')->name('AddDesignation');
        Route::get('/addemployee', 'addemp')->name('AddEmployee');
        Route::get('/addvehicle', 'addvehicle')->name('AddVehicle');
        Route::get('/addvehiclemake', 'addvehiclemake')->name('AddVehicleMake');
        Route::get('/addvehiclemodel', 'addvehiclemodel')->name('AddVehicleModel');
        Route::get('/addempdoc', 'addempdoc')->name('AddEmployeedoc');
        Route::get('/unitofmeasurement', 'unitofmeasurement')->name('UnitofMeasurement');
        Route::get('/addcredit', 'addcredit')->name('AddCredit');
        Route::get('/addsupplier', 'addsupplier')->name('AddSupplier');
        Route::get('/addcategory', 'addcategory')->name('AddCategory');
         Route::get('/addsubcategory', 'addsubcategory')->name('AddSubcategory');
        Route::get('/addservice', 'addservice')->name('AddService');
        Route::get('/addinsurance', 'addinsurance')->name('AddInsurance');
        Route::get('/additem', 'additem')->name('AddItem');
        Route::get('/addpackage', 'addpackage')->name('AddPackage');
        Route::get('/addcustomertype', 'addcustomer')->name('AddCustomerType');
        Route::get('/addservicedepartment', 'addservicedepartment')->name('AddServiceDepartment');




        // Process routes
        Route::get('/AdvanceRecive', 'AdvanceRecive')->name('AdvanceRecive');
        Route::get('/AdvanceAdjustment', 'AdvanceAdjustment')->name('AdvanceAdjustment');
        Route::get('/Inspection', 'Inspection')->name('Inspection');
        Route::get('/AddInspection', 'AddInspection')->name('AddInspection');
        Route::get('/jobcard', 'jobcard')->name('jobcard');
        Route::get('/openstock', 'openstock')->name('openstck');
    });

    // Routes for other controllers
    Route::post('/AddMasterCustomer', [CustomerVehicleDetailController::class, 'store'])->name('AddMasterCustomer');
    Route::get('/MasterCustomer', [CustomerVehicleDetailController::class, 'DisplayMasterCustomer'])->name('MasterCustomer');
    Route::post('/opening-stock/store', [OpeningStockController::class, 'store'])->name('openstock');
});

require __DIR__ . '/auth.php';
