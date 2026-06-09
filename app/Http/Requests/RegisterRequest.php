<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'email'      => ['required_without:phone', 'nullable', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone'      => ['required_without:email', 'nullable', 'string', 'max:20', Rule::unique('users', 'phone')],
            'password'   => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
