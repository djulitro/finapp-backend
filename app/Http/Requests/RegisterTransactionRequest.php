<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'week_id'     => ['required', 'uuid', 'exists:weeks,id'],
            'amount'      => ['required', 'numeric', 'min:0.01'],
            'description' => ['required', 'string', 'max:255'],
            'date'        => ['required', 'date_format:Y-m-d'],
            'category'    => ['nullable', 'string', 'max:100'],
        ];
    }
}
