<?php

namespace App\Http\Requests\WasteReceiver;

use Illuminate\Foundation\Http\FormRequest;

class CreateWasteReceiverRequest extends FormRequest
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

            'waste_type_id' => ['required', 'array'],
            'waste_type_id.*' => ['required', 'string', 'exists:waste_types,id'],

            'location_type_id' => ['required', 'array'],
            'location_type_id.*' => ['required', 'string', 'exists:location_types,id'],

            'accuracy_decleration' => ['nullable', 'string'],
            'comments' => ['nullable', 'string'],
            'signature' => ['required', 'mimes:jpeg,jpg,png,gif']
        ];
    }
}
