<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'service_id'    => ['required', 'exists:services,id'],
            'event_date'    => ['required', 'date', 'after:today'],
            'event_time'    => ['required', 'string'],
            'event_address' => ['required', 'string', 'max:500'],
            'guest_count'   => ['nullable', 'integer', 'min:1', 'max:10000'],
            'notes'         => ['nullable', 'string', 'max:1000'],
            'payment_method'=> ['required', 'in:online,cash,face_to_face'],
        ];
    }

    public function messages(): array
    {
        return [
            'event_date.after' => 'Event date must be in the future.',
            'service_id.exists' => 'Selected service not found.',
        ];
    }
}