<?php

namespace App\Http\Requests;

use App\Models\DoctorProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UpdateDoctorProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        /** @var DoctorProfile|null $doctorProfile */
        $doctorProfile = $this->route('doctorProfile');
        $userId = $doctorProfile?->user_id ?? $this->user()?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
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
