<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150', Rule::unique('units', 'name')->ignore($this->route('unit')?->id)],
            'commander' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'бөлімше атауы', 'commander' => 'командир'];
    }
}
