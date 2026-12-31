<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:100'],
            'event_date' => ['required', 'date'],
            'seats' => ['required', 'integer', 'min:1'],
            'category_id' => ['required', 'exists:categories,id'],
        ];
    }
}