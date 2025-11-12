<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AddDesignationRequest;
use App\Models\Designation;


class DesignationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(AddDesignationRequest $request)
    {
        // Get the search inputs
        $departmentName = $request->input('departmentName');
        $status = $request->input('status');

        // Build the query
        $departments = Designation::query();

        // Filter by department name
        if ($departmentName) {
            $departments->where('departmentName', 'like', '%' . $departmentName . '%');
        }

        // Filter by status
        if ($status && $status !== 'All') {
            $departments->where('status', $status);
        }

        // Get the filtered departments
        $departments = $departments->get();

        // Return the view with departments data
        return view('admin.DisplayDesignation', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Fetch distinct company, branch, and department names from the 'departments' table
        $companies = Designation::distinct()->pluck('companyName');
        $branches = Designation::distinct()->pluck('branchName');
        $departments = Designation::distinct()->pluck('departmentName');
        $designations = Designation::distinct()->pluck('designation');
        // Pass the data to the view
        return view('admin.AddEmployee', compact('companies', 'branches', 'departments', 'designations'));
    }


    /**
     * Store a newly created resource in storage.
     */

        public function store(Request $request)
    {
        Designation::create($request->all());
        return redirect()->route('admin.DisplayDesignation')
            ->with('success', 'Designation added successfully!');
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
