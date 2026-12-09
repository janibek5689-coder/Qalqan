<?php

namespace App\Http\Requests;

use App\Models\Question;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'summary' => ['required', 'string', 'min:10', 'max:300'],
            'body' => ['required', 'string', 'min:20', 'max:10000'],
            'scale' => ['nullable', Rule::in(array_keys(Question::SCALES))],
            'read_minutes' => ['required', 'integer', 'min:1', 'max:60'],
            'image' => [$this->isMethod('post') ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['category_id' => 'санат', 'title' => 'тақырып', 'summary' => 'қысқаша сипаттама', 'body' => 'мәтін',
            'scale' => 'шкала', 'read_minutes' => 'оқу уақыты', 'image' => 'сурет'];
    }
}
