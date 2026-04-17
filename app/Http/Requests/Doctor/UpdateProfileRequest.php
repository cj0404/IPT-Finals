<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isDoctor() === true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user()?->id)],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'specialty' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'room' => ['nullable', 'string', 'max:50'],
            'biography' => ['nullable', 'string', 'max:1500'],
            'consultation_fee' => ['nullable', 'numeric', 'min:0'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
