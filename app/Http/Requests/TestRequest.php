<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'questions' => ['required', 'array', 'min:3'],
            'questions.*' => ['integer', 'exists:questions,id'],
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'атауы', 'description' => 'сипаттамасы', 'questions' => 'сұрақтар'];
    }
}
