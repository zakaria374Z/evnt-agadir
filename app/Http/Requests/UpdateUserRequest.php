<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255',
                             Rule::unique(User::class)->ignore($this->route('user'))],
            'role'       => ['required', Rule::enum(UserRole::class)],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}