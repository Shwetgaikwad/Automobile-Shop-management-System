<?php
// app/Http/Requests/InsuranceRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InsuranceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // You can set to true if you don't need authorization logic
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'insurance_code' => 'required|string|max:50',
            'insurance_name' => 'required|string|max:100',
            'address' => 'nullable|string|max:255',
            'country_name' => 'required|string|max:50',
            'state_name' => 'required|string|max:50',
            'city_name' => 'required|string|max:50',
            'postal_code' => 'nullable|string|max:20',
            'contact_person' => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'fax_no' => 'nullable|string|max:20',
            'mobile' => 'required|string|max:15',
            'status' => 'required|in:active,inactive',
        ];
    }

    /**
     * Get the custom error messages for the validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'insurance_code.required' => 'Insurance code is required.',
            'insurance_name.required' => 'Insurance name is required.',
            'contact_person.required' => 'Contact person is required.',
            'mobile.required' => 'Mobile number is required.',
            'status.required' => 'Status is required.',
            // Add other custom messages here
        ];
    }
}
