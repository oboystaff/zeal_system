<?php

namespace App\Http\Requests\WasteDisposalTreatment;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWasteDisposalTreatmentRequest extends FormRequest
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
            'location_type_id' => ['nullable', 'string', 'exists:location_types,id'],
            'authorized_by' => ['nullable', 'string', 'exists:users,id'],
            'quantity_disposed' => ['nullable', 'numeric'],
            'signature' => ['nullable', 'mimes:jpeg,jpg,png,gif']
        ];
    }
}
