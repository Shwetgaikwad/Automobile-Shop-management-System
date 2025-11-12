<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AddDepartmentRequest;
use App\Models\Department;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
        public function index(Request $request)
        {
            // Get the search inputs
            $departmentName = $request->input('departmentName');
            $status = $request->input('status');

            // Build the query
            $departments = Department::query();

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
            return view('admin.DisplayDepartment', compact('departments'));
        }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Fetch distinct company, branch, and department names from the 'departments' table
        $companies = Department::distinct()->pluck('companyName');
        $branches = Department::distinct()->pluck('branchName');
        $departments = Department::distinct()->pluck('departmentName');

        // Pass the data to the view
        return view('admin.addDesignation', compact('companies', 'branches', 'departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AddDepartmentRequest $request)
    {
        Department::create($request->all());
        return redirect()->route('admin.DisplayDepartment')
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
