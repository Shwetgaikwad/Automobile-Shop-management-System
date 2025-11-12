<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AddVehicletypeRequest;
use App\Models\VehicleType;
class VehicletypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get the search term and status from the request
        $vehicleType = $request->input('vehicleType');
        $status = $request->input('status');

        // Build the query based on the filters
        $query = VehicleType::query();

        if ($vehicleType) {
            $query->where('vehicle_type', 'like', '%' . $vehicleType . '%');
        }

        if ($status && $status != 'All') {
            $query->where('status', $status);
        }

        // Get the filtered vehicle types
        $vehicleTypes = $query->get();

        // Return the view with the filtered data
        return view('admin.DisplayVehicle', compact('vehicleTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Fetch distinct company, branch, and department names from the 'departments' table
        $vehicleTypes = VehicleType::distinct()->pluck('vehicle_type');

        // Pass the data to the view
        return view('admin.AddVehicleMake', compact('vehicleTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AddVehicletypeRequest $request)
    {
        VehicleType::create($request->all());
        return redirect()->route('admin.DisplayVehicle')->with('success', 'Vehicle type added successfully');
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
