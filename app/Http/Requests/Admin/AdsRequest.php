<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AdsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'type' => 'required',
            'image' => 'required_without:video_url|image|mimes:jpg,png,jpeg|max:10240',
            'video_url' => 'required_without:image|file|mimetypes:video/mp4|max:15360',
            'video_duration' => 'nullable',
            'status' => 'nullable',
            'is_skippable' => 'nullable',
            'description' => 'nullable'
        ];
    }
}
