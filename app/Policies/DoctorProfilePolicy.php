<?php

namespace App\Policies;

use App\Models\DoctorProfile;
use App\Models\User;

class DoctorProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isDoctor() || $user->isPatient();
    }

    public function view(User $user, DoctorProfile $doctorProfile): bool
    {
        return $user->isAdmin()
            || $user->isPatient()
            || $doctorProfile->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, DoctorProfile $doctorProfile): bool
    {
        return $user->isAdmin() || $doctorProfile->user_id === $user->id;
    }

    public function delete(User $user, DoctorProfile $doctorProfile): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, DoctorProfile $doctorProfile): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, DoctorProfile $doctorProfile): bool
    {
        return $user->isAdmin();
    }
}
