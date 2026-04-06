<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateCycleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'income'      => ['required', 'numeric', 'min:0.01'],
            'income_date' => ['required', 'date_format:Y-m-d'],
            'notes'       => ['nullable', 'string', 'max:500'],
        ];
    }
}
