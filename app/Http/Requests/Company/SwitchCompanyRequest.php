<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class SwitchCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_id' => ['required', 'integer']
        ];
    }

    public function messages(): array
    {
        return [
            'company_id.required'   =>  'La compañía es requerida.',
            'company_id.integer'    =>  'La compañía es inválida.'
        ];
    }
}