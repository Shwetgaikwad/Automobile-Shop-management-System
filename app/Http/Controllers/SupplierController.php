<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Http\Requests\AddSupplierRequest;

class SupplierController extends Controller
{
    public function store(AddSupplierRequest $request)
    {

        // Create a new supplier
        // Supplier::create($request->all());
        Supplier::create([
            'supplier_code' => $request->input('supplier_code'),
            'company_name' => $request->input('company_name'),
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'display_as' => $request->input('display_as'),
            'address1' => $request->input('address1'),
            'country' => $request->input('country'),
            'state' => $request->input('state'),
            'town_city' => $request->input('town_city'),
            'postal_code' => $request->input('postal_code'),
            'sale_vat_no' => $request->input('sale_vat_no'),
            'credit_limit' => $request->input('credit_limit'),
            'credit_period' => $request->input('credit_period'),
            'mobile1' => $request->input('mobile1'),
            'fax_no' => $request->input('fax_no'),
            'email' => $request->input('email'),
            'mobile2' => $request->input('mobile2'),
            'landline' => $request->input('landline'),
            'website' => $request->input('website'),
            'payment_mode' => $request->input('paymentMode'),
            'account_number' => $request->input('account_number'),
            'status' => $request->input('status'),
            'bank_name' => $request->input('bank_name'),
            'notes' => $request->input('notes'),
        ]);

        return redirect()->route('admin.DisplaySupplier')->with('success', 'Supplier added successfully!');
    }

    public function index(Request $request)
{
    $first_name = $request->input('first_name');
    $last_name = $request->input('last_name');
    $status = $request->input('status');

    $suppliers = Supplier::query();

    // Search by first name
    if ($first_name) {
        $suppliers->where('first_name', 'like', '%' . $first_name . '%');
    }

    // Search by last name
    if ($last_name) {
        $suppliers->where('last_name', 'like', '%' . $last_name . '%');
    }

    // Search by status (convert 'Active'/'Inactive' to 'On'/'Off')
    if ($status && $status !== 'All') {
        if ($status == 'On') {
            $suppliers->where('status', 'Active');
        } elseif ($status == 'Off') {
            $suppliers->where('status', 'Inactive');
        }
    }

    // Get the filtered suppliers
    $suppliers = $suppliers->get();

    return view('admin.DisplaySupplier', compact('suppliers'));
}

}
