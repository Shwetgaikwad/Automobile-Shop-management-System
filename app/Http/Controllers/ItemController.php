<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdditemRequest;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Item::query();

        // Apply filters
        if ($request->has('category') && $request->category != 'All') {
            $query->where('category_name', $request->category);
        }

        if ($request->has('subcategory') && $request->subcategory != 'All') {
            $query->where('subcategory_name', $request->subcategory);
        }

        if ($request->has('item_name') && $request->item_name != '') {
            $query->where('item_name', 'like', '%' . $request->item_name . '%');
        }

        if ($request->has('status') && $request->status != 'All') {
            $query->where('status', $request->status);
        }

        // Fetch filtered items
        $items = $query->get();

        return view('admin.DisplayItem', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdditemRequest $request)
    {
        // Validate the incoming request data
        // $validated = $request->validate([
        //     'item_code' => 'required|unique:items',
        //     'item_name' => 'required|string',
        //     'category_name' => 'required|string',
        //     'subcategory_name' => 'nullable|string',
        //     'cost_rate' => 'required|numeric',
        //     'sell_rate' => 'required|numeric',
        //     'unit_of_measurement' => 'required|string',
        //     'reorder_level' => 'nullable|integer',
        //     'status' => 'required|in:active,inactive',

        // ]);

        // Store the data in the database
        Item::create($request->all());

        // Redirect back with a success message
        return redirect()->route('admin.AddItem')->with('success', 'Item added successfully');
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
