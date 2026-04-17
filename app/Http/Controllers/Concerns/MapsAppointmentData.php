<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Appointment;
use App\Services\QrCodeService;

trait MapsAppointmentData
{
    protected function appointmentData(Appointment $appointment, bool $includeQr = false): array
    {
        $appointment->loadMissing(['doctor.user', 'patient.user']);

        return [
            'id' => $appointment->id,
            'reference_code' => $appointment->reference_code,
            'status' => $appointment->status->value,
            'status_label' => $appointment->status->label(),
            'scheduled_at' => $appointment->scheduled_at?->toDateTimeString(),
            'scheduled_at_human' => $appointment->scheduled_at?->format('M d, Y h:i A'),
            'duration_minutes' => $appointment->duration_minutes,
            'reason' => $appointment->reason,
            'notes' => $appointment->notes,
            'internal_notes' => $appointment->internal_notes,
            'status_notes' => $appointment->status_notes,
            'confirmed_at' => $appointment->confirmed_at?->toDateTimeString(),
            'completed_at' => $appointment->completed_at?->toDateTimeString(),
            'cancelled_at' => $appointment->cancelled_at?->toDateTimeString(),
            'rescheduled_at' => $appointment->rescheduled_at?->toDateTimeString(),
            'detail_url' => route('appointments.portal.show', $appointment),
            'doctor' => [
                'id' => $appointment->doctor?->id,
                'name' => $appointment->doctor?->user?->name,
                'specialty' => $appointment->doctor?->specialty,
                'room' => $appointment->doctor?->room,
                'photo_url' => $appointment->doctor?->profile_photo_url,
            ],
            'patient' => [
                'id' => $appointment->patient?->id,
                'name' => $appointment->patient?->user?->name,
                'phone' => $appointment->patient?->phone,
                'photo_url' => $appointment->patient?->profile_photo_url,
            ],
            'qr_svg' => $includeQr ? app(QrCodeService::class)->svgForAppointment($appointment) : null,
        ];
    }
}
