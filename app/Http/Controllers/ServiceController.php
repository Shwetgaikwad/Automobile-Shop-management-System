<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequest;
use App\Models\Service;

class ServiceController extends Controller
{
    public function store(StoreServiceRequest $request)
    {
        $validated = $request->validated();

        Service::create($validated);

        return redirect()->route('services.index')->with('success', 'Service added successfully!');
    }
}
