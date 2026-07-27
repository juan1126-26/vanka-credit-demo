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
            'document_number' => ['required_if:person_type,natural', 'nullable', 'string', 'max:50'],
            'nit' => ['required_if:person_type,legal', 'nullable', 'string', 'max:50'],
            'first_names' => ['required_if:person_type,natural', 'nullable', 'string', 'max:255', 'exclude_unless:person_type,natural'],
            'last_names' => ['required_if:person_type,natural', 'nullable', 'string', 'max:255', 'exclude_unless:person_type,natural'],
            'birth_date' => ['required_if:person_type,natural', 'nullable', 'date', 'before_or_equal:today', 'exclude_unless:person_type,natural'],
            'business_name' => ['required_if:person_type,legal', 'nullable', 'string', 'max:255', 'exclude_unless:person_type,legal'],
            'phone' => ['required', 'string', 'max:40'],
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
}
