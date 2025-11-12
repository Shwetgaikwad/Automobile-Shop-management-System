<?php

namespace App\Http\Controllers;

use App\Models\ServiceDepartment;
use Illuminate\Http\Request;

class ServiceDepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $departmentName = $request->get('departmentName');
        $status = $request->get('status');
        $departments = ServiceDepartment::query();
        if ($departmentName) {
            $departments->where('departmentName', 'like', '%' . $departmentName . '%');
        }
        if ($status) {
            $departments->where('status', $status);
        }
        $departments = $departments->paginate(10);
        return view('admin.DisplayServiceDepartment', compact('departments'));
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
        // Validate the input
        $validatedData = $request->validate([
            'departmentName' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        // Store the department
        ServiceDepartment::create([
            'departmentName' => $validatedData['departmentName'],
            'status' => $validatedData['status'],
        ]);

        // Redirect back with success message
        return redirect()->route('admin.DisplayServiceDepartments')->with('success', 'Department added successfully!');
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
