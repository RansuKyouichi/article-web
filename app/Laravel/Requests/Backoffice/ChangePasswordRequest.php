<?php

namespace App\Laravel\Requests\Backoffice;

use App\Laravel\Requests\RequestManager;

class ChangePasswordRequest extends RequestManager
{
    public function rules()
    {
        return [
            'current_password' => 'required|current_password:admin',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    public function messages()
    {
        return [
            'current_password.required' => 'Current password is required.',
            'current_password.current_password' => 'Your current password is incorrect.',

            'password.required' => 'New password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}