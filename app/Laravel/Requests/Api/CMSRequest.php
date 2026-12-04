<?php namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class CMSRequest extends ApiRequestManager
{
    public function rules()
    {
        return [
            // 'code' => 'required|in:home,about,contact',
            // 'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            // 'code.required' => 'Page code is required.',
            // 'code.in' => 'Invalid CMS page code.',

            // 'title.required' => 'Page title is required.',
            // 'title.string' => 'Page title must be a string.',
            // 'title.max' => 'Page title must not exceed 255 characters.',

            // 'content.required' => 'CMS content is required.',
            'content.string' => 'Page content must be a string.',
        ];
    }
}