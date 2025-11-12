<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddVehiclemodelRequest extends FormRequest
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
           'vehicle_type' => 'required|string',
            'mileage' => 'nullable|string',
            'vehicle_make' => 'required|string',
            'cylinder' => 'nullable|string',
            'fuel_type' => 'required|string',
            'vehicle_model' => 'required|string',
            'model_year' => 'required|integer',
            'engine' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ];
    }
}
