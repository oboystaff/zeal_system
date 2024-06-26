<?php

namespace App\Http\Requests\WasteGenerator;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWasteGeneratorRequest extends FormRequest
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
            'pickup_id' => ['nullable', 'string', 'exists:pickups,pickup_id'],
            'waste_type_id' => ['nullable', 'string', 'exists:waste_types,id'],
            'container_number' => ['nullable', 'string'],
            'epa_waste_code' => ['nullable', 'string', 'exists:waste_types,epa_waste_code'],
            'hazard_class_id' => ['nullable', 'string', 'exists:hazard_classes,id'],
            'waste_received' => ['nullable', 'numeric'],
            'waste_received_unit' => ['nullable', 'string'],
            'waste_received_pcs' => ['nullable', 'numeric'],
            'op_container_number' => ['nullable', 'string'],
            'op_waste_received' => ['nullable', 'numeric'],
            'op_waste_received_unit' => ['nullable', 'string'],
            'op_waste_received_pcs' => ['nullable', 'numeric'],
            'handling_disposition_id' => ['nullable', 'string', 'exists:handling_dispositions,id'],
            'disposition_location_id' => ['nullable', 'string', 'exists:location_types,id'],
            'signature' => ['nullable', 'mimes:jpeg,jpg,png,gif']
        ];
    }
}
