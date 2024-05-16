<?php

namespace App\Http\Requests\Web\Schedule;

use Illuminate\Foundation\Http\FormRequest;

class UpdateScheduleRequest extends FormRequest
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
            'customer_id' => ['nullable', 'string', 'exists:customers,customer_id'],
            'site_id' => ['nullable', 'string', 'exists:sites,id'],
            'schedule_date' => ['nullable', 'string'],
            'schedule_time' => ['nullable', 'string'],
            'waste_type_id' => ['nullable', 'string', 'exists:waste_types,id'],
            'waste_quantity' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string'],
            'assigned_vehicle' => ['nullable', 'string', 'exists:vehicles,id'],
            'assigned_driver' => ['nullable', 'string'],
            'status' => ['nullable', 'string']
        ];
    }
}
