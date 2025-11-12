<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AddCategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get all categories from the database
        $categories = Category::all();

        // Return the view with the categories
        return view('admin.DisplayCategory', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    // public function create()
    // {
    //     $category_names = get_category_names();  // Using the helper function
    //     return view('admin.AddSubcategory', compact('category_names'));
    // }


    /**
     * Store a newly created resource in storage.
     */
    public function store(AddCategoryRequest $request)
    {
        Category::create($request->all());
        return redirect()->route('admin.DisplayCategory')->with('success', 'Category added successfully.');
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
