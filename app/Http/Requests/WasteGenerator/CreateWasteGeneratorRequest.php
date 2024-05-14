<?php

namespace App\Http\Requests\WasteGenerator;

use Illuminate\Foundation\Http\FormRequest;

class CreateWasteGeneratorRequest extends FormRequest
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
            'waste_type_id' => ['required', 'string', 'exists:waste_types,id'],
            'container_number' => ['required', 'string'],
            'epa_waste_code' => ['required', 'string', 'exists:waste_types,epa_waste_code'],
            'hazard_class_id' => ['required', 'string', 'exists:hazard_classes,id'],
            'waste_received' => ['required', 'numeric'],
            'waste_received_unit' => ['required', 'string'],
            'waste_received_pcs' => ['nullable', 'numeric'],
            'op_container_number' => ['required', 'string'],
            'op_waste_received' => ['required', 'numeric'],
            'op_waste_received_unit' => ['required', 'string'],
            'op_waste_received_pcs' => ['nullable', 'numeric'],
            'handling_disposition_id' => ['required', 'string', 'exists:handling_dispositions,id'],
            'signature' => ['required', 'mimes:jpeg,jpg,png,gif']
        ];
    }
}
