<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Lowercase the email first so "Juan@GordonCollege.edu.ph" also passes.
    protected function prepareForValidation(): void
    {
        if (is_string($this->email)) {
            $this->merge(['email' => strtolower(trim($this->email))]);
        }
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'user_type' => ['required', 'in:student,faculty,vendor'],
            'email' => [
                'required',
                'string',
                'email',
                'max:190',
                'ends_with:@gordoncollege.edu.ph', // school emails only
                'unique:'.User::class,
            ],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];
    }

    public function messages(): array
    {
        return [
            'email.ends_with' => 'Please use your Gordon College email (@gordoncollege.edu.ph).',
        ];
    }
}
