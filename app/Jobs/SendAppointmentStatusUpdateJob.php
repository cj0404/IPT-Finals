<?php

namespace App\Jobs;

use App\Mail\AppointmentStatusUpdatedMail;
use App\Models\Appointment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendAppointmentStatusUpdateJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Appointment $appointment) {}

    public function handle(): void
    {
        $this->appointment->loadMissing('patient.user', 'doctor.user');

        if ($this->appointment->patient?->user?->email) {
            Mail::to($this->appointment->patient->user->email)
                ->send(new AppointmentStatusUpdatedMail($this->appointment));
        }
    }
}
