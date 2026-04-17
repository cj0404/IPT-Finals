<?php

namespace App\Http\Requests\Patient;

use App\Enums\AppointmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'scheduled_at' => ['nullable', 'date'],
            'reason' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1500'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:180'],
            'status' => ['nullable', Rule::in([
                AppointmentStatus::Cancelled->value,
                AppointmentStatus::Rescheduled->value,
            ])],
            'status_notes' => ['nullable', 'string', 'max:1500'],
        ];
    }
}
