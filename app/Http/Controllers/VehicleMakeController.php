<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AddVehiclemakeRequest;
use App\Models\VehicleMake;

class VehicleMakeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get the search term and status from the request
        $vehicleType = $request->input('vehicleType');
        $vehicleMake = $request->input('vehicleMake');
        $status = $request->input('status');

        // Build the query based on the filters
        $query = VehicleMake::query();

        if ($vehicleType) {
            $query->where('vehicle_type', 'like', '%' . $vehicleType . '%');
        }
        if ($vehicleMake) {
            $query->where('vehicle_make', 'like', '%' . $vehicleType . '%');
        }

        if ($status && $status != 'All') {
            $query->where('status', $status);
        }

        // Get the filtered vehicle types
        $vehicleTypes = $query->get();

        // Return the view with the filtered data
        return view('admin.DisplayVehicleMake', compact('vehicleTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Fetch distinct company, branch, and department names from the 'departments' table
        $vehicleTypes = VehicleMake::distinct()->pluck('vehicle_type');
        $vehicleMakes = VehicleMake::distinct()->pluck('vehicle_make');

        return view('admin.AddVehicleModel', compact('vehicleTypes', 'vehicleMakes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AddVehiclemakeRequest $request)
    {
        VehicleMake::create($request->all());
        return redirect()->route('admin.DisplayVehicleMake')
            ->with('success', 'Vehicle make added successfully!');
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
