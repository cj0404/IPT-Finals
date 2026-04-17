<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Concerns\HandlesProfilePhotoUpload;
use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\UpdateProfileRequest;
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
        $doctorProfile = $request->user()->doctorProfile()->with('user')->firstOrFail();
        $this->authorize('update', $doctorProfile);

        return Inertia::render('doctor/Profile/Edit', [
            'doctor' => [
                'id' => $doctorProfile->id,
                'name' => $doctorProfile->user?->name,
                'email' => $doctorProfile->user?->email,
                'specialty' => $doctorProfile->specialty,
                'phone' => $doctorProfile->phone,
                'room' => $doctorProfile->room,
                'biography' => $doctorProfile->biography,
                'consultation_fee' => $doctorProfile->consultation_fee,
                'profile_photo_url' => $doctorProfile->profile_photo_url,
            ],
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $doctorProfile = $request->user()->doctorProfile()->firstOrFail();
        $this->authorize('update', $doctorProfile);

        $validated = $request->validated();

        $doctorProfile->user()->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => empty($validated['password']) ? $doctorProfile->user->password : Hash::make($validated['password']),
        ]);

        $doctorProfile->update([
            'specialty' => $validated['specialty'],
            'phone' => $validated['phone'] ?? null,
            'room' => $validated['room'] ?? null,
            'biography' => $validated['biography'] ?? null,
            'consultation_fee' => $validated['consultation_fee'] ?? null,
            'profile_photo_path' => $this->storeProfilePhoto(
                $request->file('profile_photo'),
                $doctorProfile->profile_photo_path,
                'profiles/doctors'
            ),
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }
}
