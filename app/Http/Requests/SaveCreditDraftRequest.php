<?php

namespace App\Http\Requests;

use App\Enums\PersonType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCreditDraftRequest extends FormRequest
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
            'first_names' => ['nullable', 'string', 'max:255', 'exclude_unless:person_type,natural'],
            'last_names' => ['nullable', 'string', 'max:255', 'exclude_unless:person_type,natural'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today', 'exclude_unless:person_type,natural'],
            'business_name' => ['nullable', 'string', 'max:255', 'exclude_unless:person_type,legal'],
            'phone' => ['nullable', 'string', 'max:40'],
            'requested_amount' => ['nullable', 'integer', 'min:0'],
            'term_months' => ['nullable', 'integer', 'min:1', 'max:120'],
            'credit_purpose' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
