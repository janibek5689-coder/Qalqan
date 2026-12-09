<?php

namespace App\Http\Requests;

use App\Models\Question;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'text' => ['required', 'string', 'min:10', 'max:255'],
            'scale' => ['required', Rule::in(array_keys(Question::SCALES))],
            'reverse' => ['nullable', 'boolean'],
            'critical' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['text' => 'сұрақ мәтіні', 'scale' => 'шкала'];
    }
}
