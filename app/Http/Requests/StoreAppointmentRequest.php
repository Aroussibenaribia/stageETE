<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'availability_id' => ['required', 'exists:lawyer_availabilities,id', function ($attribute, $value, $fail) {
                $availability = \App\Models\LawyerAvailability::find($value);
                if ($availability && $availability->is_booked) {
                    $fail('Ce créneau n\'est plus disponible.');
                }
            }],
        ];

        // Only require guest information if user is not authenticated
        if (!auth()->check()) {
            $rules['guest_name'] = ['required', 'string', 'max:255'];
            $rules['guest_email'] = ['required', 'email', 'max:255'];
            $rules['guest_phone'] = ['nullable', 'string', 'max:20'];
        }

        return $rules;
    }
}
