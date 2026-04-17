<?php

namespace Database\Factories;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\PatientProfile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'doctor_profile_id' => DoctorProfile::factory(),
            'patient_profile_id' => PatientProfile::factory(),
            'reference_code' => (string) Str::ulid(),
            'scheduled_at' => fake()->dateTimeBetween('-1 week', '+1 month'),
            'duration_minutes' => fake()->randomElement([30, 45, 60]),
            'status' => fake()->randomElement([
                AppointmentStatus::Pending,
                AppointmentStatus::Confirmed,
                AppointmentStatus::Completed,
            ]),
            'reason' => fake()->sentence(4),
            'notes' => fake()->optional()->sentence(),
            'internal_notes' => fake()->optional()->sentence(),
            'status_notes' => fake()->optional()->sentence(),
        ];
    }
}
