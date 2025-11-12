<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddCustomerTypeRequest;
use App\Models\CustomerType;
use Illuminate\Http\Request;

class CustomerTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CustomerType::query();
        if ($request->has('customerType') && $request->customerType !== '') {
            $query->where('customer_type', 'like', '%' . $request->customerType . '%');
        }
        if ($request->has('status') && $request->status !== 'All') {
            $query->where('status', $request->status);
        }
        $pageSize = $request->get('pageSize', 10);
        $customerTypes = $query->paginate($pageSize);
        return view('admin.DisplayCustomerType', compact('customerTypes'));
    }


    public function create()
    {
        //
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(AddCustomerTypeRequest $request)
    {

        CustomerType::create($request->all());
        return redirect()->route('admin.DisplayCustomertype')->with('success', 'Employee documents saved successfully.');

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
