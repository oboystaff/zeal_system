<?php

namespace App\Http\Requests\Web\Driver;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateDriverRequest extends FormRequest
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
            'name' => ['required', 'string'],
            'phone' => ['required', 'string', Rule::unique('drivers', 'phone')],
            'license_number' => ['required', 'string', Rule::unique('drivers', 'license_number')],
            'license_category' => ['required', 'string']
        ];
    }
}
