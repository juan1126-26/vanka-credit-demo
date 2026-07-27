<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApproveCreditApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'approved_amount' => ['required', 'integer', 'min:1000000'],
            'approved_term_months' => ['required', 'integer', 'between:6,48'],
            'approved_monthly_rate' => ['required', 'numeric', 'min:0.01', 'max:99.99'],
            'analyst_note' => ['required', 'string', 'max:2000'],
        ];
    }
}
