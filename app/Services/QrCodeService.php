<?php

namespace App\Services;

use App\Models\Appointment;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    public function appointmentDetailUrl(Appointment $appointment): string
    {
        return route('appointments.portal.show', $appointment);
    }

    public function svgForAppointment(Appointment $appointment, int $size = 160): string
    {
        return QrCode::format('svg')
            ->size($size)
            ->margin(1)
            ->generate($this->appointmentDetailUrl($appointment));
    }
}
