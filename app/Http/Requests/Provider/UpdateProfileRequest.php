<?php

namespace App\Http\Requests\Provider;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:255'],
            'business_name' => ['required', 'string', 'max:255'],
            'phone'         => ['nullable', 'string', 'max:20'],
            'bio'           => ['nullable', 'string', 'max:2000'],
            'city'          => ['nullable', 'string', 'max:100'],
            'address'       => ['nullable', 'string', 'max:500'],
            'website'       => ['nullable', 'url', 'max:255'],
            'avatar'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'social_links'  => ['nullable', 'array'],
            'social_links.instagram' => ['nullable', 'url'],
            'social_links.facebook'  => ['nullable', 'url'],
            'social_links.tiktok'    => ['nullable', 'url'],
            'documents.*'   => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }
}