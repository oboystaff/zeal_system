<?php

namespace App\Http\Requests\WasteTransporter;

use Illuminate\Foundation\Http\FormRequest;

class CreateWasteTrasnporterRequest extends FormRequest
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
            'pickup_id' => ['required', 'array'],
            'pickup_id.*' => ['required', 'string', 'distinct', 'exists:pickups,pickup_id'],
            'vehicle_id' => ['nullable', 'string', 'exists:vehicles,vehicle_number'],
            'driver_id' => ['nullable', 'string', 'exists:drivers,driver_id'],
            'transporter_id' => ['nullable', 'string', 'exists:transporters,transporter_id'],
            'accuracy_decleration' => ['nullable', 'string'],
            'comments' => ['nullable', 'string'],
            'signature' => ['required', 'mimes:jpeg,jpg,png,gif']
        ];
    }
}
