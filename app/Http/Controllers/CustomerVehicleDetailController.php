<?php

// app/Http/Controllers/CustomerVehicleDetailController.php

namespace App\Http\Controllers;
use App\Models\CustomerVehicleDetail;
use \Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CustomerVehicleDetailController extends Controller
{
    public function store(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            'name' => 'required|string',
            'customermobile' => 'required|string',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'vehicleno' => 'required|string',
            'vehiclemodel' => 'required|string',
            'vehiclemake' => 'required|string',
            'vehiclechassis' => 'required|string',
            'serviceduedate' => 'nullable|date',
            'engineno' => 'nullable|string',
            'regdate' => 'nullable|date',
        ]);

        // Store the customer and vehicle data in the database
        CustomerVehicleDetail::create([
            'customer_name' => $validated['name'],
            'customer_mobile' => $validated['customermobile'],
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'vehicle_no' => $validated['vehicleno'],
            'vehicle_model' => $validated['vehiclemodel'],
            'vehicle_make' => $validated['vehiclemake'],
            'vehicle_chassis' => $validated['vehiclechassis'],
            'service_due_date' => $validated['serviceduedate'] ?? null,
            'engine_no' => $validated['engineno'] ?? null,
            'reg_date' => $validated['regdate'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Customer and vehicle details saved successfully!');
    }

    public function index()
    {
        // Fetch customer vehicle details from the database
        $customers = CustomerVehicleDetail::all(); // You can also apply filtering if needed

        return view('admin.MasterCustomer', compact('customers'));
    }
    public function DisplayMasterCustomer(Request $request)
{
    $query = CustomerVehicleDetail::query();

    // Apply filters if they exist
    if ($request->has('customer_name') && $request->customer_name != '') {
        $query->where('customer_name', 'like', '%' . $request->customer_name . '%');
    }

    if ($request->has('mobile') && $request->mobile != '') {
        $query->where('customer_mobile', 'like', '%' . $request->mobile . '%');
    }

    if ($request->has('chassis_no') && $request->chassis_no != '') {
        $query->where('chassis_no', 'like', '%' . $request->chassis_no . '%');
    }

    if ($request->has('vehicle_no') && $request->vehicle_no != '') {
        $query->where('vehicle_no', 'like', '%' . $request->vehicle_no . '%');
    }

    if ($request->has('status') && $request->status != '') {
        $query->where('status', $request->status);
    }

    // Get the customers with pagination or all based on your requirement
    $customers = $query->paginate(10); // You can change the pagination value or make it dynamic

    return view('admin.MasterCustomer', compact('customers'));
}


}
