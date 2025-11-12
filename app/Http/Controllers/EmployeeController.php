<?php

namespace App\Http\Controllers;
use App\Models\Employee;
use App\Http\Requests\AddEmployeeRequest;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Employee::query();
        if ($request->has('empname') && $request->empname != '') {
            $query->where('empname', 'like', '%' . $request->empname . '%');
        }

        if ($request->has('status') && $request->status != 'All') {
            $query->where('status', $request->status);
        }

        $employees = $query->get();

        return view('admin.DisplayEmployee', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Fetch distinct company, branch, and department names from the 'departments' table
        $empnames = Employee::distinct()->pluck('empname');
        // Pass the data to the view
        return view('admin.AddEmployeedoc', compact('empnames'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AddEmployeeRequest $request)
    {
        Employee::create($request->all());
        return redirect()->route('admin.DisplayEmployee')->with('success', 'Employee added successfully');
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
