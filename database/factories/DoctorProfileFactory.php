<?php

namespace Database\Factories;

use App\Models\DoctorProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DoctorProfile>
 */
class DoctorProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->doctor(),
            'specialty' => fake()->randomElement([
                'Cardiology',
                'Dermatology',
                'Family Medicine',
                'Internal Medicine',
                'Pediatrics',
            ]),
            'phone' => fake()->phoneNumber(),
            'room' => 'Room '.fake()->numberBetween(101, 110),
            'biography' => fake()->paragraph(),
            'consultation_fee' => fake()->randomFloat(2, 25, 100),
        ];
    }
}
