<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AddVehiclemodelRequest;
use App\Models\VehicleModel;

class VehicleModelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get the filter values from the request
        $vehicleType = $request->input('vehicleType');
        $mileage = $request->input('mileage');
        $vehicleMake = $request->input('vehicleMake');
        $cylinder = $request->input('cylinder');
        $fuel_type = $request->input('fuel_type');
        $vehicleModel = $request->input('vehicleModel');
        $model_year = $request->input('model_year');
        $engine = $request->input('engine');
        $status = $request->input('status');

        // Build the query based on the filters
        $query = VehicleModel::query();

        // Apply filters to the query if they exist
        if ($vehicleType) {
            $query->where('vehicle_type', 'like', '%' . $vehicleType . '%');
        }
        if ($vehicleMake) {
            $query->where('vehicle_make', 'like', '%' . $vehicleMake . '%');
        }
        if ($mileage) {
            $query->where('mileage', 'like', '%' . $mileage . '%');
        }
        if ($cylinder) {
            $query->where('cylinder', 'like', '%' . $cylinder . '%');
        }
        if ($fuel_type) {
            $query->where('fuel_type', 'like', '%' . $fuel_type . '%');
        }
        if ($vehicleModel) {
            $query->where('vehicle_model', 'like', '%' . $vehicleModel . '%');
        }
        if ($model_year) {
            $query->where('model_year', 'like', '%' . $model_year . '%');
        }
        if ($engine) {
            $query->where('engine', 'like', '%' . $engine . '%');
        }

        // Filter by status if it is selected (other than 'All')
        if ($status && $status != 'All') {
            $query->where('status', $status);
        }

        // Get the filtered vehicle types
        $vehicleTypes = $query->get();

        // Return the view with the filtered data
        return view('admin.DisplayVehicleModel', compact('vehicleTypes'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
     public function store(Request $request)
    {
        VehicleModel::create($request->all());
        return redirect()->route('admin.DisplayVehicleModel')->with('success', 'Vehicle Model Added Successfully');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
