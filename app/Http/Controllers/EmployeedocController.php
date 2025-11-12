<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AddEmployeedocRequest;
use App\Models\EmployeeDocument;


class EmployeedocController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(AddEmployeedocRequest $request)
    {
        // Check if 'employee_name' is provided in the query string
        $employeeName = $request->input('employee_name');

        // Query the EmployeeDocument model, filter by employee name if provided
        $query = EmployeeDocument::query();

        if ($employeeName) {
            $query->where('employee_name', 'like', '%' . $employeeName . '%');
        }

        // Fetch the filtered records
        $employeeDocuments = $query->get();

        // Return the view with the filtered data
        return view('admin.DisplayEmployeedoc', compact('employeeDocuments'));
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
        if ($request->hasFile('passport_file')) {
            $data['passport_file'] = $request->file('passport_file')->store('passport_files');
        }
        if ($request->hasFile('emirates_card_file')) {
            $data['emirates_card_file'] = $request->file('emirates_card_file')->store('emirates_card_files');
        }
        if ($request->hasFile('labour_card_file')) {
            $data['labour_card_file'] = $request->file('labour_card_file')->store('labour_card_files');
        }
        if ($request->hasFile('health_card_file')) {
            $data['health_card_file'] = $request->file('health_card_file')->store('health_card_files');
        }

        // Create new EmployeeDocument record in the database
        EmployeeDocument::create($data);

        // Redirect or return a response
        return redirect()->route('admin.DisplayEmployeedoc')->with('success', 'Employee documents saved successfully.');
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
