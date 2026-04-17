<?php

namespace Database\Seeders;

use App\Enums\AppointmentStatus;
use App\Enums\UserRole;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\DoctorSchedule;
use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Clinic Administrator',
            'email' => 'admin@clinic.test',
            'role' => UserRole::Admin,
            'password' => Hash::make('password'),
        ]);

        $doctors = DoctorProfile::factory()
            ->count(3)
            ->create()
            ->each(function (DoctorProfile $doctor): void {
                DoctorSchedule::factory()->count(3)->create([
                    'doctor_profile_id' => $doctor->id,
                ]);
            });

        $patients = PatientProfile::factory()->count(8)->create();

        Appointment::factory()->count(16)->create([
            'doctor_profile_id' => fn () => $doctors->random()->id,
            'patient_profile_id' => fn () => $patients->random()->id,
        ]);

        Appointment::factory()->create([
            'doctor_profile_id' => $doctors->first()->id,
            'patient_profile_id' => $patients->first()->id,
            'status' => AppointmentStatus::Pending,
            'reason' => 'Initial consultation',
            'scheduled_at' => now()->addDays(2)->setTime(10, 0),
        ]);
    }
}
