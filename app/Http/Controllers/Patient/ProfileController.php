<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Concerns\HandlesProfilePhotoUpload;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePatientProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    use HandlesProfilePhotoUpload;

    public function edit(Request $request): Response
    {
        $patientProfile = $request->user()->patientProfile()->with('user')->firstOrFail();
        $this->authorize('update', $patientProfile);

        return Inertia::render('patient/Profile/Edit', [
            'patient' => [
                'id' => $patientProfile->id,
                'name' => $patientProfile->user?->name,
                'email' => $patientProfile->user?->email,
                'phone' => $patientProfile->phone,
                'date_of_birth' => $patientProfile->date_of_birth?->toDateString(),
                'gender' => $patientProfile->gender,
                'address' => $patientProfile->address,
                'emergency_contact_name' => $patientProfile->emergency_contact_name,
                'emergency_contact_phone' => $patientProfile->emergency_contact_phone,
                'profile_photo_url' => $patientProfile->profile_photo_url,
            ],
        ]);
    }

    public function update(UpdatePatientProfileRequest $request): RedirectResponse
    {
        $patientProfile = $request->user()->patientProfile()->firstOrFail();
        $this->authorize('update', $patientProfile);

        $validated = $request->validated();

        $patientProfile->user()->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => empty($validated['password']) ? $patientProfile->user->password : Hash::make($validated['password']),
        ]);

        $patientProfile->update([
            'phone' => $validated['phone'] ?? null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'address' => $validated['address'] ?? null,
            'emergency_contact_name' => $validated['emergency_contact_name'] ?? null,
            'emergency_contact_phone' => $validated['emergency_contact_phone'] ?? null,
            'profile_photo_path' => $this->storeProfilePhoto(
                $request->file('profile_photo'),
                $patientProfile->profile_photo_path,
                'profiles/patients'
            ),
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }
}
