<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Profile > Settings > General Information (PATCH /profile). Every field is a real users column.
 * Email is optional here (the settings page shows it read-only); when sent, the school-email rule applies.
 */
class ProfileUpdateRequest extends FormRequest
{
    /** Columns this form may change (never is_admin / status / user_type). */
    public const FIELDS = ['first_name', 'last_name', 'email', 'username', 'phone', 'student_id_number', 'year_level', 'department_id', 'campus_id', 'bio'];

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:20'],
            'last_name' => ['required', 'string', 'max:20'],
            'email' => [
                'sometimes',
                'required',
                'string',
                'lowercase',
                'email',
                'max:190',
                'ends_with:@gordoncollege.edu.ph', // same school-email rule as registration
                // Passing the model (not ->id) makes Laravel use its primary key, user_id.
                Rule::unique(User::class)->ignore($this->user()),
            ],
            'username' => ['nullable', 'string', 'min:3', 'max:20', 'alpha_dash', Rule::unique(User::class)->ignore($this->user())],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\s-]{7,30}$/'],
            'student_id_number' => ['nullable', 'string', 'max:50', Rule::unique(User::class)->ignore($this->user())],
            'year_level' => ['nullable', 'integer', 'min:1', 'max:5'],
            'department_id' => ['nullable', 'integer', 'exists:departments,department_id'],
            'campus_id' => ['nullable', 'integer', 'exists:campuses,campus_id'],
            'bio' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.max' => 'First name must not exceed 20 characters.',
            'last_name.max' => 'Last name must not exceed 20 characters.',
            'email.ends_with' => 'Please use your Gordon College email (@gordoncollege.edu.ph).',
            'username.max' => 'Username must not exceed 20 characters.',
            'username.unique' => 'That username is taken.',
            'student_id_number.unique' => 'That student ID is already registered.',
            'phone.regex' => 'Use digits only, e.g. 0917 123 4567.',
            'bio.max' => 'Bio must not exceed 20 characters.',
        ];
    }

    /** Empty text boxes are saved as NULL (username and student ID are UNIQUE: "" would clash). */
    protected function prepareForValidation(): void
    {
        foreach (['username', 'phone', 'student_id_number', 'bio'] as $key) {
            if ($this->has($key) && trim((string) $this->input($key)) === '') {
                $this->merge([$key => null]);
            }
        }
    }
}
