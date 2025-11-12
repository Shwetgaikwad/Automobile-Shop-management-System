<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\UnitofMeasurementRequest;
use App\Models\UnitOfMeasurement;

class UnitOfMeasurementController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     public function index(Request $request)
     {
         // Get the search term and status from the request
         $unit_type = $request->input('unit_type');
         $status = $request->input('status');

         // Build the query based on the filters
         $query = UnitOfMeasurement::query();

         if ($unit_type) {
             $query->where('vehicle_type', 'like', '%' . $unit_type . '%');
         }

         if ($status && $status != 'All') {
             $query->where('status', $status);
         }

         // Get the filtered vehicle types
         $units = $query->get();

         // Return the view with the filtered data
         return view('admin.DisplayUnitofMeasurement', compact('units'));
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
    public function store(UnitofMeasurementRequest $request)
    {
        UnitOfMeasurement::create($request->all());
        return redirect()->route('admin.UnitofMeasurement')->with('success', 'Unit added successfully!');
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
