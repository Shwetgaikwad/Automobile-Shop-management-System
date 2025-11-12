<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddEmployeedocRequest extends FormRequest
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
            'employee_name' => 'required|string|max:255',
            'passport_no' => 'nullable|string|max:255',
            'place_of_issue' => 'nullable|string|max:255',
            'passport_expiry_date' => 'nullable|date',
            'nationality' => 'nullable|string|max:255',
            'passport_issue_date' => 'nullable|date',
            'passport_file' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:2048',
            'emirates_card_id' => 'nullable|string|max:255',
            'emirates_card_no' => 'nullable|string|max:255',
            'emirates_card_expiry_date' => 'nullable|date',
            'emirates_card_file' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:2048',
            'labour_card_expiry_date' => 'nullable|date',
            'labour_card_no' => 'nullable|string|max:255',
            'labour_card_file' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:2048',
            'health_card_expiry_date' => 'nullable|date',
            'health_card_no' => 'nullable|string|max:255',
            'health_card_file' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:2048',//
        ];
    }
}
