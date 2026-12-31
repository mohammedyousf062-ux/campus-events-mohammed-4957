<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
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
        'event_date' => ['required', 'date', 'after_or_equal:today'],
        'seats' => ['required', 'integer', 'min:1'],
        'category_id' => ['required', 'exists:categories,id'],
    ];
}
}
