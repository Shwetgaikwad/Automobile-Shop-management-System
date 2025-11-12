<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AddSubCategoryRequest;
use App\Models\Subcategory;

class SubcategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get filter values from the request
        $subCategory = $request->input('subCategory');
        $status = $request->input('status');

        // Query subcategories based on filters
        $subcategories = Subcategory::query();

        if ($subCategory) {
            $subcategories->where('subcategory_name', 'like', '%' . $subCategory . '%');
        }

        if ($status && $status !== 'All') {
            $subcategories->where('status', $status);
        }

        // Get the filtered results
        $subcategories = $subcategories->get();

        return view('admin.DisplaySubcategory', compact('subcategories'));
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
    public function store(AddSubCategoryRequest $request)
    {
        Subcategory::create($request->all());
        return redirect()->route('admin.DisplaySubcategory')->with('success', 'Subcategory added successfully!');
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
