<?php

namespace App\Policies;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isDoctor() || $user->isPatient();
    }

    public function view(User $user, Appointment $appointment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isDoctor()) {
            return $appointment->doctor?->user_id === $user->id;
        }

        return $appointment->patient?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isPatient();
    }

    public function update(User $user, Appointment $appointment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isDoctor()) {
            return $appointment->doctor?->user_id === $user->id;
        }

        return $appointment->patient?->user_id === $user->id
            && in_array($appointment->status, [
                AppointmentStatus::Pending,
                AppointmentStatus::Confirmed,
                AppointmentStatus::Rescheduled,
            ], true);
    }

    public function delete(User $user, Appointment $appointment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isPatient()
            && $appointment->patient?->user_id === $user->id
            && $appointment->status === AppointmentStatus::Pending;
    }

    public function restore(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin();
    }

    public function manageStatus(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin() || ($user->isDoctor() && $appointment->doctor?->user_id === $user->id);
    }
}
