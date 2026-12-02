<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;
use Illuminate\Validation\Rule;

class UserRequest extends ApiRequestManager
{
    public function rules()
    {
        $id = $this->route('id');

        $rules = [
            'first_name' => ['required', 'between:2,100', 'regex:/^[A-Za-z0-9\s]+$/'],
            'last_name' => ['required', 'between:2,100', 'regex:/^[A-Za-z0-9\s]+$/'],
            'email' => [
                'required',
                'email:rfc,strict',
                Rule::unique('users', 'email')->ignore($id),
            ],
        ];

        if ($id === null) {
            $rules['password'] = ['required','between:6,20','password_format','confirmed',
            ];
        } else {
            $rules['password'] = ['nullable','between:6,20','password_format','confirmed',];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'first_name.required' => 'First name is required.',
            'first_name.between' => 'First name must be between 2 and 100 characters.',
            'last_name.required' => 'Last name is required.',
            'last_name.between' => 'Last name must be between 2 and 100 characters.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'password.required' => 'Password is required.',
            'password.between' => 'Password must be between 6 and 20 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}