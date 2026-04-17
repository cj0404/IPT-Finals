<?php

namespace App\Http\Requests\Doctor;

use App\Enums\AppointmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(AppointmentStatus::class)],
            'scheduled_at' => ['nullable', 'date'],
            'status_notes' => ['nullable', 'string', 'max:1500'],
            'internal_notes' => ['nullable', 'string', 'max:1500'],
        ];
    }
}
