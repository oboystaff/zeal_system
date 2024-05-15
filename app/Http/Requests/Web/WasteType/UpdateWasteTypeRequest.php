<?php

namespace App\Http\Requests\Web\WasteType;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWasteTypeRequest extends FormRequest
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
            'name' => ['nullable', 'string'],
            'epa_waste_code' => ['nullable', 'string']
        ];
    }
}
