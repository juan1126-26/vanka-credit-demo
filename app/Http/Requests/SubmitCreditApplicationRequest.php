<?php

namespace App\Http\Requests;

use App\Enums\PersonType;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SubmitCreditApplicationRequest extends FormRequest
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
            'first_names' => ['required_if:person_type,natural', 'nullable', 'string', 'max:255', 'exclude_unless:person_type,natural'],
            'last_names' => ['required_if:person_type,natural', 'nullable', 'string', 'max:255', 'exclude_unless:person_type,natural'],
            'birth_date' => ['required_if:person_type,natural', 'nullable', 'date', 'before_or_equal:today', 'exclude_unless:person_type,natural'],
            'business_name' => ['required_if:person_type,legal', 'nullable', 'string', 'max:255', 'exclude_unless:person_type,legal'],
            'phone' => ['required', 'digits_between:7,15'],
            'requested_amount' => ['required', 'integer', 'min:1000000'],
            'term_months' => ['required', 'integer', 'between:6,48'],
            'credit_purpose' => ['required', 'string', 'max:2000'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $personType = $this->input('person_type');
                $amount = (int) $this->input('requested_amount');

                if ($personType === PersonType::Natural->value && $amount > 20000000) {
                    $validator->errors()->add('requested_amount', 'El monto maximo para persona natural es $20.000.000 COP.');
                }

                if ($personType === PersonType::Legal->value && $amount > 80000000) {
                    $validator->errors()->add('requested_amount', 'El monto maximo para persona juridica es $80.000.000 COP.');
                }

                if ($personType === PersonType::Natural->value && $this->filled('birth_date') && strtotime((string) $this->input('birth_date')) !== false) {
                    $birthDate = CarbonImmutable::parse($this->input('birth_date'))->startOfDay();
                    $isAdult = now()->startOfDay()->subYears(18)->greaterThanOrEqualTo($birthDate);

                    if (! $isAdult) {
                        $validator->errors()->add('birth_date', 'La persona natural debe tener minimo 18 anos.');
                    }
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'person_type.required' => 'Selecciona el tipo de solicitante.',
            'email.required' => 'El correo electronico es obligatorio.',
            'email.email' => 'Ingresa un correo electronico valido.',
            'document_number.required_if' => 'El numero de documento es obligatorio.',
            'document_number.digits_between' => 'El numero de documento debe contener solo numeros, entre 5 y 20 digitos.',
            'nit.required_if' => 'El NIT es obligatorio.',
            'nit.digits_between' => 'El NIT debe contener solo numeros, entre 5 y 20 digitos.',
            'first_names.required_if' => 'Los nombres son obligatorios.',
            'last_names.required_if' => 'Los apellidos son obligatorios.',
            'birth_date.required_if' => 'La fecha de nacimiento es obligatoria.',
            'birth_date.date' => 'Ingresa una fecha de nacimiento valida.',
            'birth_date.before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
            'business_name.required_if' => 'La razon social es obligatoria.',
            'phone.required' => 'El telefono es obligatorio.',
            'phone.digits_between' => 'El telefono debe contener solo numeros, entre 7 y 15 digitos.',
            'requested_amount.required' => 'El monto solicitado es obligatorio.',
            'requested_amount.integer' => 'El monto solicitado debe ser un numero entero.',
            'requested_amount.min' => 'El monto minimo es $1.000.000 COP.',
            'term_months.required' => 'El plazo es obligatorio.',
            'term_months.integer' => 'El plazo debe ser un numero entero.',
            'term_months.between' => 'El plazo debe estar entre 6 y 48 meses.',
            'credit_purpose.required' => 'El destino del credito es obligatorio.',
            'credit_purpose.max' => 'El destino del credito no puede superar 2000 caracteres.',
        ];
    }
}
