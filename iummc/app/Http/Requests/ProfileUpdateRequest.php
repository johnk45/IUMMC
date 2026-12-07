<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // User account fields
            'name'          => ['required', 'string', 'max:255'],
            'full_name'     => ['sometimes', 'required', 'string', 'max:255'],
            'email'         => [
                'required', 'string', 'lowercase', 'email', 'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'phone'         => ['nullable', 'string', 'max:20'],

            // Profile fields
            'bio'                   => ['nullable', 'string', 'max:1000'],
            'course'                => ['nullable', 'string', 'max:255'],
            'year_of_study'         => ['nullable', 'integer', 'min:1', 'max:7'],
            'location'              => ['nullable', 'string', 'max:255'],
            'ministry_focus'        => ['nullable', 'string', 'max:100'],
            'availability'          => ['nullable', 'in:available,busy,on_mission,not_available'],
            'languages'             => ['nullable', 'array'],
            'languages.*'           => ['string', 'max:50'],
            'interests'             => ['nullable', 'array'],
            'interests.*'           => ['string', 'max:50'],
            'certifications'        => ['nullable', 'string', 'max:1000'],
            'missionary_experience' => ['nullable', 'string', 'max:2000'],
            'gender'                => ['nullable', 'in:male,female,prefer_not_to_say'],
        ];
    }
}