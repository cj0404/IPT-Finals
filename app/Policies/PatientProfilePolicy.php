<?php

namespace App\Policies;

use App\Models\PatientProfile;
use App\Models\User;

class PatientProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, PatientProfile $patientProfile): bool
    {
        return $user->isAdmin() || $patientProfile->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, PatientProfile $patientProfile): bool
    {
        return $user->isAdmin() || $patientProfile->user_id === $user->id;
    }

    public function delete(User $user, PatientProfile $patientProfile): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, PatientProfile $patientProfile): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, PatientProfile $patientProfile): bool
    {
        return $user->isAdmin();
    }
}
