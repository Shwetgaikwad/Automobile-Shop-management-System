<?php

namespace App\Http\Controllers;

use App\Models\OpeningStock;
use Illuminate\Http\Request;

class OpeningStockController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'branch' => 'required|string',
            'category_name' => 'required|string',
            'sub_category_name' => 'required|string',
            'item' => 'required|string',
            'quantity' => 'required|integer',
            'current_stock' => 'nullable|integer',
            'date' => 'required|date',
            'item_type' => 'required|string',
            'location' => 'required|string',
        ]);

        OpeningStock::create($request->all());

        return redirect()->back()->with('success', 'Opening stock added successfully!');
    }
}
