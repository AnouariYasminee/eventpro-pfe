<?php

namespace App\Http\Requests\Provider;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'category_id'         => ['required', 'exists:categories,id'],
            'title'               => ['required', 'string', 'max:255'],
            'description'         => ['required', 'string', 'max:3000'],
            'price'               => ['nullable', 'numeric', 'min:0'],
            'pricing_type'        => ['required', 'in:fixed,hourly,package,on_request'],
            'duration_hours'      => ['nullable', 'integer', 'min:1'],
            'max_guests'          => ['nullable', 'integer', 'min:1'],
            'cancellation_policy' => ['nullable', 'string', 'max:1000'],
            'gallery.*'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_active'           => ['boolean'],
            'tags'                => ['nullable', 'string'],
        ];
    }
}