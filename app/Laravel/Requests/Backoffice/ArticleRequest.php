<?php

namespace App\Laravel\Requests\Backoffice;

use App\Laravel\Requests\RequestManager;

class ArticleRequest extends RequestManager
{
    public function rules()
    {
        $rules = [
            'name' => 'required|string|min:2|max:255',
            'description' => 'required|string|min:2',
            'image' => 'required|image|mimes:jpeg,jpg,png|max:5000',
        ];

        if ($this->route('id') !== null) {
            $rules['image'] = 'nullable|image|mimes:jpeg,jpg,png|max:5000';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'Article title is required.',
            'name.min' => 'Article title must be at least 2 characters.',
            'name.max' => 'Article title must not exceed 255 characters.',

            'description.required' => 'Article description is required.',
            'description.min' => 'Article description must be at least 2 characters.',

            'image.required' => 'Article image is required.',
            'image.image' => 'The uploaded file must be an image.',
            'image.mimes' => 'Only JPEG, JPG, and PNG images are allowed.',
            'image.max' => 'Image size must not exceed 5MB.',
        ];
    }
}