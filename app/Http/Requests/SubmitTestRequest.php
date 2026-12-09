<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Сауалнама жауаптарын тексеру: тесттің ӘР сұрағына 1–5 жауап болуы міндетті
class SubmitTestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->route('test')->is_active;
    }

    public function rules(): array
    {
        $rules = ['answers' => ['required', 'array']];
        foreach ($this->route('test')->questions as $question) {
            $rules['answers.'.$question->id] = ['required', 'integer', 'between:1,5'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'answers.required' => 'Сұрақтарға жауап беріңіз.',
            'answers.*.required' => 'Барлық сұраққа жауап беру міндетті.',
            'answers.*.between' => 'Жауап 1-ден 5-ке дейін болуы керек.',
        ];
    }
}
