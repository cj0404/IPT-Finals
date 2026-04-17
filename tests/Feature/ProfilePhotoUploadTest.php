<?php

use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;

it('uploads a patient profile photo', function (): void {
    Storage::fake('public');

    $patient = User::factory()->patient()->create([
        'password' => Hash::make('password'),
    ]);

    $profile = PatientProfile::factory()->create([
        'user_id' => $patient->id,
        'profile_photo_path' => null,
    ]);

    actingAs($patient)
        ->put(route('patient.profile.update'), [
            'name' => $patient->name,
            'email' => $patient->email,
            'phone' => $profile->phone,
            'date_of_birth' => optional($profile->date_of_birth)->toDateString(),
            'gender' => $profile->gender,
            'address' => $profile->address,
            'emergency_contact_name' => $profile->emergency_contact_name,
            'emergency_contact_phone' => $profile->emergency_contact_phone,
            'profile_photo' => UploadedFile::fake()->image('avatar.jpg'),
        ])
        ->assertRedirect();

    $profile->refresh();

    expect($profile->profile_photo_path)->not->toBeNull();
    Storage::disk('public')->assertExists($profile->profile_photo_path);
});
