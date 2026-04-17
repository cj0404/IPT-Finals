<?php

namespace App\Observers;

use App\Jobs\SendAppointmentConfirmationJob;
use App\Jobs\SendAppointmentStatusUpdateJob;
use App\Models\Appointment;

class AppointmentObserver
{
    public bool $afterCommit = true;

    public function created(Appointment $appointment): void
    {
        SendAppointmentConfirmationJob::dispatch($appointment);
    }

    public function updated(Appointment $appointment): void
    {
        if ($appointment->wasChanged(['status', 'scheduled_at', 'status_notes'])) {
            SendAppointmentStatusUpdateJob::dispatch($appointment);
        }
    }
}
