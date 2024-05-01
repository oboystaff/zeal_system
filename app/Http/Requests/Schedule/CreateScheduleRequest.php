<?php

namespace App\Http\Requests\Schedule;

use Illuminate\Foundation\Http\FormRequest;

class CreateScheduleRequest extends FormRequest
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
            'customer_id' => ['required', 'string', 'exists:customers,customer_id'],
            'site_id' => ['required', 'string', 'exists:sites,id'],
            'schedule_date' => ['required', 'string', 'date_format:Y-m-d H:i:s'],
            'waste_type_id' => ['required', 'string', 'exists:waste_types,id'],
            'waste_quantity' => ['required', 'numeric'],
            'notes' => ['nullable', 'string'],
            'assigned_vehicle' => ['nullable', 'string', 'exists:vehicles,id'],
            'assigned_driver' => ['nullable', 'string']
        ];
    }
}
