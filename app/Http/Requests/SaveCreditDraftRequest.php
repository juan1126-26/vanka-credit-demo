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
            'document_number' => ['required_if:person_type,natural', 'nullable', 'digits_between:5,20'],
            'nit' => ['required_if:person_type,legal', 'nullable', 'digits_between:5,20'],
            'first_names' => ['nullable', 'string', 'max:255', 'exclude_unless:person_type,natural'],
            'last_names' => ['nullable', 'string', 'max:255', 'exclude_unless:person_type,natural'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today', 'exclude_unless:person_type,natural'],
            'business_name' => ['nullable', 'string', 'max:255', 'exclude_unless:person_type,legal'],
            'phone' => ['nullable', 'digits_between:7,15'],
            'requested_amount' => ['nullable', 'integer', 'min:0'],
            'term_months' => ['nullable', 'integer', 'min:1', 'max:120'],
            'credit_purpose' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'El correo electronico es obligatorio para autoguardar.',
            'email.email' => 'Ingresa un correo electronico valido.',
            'document_number.required_if' => 'El numero de documento es obligatorio para autoguardar.',
            'document_number.digits_between' => 'El numero de documento debe contener solo numeros, entre 5 y 20 digitos.',
            'nit.required_if' => 'El NIT es obligatorio para autoguardar.',
            'nit.digits_between' => 'El NIT debe contener solo numeros, entre 5 y 20 digitos.',
            'phone.digits_between' => 'El telefono debe contener solo numeros, entre 7 y 15 digitos.',
        ];
    }
}
