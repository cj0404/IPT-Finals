<?php

namespace App\Http\Requests;

use App\Enums\AppointmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'doctor_profile_id' => ['required', 'exists:doctor_profiles,id'],
            'patient_profile_id' => ['nullable', Rule::requiredIf($this->user()?->isAdmin()), 'exists:patient_profiles,id'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:180'],
            'reason' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1500'],
            'status' => ['nullable', Rule::enum(AppointmentStatus::class)],
            'status_notes' => ['nullable', 'string', 'max:1500'],
            'internal_notes' => ['nullable', 'string', 'max:1500'],
        ];
    }
}
