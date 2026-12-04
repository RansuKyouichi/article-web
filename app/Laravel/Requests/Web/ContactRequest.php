<?php

namespace App\Laravel\Requests\Web;

use App\Laravel\Requests\RequestManager;

class ContactRequest extends RequestManager
{
    public function rules()
    {
        return [
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|min:2|max:255',
            'message' => 'required|string|min:10|max:10000',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Your name must be at least 2 characters.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'subject.required' => 'Please enter a subject.',
            'message.required' => 'Please enter your message.',
            'message.min' => 'Your message must be at least 10 characters.',
            'message.max' => 'Your message must not exceed 10,000 characters.',
        ];
    }
}