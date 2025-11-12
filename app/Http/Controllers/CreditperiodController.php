<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AddCreditRequest;
use App\Models\CreditPeriod;

class CreditperiodController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     public function index()
     {
         // Fetch all the credit periods from the database
         $creditPeriods = CreditPeriod::all();

         // Pass the data to the view
         return view('admin.DisplayCredit', compact('creditPeriods'));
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
    public function store(AddCreditRequest $request)
    {
        CreditPeriod::create($request->all());
        return redirect()->route('admin.DisplayCredit')->with('success', 'Credit period saved successfully!');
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
