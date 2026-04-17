<?php

use App\Enums\UserRole;
use App\Models\DoctorProfile;
use App\Models\PatientProfile;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('allows an admin to open the admin dashboard', function (): void {
    $admin = User::factory()->admin()->create();

    actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk();
});

it('blocks patients from the admin dashboard', function (): void {
    $patient = User::factory()->patient()->create();
    PatientProfile::factory()->create(['user_id' => $patient->id]);

    actingAs($patient)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

it('blocks doctors from patient appointment pages that are not theirs', function (): void {
    $doctor = User::factory()->doctor()->create();
    DoctorProfile::factory()->create(['user_id' => $doctor->id]);

    actingAs($doctor)
        ->get(route('patient.appointments.index'))
        ->assertForbidden();
});
