<?php

use App\Enums\AppointmentStatus;
use App\Jobs\SendAppointmentConfirmationJob;
use App\Jobs\SendAppointmentStatusUpdateJob;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Support\Facades\Queue;

it('dispatches a confirmation job when an appointment is created', function (): void {
    Queue::fake();

    $doctor = DoctorProfile::factory()->create();
    $patient = PatientProfile::factory()->create();

    Appointment::create([
        'doctor_profile_id' => $doctor->id,
        'patient_profile_id' => $patient->id,
        'scheduled_at' => now()->addDay(),
        'duration_minutes' => 30,
        'status' => AppointmentStatus::Pending,
        'reason' => 'Check-up',
    ]);

    Queue::assertPushed(SendAppointmentConfirmationJob::class);
});

it('dispatches a status update job when the appointment status changes', function (): void {
    Queue::fake();

    $appointment = Appointment::factory()->create([
        'status' => AppointmentStatus::Pending,
    ]);

    $appointment->update([
        'status' => AppointmentStatus::Confirmed,
        'status_notes' => 'Confirmed by doctor',
    ]);

    Queue::assertPushed(SendAppointmentStatusUpdateJob::class);
});
