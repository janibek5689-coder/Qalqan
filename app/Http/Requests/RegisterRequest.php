<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'rank' => ['required', 'string', 'max:60'],
            'unit_id' => ['required', 'exists:units,id'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'аты-жөні', 'rank' => 'әскери атағы', 'unit_id' => 'бөлімше', 'password' => 'құпия сөз'];
    }
}
