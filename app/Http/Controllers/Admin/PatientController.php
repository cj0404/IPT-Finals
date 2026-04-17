<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Concerns\HandlesProfilePhotoUpload;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientProfileRequest;
use App\Http\Requests\UpdatePatientProfileRequest;
use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class PatientController extends Controller
{
    use HandlesProfilePhotoUpload;

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', PatientProfile::class);

        $search = trim((string) $request->string('search'));

        $patients = PatientProfile::query()
            ->with('user')
            ->when($search, function ($query) use ($search): void {
                $query->where(function ($nested) use ($search): void {
                    $nested
                        ->where('phone', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->get()
            ->map(fn (PatientProfile $patient) => [
                'id' => $patient->id,
                'name' => $patient->user?->name,
                'email' => $patient->user?->email,
                'phone' => $patient->phone,
                'date_of_birth' => $patient->date_of_birth?->toDateString(),
                'gender' => $patient->gender,
                'address' => $patient->address,
                'emergency_contact_name' => $patient->emergency_contact_name,
                'emergency_contact_phone' => $patient->emergency_contact_phone,
                'profile_photo_url' => $patient->profile_photo_url,
            ]);

        return Inertia::render('admin/Patients/Index', [
            'filters' => ['search' => $search],
            'patients' => $patients,
        ]);
    }

    public function create(): RedirectResponse
    {
        return to_route('admin.patients.index');
    }

    public function store(StorePatientProfileRequest $request): RedirectResponse
    {
        $this->authorize('create', PatientProfile::class);

        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated): void {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => UserRole::Patient,
                'password' => Hash::make($validated['password']),
            ]);

            PatientProfile::create([
                'user_id' => $user->id,
                'phone' => $validated['phone'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'address' => $validated['address'] ?? null,
                'emergency_contact_name' => $validated['emergency_contact_name'] ?? null,
                'emergency_contact_phone' => $validated['emergency_contact_phone'] ?? null,
                'profile_photo_path' => $this->storeProfilePhoto($request->file('profile_photo'), null, 'profiles/patients'),
            ]);
        });

        return back()->with('success', 'Patient account created successfully.');
    }

    public function show(PatientProfile $patientProfile)
    {
        $this->authorize('view', $patientProfile);

        return response()->json($patientProfile->load('user'));
    }

    public function edit(PatientProfile $patientProfile): RedirectResponse
    {
        $this->authorize('view', $patientProfile);

        return to_route('admin.patients.index');
    }

    public function update(UpdatePatientProfileRequest $request, PatientProfile $patientProfile): RedirectResponse
    {
        $this->authorize('update', $patientProfile);

        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $patientProfile): void {
            $patientProfile->user()->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => empty($validated['password'])
                    ? $patientProfile->user->password
                    : Hash::make($validated['password']),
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
        });

        return back()->with('success', 'Patient account updated successfully.');
    }

    public function destroy(PatientProfile $patientProfile): RedirectResponse
    {
        $this->authorize('delete', $patientProfile);

        $this->deleteProfilePhoto($patientProfile->profile_photo_path);
        $patientProfile->user()->delete();

        return back()->with('success', 'Patient account deleted successfully.');
    }
}
