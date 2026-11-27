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
        // Agreed rule: students and faculty must use the school email.
        // Outside vendors may use any email (they are approved by an admin instead).
        $isVendor = $this->input('user_type') === 'vendor';

        return [
            'first_name' => ['required', 'string', 'max:20'],
            'last_name' => ['required', 'string', 'max:20'],
            'user_type' => ['required', 'in:student,faculty,vendor'],
            'email' => array_values(array_filter([
                'required',
                'string',
                'email',
                'max:190',
                $isVendor ? 'doesnt_end_with:@gordoncollege.edu.ph' : 'ends_with:@gordoncollege.edu.ph',
                'unique:'.User::class,
            ])),
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.max' => 'First name must not exceed 20 characters.',
            'last_name.max' => 'Last name must not exceed 20 characters.',
            'email.ends_with' => 'Please use your Gordon College email (@gordoncollege.edu.ph). Outside partner vendors can choose "Partner Vendor".',
            'email.doesnt_end_with' => 'Gordon College (@gordoncollege.edu.ph) accounts cannot register as a Partner Vendor. Please register as a Student or Faculty, or use a personal/business email.',
        ];
    }
}
