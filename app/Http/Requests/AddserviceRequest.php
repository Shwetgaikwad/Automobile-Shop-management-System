<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddserviceRequest extends FormRequest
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
            'rate' => 'required|numeric',
            'service_name' => 'required|string|max:255',
            'hour' => 'required|date_format:H:i',
            'hsn_code' => 'required|string|max:100',
            'status' => 'required|in:active,inactive',
            'internal_note' => 'nullable|string|max:500',
        ];
    }
}
