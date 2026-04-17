<?php

use App\Enums\UserRole;
use App\Models\User;

use function Pest\Laravel\assertAuthenticated;
use function Pest\Laravel\post;

it('registers a patient account with a patient profile', function (): void {
    post(route('register'), [
        'name' => 'Jane Patient',
        'email' => 'jane@example.com',
        'phone' => '1234567',
        'date_of_birth' => '1995-05-05',
        'gender' => 'female',
        'address' => '123 Main St',
        'emergency_contact_name' => 'John Patient',
        'emergency_contact_phone' => '7654321',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('dashboard'));

    assertAuthenticated();

    $user = User::where('email', 'jane@example.com')->firstOrFail();

    expect($user->role)->toBe(UserRole::Patient)
        ->and($user->patientProfile)->not->toBeNull()
        ->and($user->patientProfile->phone)->toBe('1234567');
});
