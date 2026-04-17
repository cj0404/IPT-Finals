<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Concerns\InteractsWithAppointmentStatus;
use App\Http\Controllers\Concerns\MapsAppointmentData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\PatientProfile;
use App\Services\AppointmentReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentController extends Controller
{
    use InteractsWithAppointmentStatus;
    use MapsAppointmentData;

    public function index(Request $request, AppointmentReportService $reportService)
    {
        $this->authorize('viewAny', Appointment::class);

        $filters = $request->only(['search', 'status', 'doctor_id', 'patient_id', 'from_date', 'to_date']);
        $appointments = $reportService->paginateAppointments($filters);

        if ($request->wantsJson()) {
            return response()->json($appointments->through(fn ($appointment) => $this->appointmentData($appointment)));
        }

        return Inertia::render('admin/Appointments/Index', [
            'filters' => $filters,
            'appointments' => $appointments->through(fn ($appointment) => $this->appointmentData($appointment)),
            'doctors' => $reportService->doctorsForSelect(),
            'patients' => PatientProfile::query()
                ->with('user')
                ->get()
                ->map(fn (PatientProfile $patient) => [
                    'id' => $patient->id,
                    'name' => $patient->user?->name,
                ]),
            'statusOptions' => collect(AppointmentStatus::cases())->map(fn (AppointmentStatus $status) => [
                'value' => $status->value,
                'label' => $status->label(),
            ]),
        ]);
    }

    public function create(): RedirectResponse
    {
        return to_route('admin.appointments.index');
    }

    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $this->authorize('create', Appointment::class);

        $data = $this->applyStatusMetadata($request->validated());
        $data['status'] ??= AppointmentStatus::Pending->value;

        Appointment::create($data);

        return back()->with('success', 'Appointment created successfully.');
    }

    public function show(Appointment $appointment): RedirectResponse
    {
        $this->authorize('view', $appointment);

        return to_route('appointments.portal.show', $appointment);
    }

    public function edit(Appointment $appointment): RedirectResponse
    {
        return to_route('appointments.portal.show', $appointment);
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment): RedirectResponse
    {
        $this->authorize('update', $appointment);

        $appointment->update($this->applyStatusMetadata($request->validated(), $appointment));

        return back()->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $this->authorize('delete', $appointment);
        $appointment->delete();

        return back()->with('success', 'Appointment deleted successfully.');
    }
}
