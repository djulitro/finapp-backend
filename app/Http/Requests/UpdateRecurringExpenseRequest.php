<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRecurringExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'       => ['required', 'string', 'max:255'],
            'amount'     => ['required', 'numeric', 'min:0.01'],
            'type'       => ['required', Rule::in(['needs', 'wants_fixed'])],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date'   => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'is_active'  => ['sometimes', 'boolean'],
        ];
    }
}
