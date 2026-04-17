<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Concerns\HandlesProfilePhotoUpload;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDoctorProfileRequest;
use App\Http\Requests\UpdateDoctorProfileRequest;
use App\Models\DoctorProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class DoctorController extends Controller
{
    use HandlesProfilePhotoUpload;

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', DoctorProfile::class);

        $search = trim((string) $request->string('search'));

        $doctors = DoctorProfile::query()
            ->with(['user', 'schedules'])
            ->when($search, function ($query) use ($search): void {
                $query->where(function ($nested) use ($search): void {
                    $nested
                        ->where('specialty', 'like', "%{$search}%")
                        ->orWhere('room', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->get()
            ->map(fn (DoctorProfile $doctor) => [
                'id' => $doctor->id,
                'name' => $doctor->user?->name,
                'email' => $doctor->user?->email,
                'specialty' => $doctor->specialty,
                'phone' => $doctor->phone,
                'room' => $doctor->room,
                'biography' => $doctor->biography,
                'consultation_fee' => $doctor->consultation_fee,
                'profile_photo_url' => $doctor->profile_photo_url,
                'schedule_count' => $doctor->schedules->count(),
            ]);

        return Inertia::render('admin/Doctors/Index', [
            'filters' => ['search' => $search],
            'doctors' => $doctors,
        ]);
    }

    public function create(): RedirectResponse
    {
        return to_route('admin.doctors.index');
    }

    public function store(StoreDoctorProfileRequest $request): RedirectResponse
    {
        $this->authorize('create', DoctorProfile::class);

        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated): void {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => UserRole::Doctor,
                'password' => Hash::make($validated['password']),
            ]);

            DoctorProfile::create([
                'user_id' => $user->id,
                'specialty' => $validated['specialty'],
                'phone' => $validated['phone'] ?? null,
                'room' => $validated['room'] ?? null,
                'biography' => $validated['biography'] ?? null,
                'consultation_fee' => $validated['consultation_fee'] ?? null,
                'profile_photo_path' => $this->storeProfilePhoto($request->file('profile_photo'), null, 'profiles/doctors'),
            ]);
        });

        return back()->with('success', 'Doctor account created successfully.');
    }

    public function show(DoctorProfile $doctorProfile)
    {
        $this->authorize('view', $doctorProfile);

        return response()->json($doctorProfile->load('user', 'schedules'));
    }

    public function edit(DoctorProfile $doctorProfile): RedirectResponse
    {
        $this->authorize('view', $doctorProfile);

        return to_route('admin.doctors.index');
    }

    public function update(UpdateDoctorProfileRequest $request, DoctorProfile $doctorProfile): RedirectResponse
    {
        $this->authorize('update', $doctorProfile);

        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $doctorProfile): void {
            $doctorProfile->user()->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => empty($validated['password'])
                    ? $doctorProfile->user->password
                    : Hash::make($validated['password']),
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
        });

        return back()->with('success', 'Doctor account updated successfully.');
    }

    public function destroy(DoctorProfile $doctorProfile): RedirectResponse
    {
        $this->authorize('delete', $doctorProfile);

        $this->deleteProfilePhoto($doctorProfile->profile_photo_path);
        $doctorProfile->user()->delete();

        return back()->with('success', 'Doctor account deleted successfully.');
    }
}
