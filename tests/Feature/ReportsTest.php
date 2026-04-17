<?php

use App\Enums\UserRole;
use App\Models\Appointment;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('renders the admin report page', function (): void {
    $admin = User::factory()->admin()->create();
    Appointment::factory()->count(3)->create();

    actingAs($admin)
        ->get(route('admin.reports.index'))
        ->assertOk();
});

it('downloads the report as a pdf', function (): void {
    $admin = User::factory()->admin()->create();
    Appointment::factory()->count(2)->create();

    $response = actingAs($admin)->get(route('admin.reports.export'));

    $response->assertOk();
    expect($response->headers->get('content-type'))->toContain('application/pdf');
});
