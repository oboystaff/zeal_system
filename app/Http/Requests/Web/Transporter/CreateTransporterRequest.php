<?php

namespace App\Http\Requests\Web\Transporter;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateTransporterRequest extends FormRequest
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
            'phone' => ['required', 'string', Rule::unique('transporters', 'phone')],
            'email' => ['required', 'string', Rule::unique('transporters', 'email')],
            'contact_person_name' => ['nullable', 'string'],
            'contact_person_phone' => ['nullable', 'string']
        ];
    }
}
