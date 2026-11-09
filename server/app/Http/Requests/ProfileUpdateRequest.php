<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:190',
                'ends_with:@gordoncollege.edu.ph', // same school-email rule as registration
                // Passing the model (not ->id) makes Laravel use its primary key, user_id.
                Rule::unique(User::class)->ignore($this->user()),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'email.ends_with' => 'Please use your Gordon College email (@gordoncollege.edu.ph).',
        ];
    }
}
