<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        // The 'admin' middleware already checked this; kept here as a second guard.
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            // An admin can only switch between these two. "pending" is set by the system
            // (email not verified yet), not by hand.
            'status' => ['required', 'in:active,suspended'],
        ];
    }
}
