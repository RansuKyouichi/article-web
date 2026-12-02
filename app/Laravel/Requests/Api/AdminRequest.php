<?php namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;
use Illuminate\Validation\Rule;

class AdminRequest extends ApiRequestManager
{
    public function rules()
    {
        $id = $this->route('id');

        $rules = [
            'first_name' => ['required','between:2,100','regex:/^[A-Za-z0-9\s]+$/',],
            'last_name' => ['required','between:2,100','regex:/^[A-Za-z0-9\s]+$/',],
            'email' => ['required','email:rfc,strict',Rule::unique('admins', 'email')->ignore($id),],
        ];

        if ($id === null) {
            $rules['password'] = ['required','between:8,20','password_format','confirmed',];
        } else {
            $rules['password'] = ['nullable','between:8,20','password_format','confirmed',];

            $rules['is_active'] = 'sometimes|boolean';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'required' => 'Field is required.',
            'regex' => 'Invalid data.',
            'first_name.between' => 'First name should be between 2 to 100 characters.',
            'last_name.between' => 'Last name should be between 2 to 100 characters.',
            'email.email' => 'Invalid email address.',
            'email.unique' => 'Email address is already used.',
            'password.between' => 'Password should be between 8 to 20 characters.',
            'password_format' => 'Password must be 8-20 characters long, contain at least one uppercase letter, and at least one special character.',
            'password.confirmed' => 'Password mismatch.',
            'is_active.boolean' => 'Invalid account status.',
        ];
    }
}