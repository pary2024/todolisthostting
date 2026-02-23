<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'due_at' => ['nullable', 'date', 'after_or_equal:now'],
            'priority' => ['nullable', 'integer', 'min:1', 'max:3'],
        ];
    }
}