<?php

namespace App\Http\Controllers;


use App\Http\Requests\AddVehicletypeRequest;
use App\Models\{
    Department, Designation, Employee, EmployeeDocument,Supplier,Category,Subcategory,
    VehicleMake, VehicleModel, VehicleType, UnitOfMeasurement,CreditPeriod
};
use Illuminate\Http\Request;
use App\Http\Requests\AddCategoryRequest;
use App\Http\Requests\AddCreditRequest;
use App\Http\Requests\AddEmployeeRequest;
use App\Http\Requests\AddSubCategoryRequest;
use App\Http\Requests\AddSupplierRequest;
use App\Http\Requests\AddVehiclemakeRequest;
use App\Http\Requests\AddVehiclemodelRequest;
use App\Http\Requests\UnitofMeasurementRequest;

class AdminController extends Controller
{
    public function MasterCustomer()
    {
        return view('admin.MasterCustomer');
    }
    public function AddMasterCustomer()
    {
        return view('admin.AddMasterCustomer');
    }

    public function AdvanceRecive()
    {
        return view('admin.AdvanceRecive');
    }

    public function AdvanceAdjustment()
    {
        return view('admin.AdvanceAdjustment');
    }

    public function Inspection()
    {
        return view('admin.Inspection');
    }

    public function AddInspection()
    {
        return view('admin.AddInspection');
    }
    public function jobcard()
    {
        return view('admin.AddJobcard');
    }

    public function openstock()
    {
        return view('admin.openstock');
    }

    public function adddepartment()
    {
        return view('admin.AddDepartment');
    }

    public function adddesignation()
    {
        return view('admin.AddDesignation');
    }

    public function addemp()
    {
        return view('admin.AddEmployee');
    }

    public function addvehicle()
    {
        return view('admin.AddVehicle');
    }


    public function addvehiclemake()
    {
        return view('admin.AddVehicleMake');
    }

    public function addvehiclemodel()
    {
        return view('admin.AddVehicleModel');
    }
    public function addempdoc()
    {
        return view('admin.AddEmployeedoc');
    }

    public function unitofmeasurement()
    {
        return view('admin.UnitofMeasurement');
    }

    public function addcredit()
    {
        return view('admin.AddCredit');
    }

    public function addsupplier()
    {
        return view('admin.AddSupplier');
    }

    public function addcategory()
    {
        return view('admin.AddCategory');
    }

    public function addsubcategory()
    {
        return view('admin.AddSubcategory');
    }

    public function addservice()
    {
        return view('admin.AddService');
    }

    public function addinsurance()
    {
        return view('admin.AddInsurance');
    }

    public function addcustomer()
    {
        return view('admin.AddCustomerType');
    }

    public function addservicedepartment()
    {
        return view('admin.AddServiceDepartment');
    }

    public function additem()
    {
        return view('admin.AddItem');
    }
    public function addpackage()
    {
        return view('admin.AddPackage');
    }

}

