<?php

namespace App\Http\Requests;

use App\Enums\PersonType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LookupApplicationsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'person_type' => ['required', Rule::enum(PersonType::class)],
            'email' => ['required', 'email', 'max:255'],
            'document_number' => ['required_if:person_type,natural', 'nullable', 'string', 'max:50'],
            'nit' => ['required_if:person_type,legal', 'nullable', 'string', 'max:50'],
        ];
    }
}
