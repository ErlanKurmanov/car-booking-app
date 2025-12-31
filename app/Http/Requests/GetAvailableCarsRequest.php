<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetAvailableCarsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'start_time' => ['required', 'date', 'after:now'],
            'end_time'   => ['required', 'date', 'after:start_time'],
            'model'      => ['nullable', 'string', 'max:255'],
            'category_id'=> ['nullable', 'integer', 'exists:comfort_categories,id'],
        ];
    }
}
