<?php

namespace App\Http\Requests\CompanyRep;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyRepRequest extends FormRequest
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
            'name' => ['nullable', 'string'],
            'phone' => ['nullable', 'string'],
            'signature' => ['nullable', 'mimes:jpeg,jpg,png,gif']
        ];
    }
}
