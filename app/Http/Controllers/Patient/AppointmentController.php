<?php

namespace App\Http\Controllers\Patient;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Concerns\InteractsWithAppointmentStatus;
use App\Http\Controllers\Concerns\MapsAppointmentData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\UpdateAppointmentRequest as PatientUpdateAppointmentRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Services\AppointmentReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentController extends Controller
{
    use InteractsWithAppointmentStatus;
    use MapsAppointmentData;

    public function index(Request $request, AppointmentReportService $reportService): Response|JsonResponse
    {
        $patientProfile = $request->user()->patientProfile;
        $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
        $appointments = $reportService->paginateAppointments($filters, 12, null, $patientProfile);

        if ($request->wantsJson()) {
            return response()->json($appointments->through(fn ($appointment) => $this->appointmentData($appointment)));
        }

        return Inertia::render('patient/Appointments/Index', [
            'filters' => $filters,
            'appointments' => $appointments->through(fn ($appointment) => $this->appointmentData($appointment)),
            'doctors' => $reportService->doctorsForSelect(),
            'statusOptions' => collect(AppointmentStatus::cases())->map(fn (AppointmentStatus $status) => [
                'value' => $status->value,
                'label' => $status->label(),
            ]),
        ]);
    }

    public function create(): RedirectResponse
    {
        return to_route('patient.appointments.index');
    }

    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $this->authorize('create', Appointment::class);

        $data = $this->applyStatusMetadata($request->validated());
        $data['patient_profile_id'] = $request->user()->patientProfile->id;
        $data['status'] = AppointmentStatus::Pending->value;

        Appointment::create($data);

        return back()->with('success', 'Appointment request submitted successfully.');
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

    public function update(PatientUpdateAppointmentRequest $request, Appointment $appointment): RedirectResponse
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
