<?php

namespace App\Http\Controllers\Concerns;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Carbon\Carbon;

trait InteractsWithAppointmentStatus
{
    protected function applyStatusMetadata(array $data, ?Appointment $appointment = null): array
    {
        $status = $data['status'] ?? $appointment?->status?->value ?? AppointmentStatus::Pending->value;
        $scheduledChanged = false;

        if ($appointment && array_key_exists('scheduled_at', $data)) {
            $scheduledChanged = optional($appointment->scheduled_at)?->toDateTimeString() !== Carbon::parse($data['scheduled_at'])->toDateTimeString();

            if ($scheduledChanged && ! array_key_exists('status', $data)) {
                $status = AppointmentStatus::Rescheduled->value;
                $data['status'] = $status;
            }
        }

        if ($status === AppointmentStatus::Confirmed->value) {
            $data['confirmed_at'] ??= $appointment?->confirmed_at ?? now();
        }

        if ($status === AppointmentStatus::Completed->value) {
            $data['completed_at'] = now();
        }

        if ($status === AppointmentStatus::Cancelled->value) {
            $data['cancelled_at'] = now();
        }

        if ($status === AppointmentStatus::Rescheduled->value || $scheduledChanged) {
            $data['rescheduled_at'] = now();
        }

        return $data;
    }
}
