<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDoctorScheduleRequest;
use App\Http\Requests\UpdateDoctorScheduleRequest;
use App\Models\DoctorSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ScheduleController extends Controller
{
    public function index(Request $request): Response
    {
        $doctorProfile = $request->user()->doctorProfile()->with('schedules')->firstOrFail();

        return Inertia::render('doctor/Schedules/Index', [
            'schedules' => $doctorProfile->schedules
                ->sortBy(['day_of_week', 'start_time'])
                ->values()
                ->map(fn (DoctorSchedule $schedule) => [
                    'id' => $schedule->id,
                    'day_of_week' => $schedule->day_of_week,
                    'start_time' => substr($schedule->start_time, 0, 5),
                    'end_time' => substr($schedule->end_time, 0, 5),
                    'is_active' => $schedule->is_active,
                ]),
        ]);
    }

    public function create(): RedirectResponse
    {
        return to_route('doctor.schedules.index');
    }

    public function store(StoreDoctorScheduleRequest $request): RedirectResponse
    {
        $doctorProfile = $request->user()->doctorProfile()->firstOrFail();
        $this->authorize('update', $doctorProfile);

        $doctorProfile->schedules()->create([
            ...$request->validated(),
            'doctor_profile_id' => $doctorProfile->id,
            'is_active' => (bool) ($request->validated()['is_active'] ?? true),
        ]);

        return back()->with('success', 'Schedule created successfully.');
    }

    public function show(DoctorSchedule $doctorSchedule)
    {
        abort(404);
    }

    public function edit(DoctorSchedule $doctorSchedule): RedirectResponse
    {
        return to_route('doctor.schedules.index');
    }

    public function update(UpdateDoctorScheduleRequest $request, DoctorSchedule $doctorSchedule): RedirectResponse
    {
        abort_unless($doctorSchedule->doctor?->user_id === $request->user()->id, 403);

        $doctorSchedule->update($request->validated());

        return back()->with('success', 'Schedule updated successfully.');
    }

    public function destroy(Request $request, DoctorSchedule $doctorSchedule): RedirectResponse
    {
        abort_unless($doctorSchedule->doctor?->user_id === $request->user()->id, 403);

        $doctorSchedule->delete();

        return back()->with('success', 'Schedule deleted successfully.');
    }
}
