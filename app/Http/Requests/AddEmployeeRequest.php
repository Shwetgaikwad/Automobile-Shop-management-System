<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
          'empcode' => 'required|string|max:255',
            'empname' => 'required|string|max:255',
            'gender' => 'required|string',
            'dob' => 'required|date',
            'maritalStatus' => 'required|string',
            'companyname' => 'required|string',
            'department' => 'required|string',
            'joining_date' => 'required|date',
            'reportingto' => 'required|string',
            'branch' => 'required|string',
            'designation' => 'required|string',
            'workemail' => 'nullable|email',
            'salary' => 'required|numeric',
            'mobile1' => 'required|string',
            'email' => 'nullable|email',
            'state' => 'required|string',
            'address' => 'nullable|string',
            'mobile2' => 'nullable|string',
            'country' => 'required|string',
            'city' => 'required|string',
            'bank_name' => 'nullable|string',
            'account_no' => 'nullable|string',
            'username' => 'required|string',
            'password' => 'required|string|min:6',
            'status' => 'required|string',
        ];
    }
}
