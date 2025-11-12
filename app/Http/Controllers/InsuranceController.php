<?php

namespace App\Http\Controllers;

use App\Models\Insurance;
use Illuminate\Http\Request;

class InsuranceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Insurance::query();

        // Filter by Insurance Name
        if ($request->has('insuranceName') && $request->insuranceName != '') {
            $query->where('insurance_name', 'like', '%' . $request->insuranceName . '%');
        }

        // Filter by Status
        if ($request->has('status') && $request->status != 'All') {
            $query->where('status', $request->status);
        }

        // Get filtered data
        $insurances = $query->get();

        return view('admin.DisplayInsurance', compact('insurances'));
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
         Insurance::create($request->all());
         return redirect()->route('admin.DisplayInsurance')
             ->with('success', 'Department added successfully!');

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
