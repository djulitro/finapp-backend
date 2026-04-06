<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterSavingsTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'amount'      => ['required', 'numeric', 'min:0.01'],
            'type'        => ['required', Rule::in(['deposit', 'withdrawal'])],
            'date'        => ['required', 'date_format:Y-m-d'],
            'reason'      => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'cycle_id'    => ['nullable', 'uuid', 'exists:cycles,id'],
        ];
    }
}
